<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Medical Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Personal Information</h3>
                <form action="{{ route('patient.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Full Name</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $patient->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">IC Number</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $patient->ic_number }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $patient->phone_number) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Residential Address</label>
                        <textarea name="address" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('address', $patient->address) }}</textarea>
                    </div>

                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400">
                        <label class="block text-sm font-bold text-red-700 uppercase tracking-wide">Recorded
                            Allergies</label>
                        <p class="mt-2 text-gray-700 italic">
                            "{{ $patient->allergies ?? 'No known allergies recorded.' }}"
                        </p>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                            Update My Details
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-green-500">
                @php
                    // Get the latest active ticket for this patient
                    $activeTicket = $patient->queue_tickets()
                        ->whereIn('status', ['waiting', 'calling', 'consulting'])
                        ->latest()
                        ->first();
                @endphp

                @if($activeTicket)
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-blue-100 rounded-full mr-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Your Current Queue Status</h3>
                            <p class="text-sm text-gray-600">Real-time updates for your appointment.</p>
                        </div>
                    </div>

                    <div
                        class="p-6 rounded-lg border-2 {{ $activeTicket->status == 'calling' ? 'bg-red-50 border-red-500 animate-pulse' : 'bg-blue-50 border-blue-200' }}">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-sm text-blue-700 font-bold uppercase">Token Number</span>
                                <p class="text-4xl font-black text-blue-900">{{ $activeTicket->token_number }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm text-gray-500 uppercase">Current Status</span>
                                <p class="text-xl font-bold capitalize text-gray-800">{{ $activeTicket->status }}</p>
                            </div>
                        </div>

                        @php
                            // Calculate how many people are ahead in the queue
                            $peopleAhead = \App\Models\QueueTicket::whereIn('status', ['waiting', 'calling'])
                                ->where('created_at', '<', $activeTicket->created_at)
                                ->count();
                        @endphp

                        <div class="mt-6 pt-6 border-t border-blue-200">
                            <p class="text-lg text-gray-700">Patients waiting ahead of you: <span
                                    class="text-3xl font-bold">{{ $peopleAhead }}</span></p>

                            @if($activeTicket->status == 'calling')
                                <div class="mt-4 p-4 bg-red-600 text-white rounded-md shadow-lg">
                                    <p class="font-bold text-center text-xl">PROCEED TO THE COUNTER NOW</p>
                                </div>
                            @elseif($peopleAhead <= 5)
                                <div class="mt-4 p-4 bg-orange-100 border-l-4 border-orange-500 text-orange-800">
                                    <p class="font-bold">⚠️ MOVE TO CLINIC IMMEDIATELY</p>
                                    <p class="text-sm">Only {{ $peopleAhead }} people left. If you are not present when called,
                                        you will be skipped.</p>
                                </div>
                            @else
                                <p class="mt-4 text-green-700 font-medium">You have time. Feel free to wait comfortably
                                    elsewhere.</p>
                            @endif
                        </div>
                    </div>

                    <script>
                        window.addEventListener('load', function () {
                            const peopleAhead = {{ $peopleAhead }};
                            const status = "{{ $activeTicket->status }}";

                            function speak(text) {
                                const msg = new SpeechSynthesisUtterance(text);
                                msg.rate = 0.9;
                                window.speechSynthesis.speak(msg);
                            }

                            if (status === 'calling') {
                                speak("Token {{ $activeTicket->token_number }}. It is your turn. Please proceed to the counter.");
                            } else if (peopleAhead <= 5) {
                                speak("Alert. You have only " + peopleAhead + " people ahead of you. Please head to the clinic to avoid being skipped.");
                            }
                        });
                    </script>

                @else
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-green-100 rounded-full mr-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Remote E-Ticket Check-In</h3>
                            <p class="text-sm text-gray-600">State your symptoms to join the queue before arriving.</p>
                        </div>
                    </div>

                    <form action="{{ route('queue.store') }}" method="POST" class="bg-green-50 p-4 rounded-lg">
                        @csrf
                        <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-green-800 mb-1">What are your symptoms/complaints
                                today?</label>
                            <textarea name="current_symptoms" rows="3" required
                                placeholder="e.g., Having a fever for 2 days..."
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"></textarea>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-green-700 italic">* Remote check-in helps reduce clinic
                                congestion.</span>
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-8 rounded-lg transition shadow-md">
                                Get My E-Ticket
                            </button>
                        </div>
                        <a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                            Return to Dashboard
                        </a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>