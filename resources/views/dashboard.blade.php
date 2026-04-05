<x-app-layout>
    @if(session('error'))
        <div class="bg-red-500 text-white p-4 rounded mb-4 max-w-7xl mx-auto">
            {{ session('error') }}
        </div>
    @endif

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">

                    <div class="text-center space-y-1">
                        <p class="text-lg font-medium">Welcome, patient.</p>
                        <p class="text-sm text-gray-600">You're logged in!</p>
                    </div>

                    <div class="flex justify-center">
                        <a href="{{ route('patient.profile.show') }}"
                            class="inline-flex items-center justify-center w-full max-w-md px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-800 text-white font-bold rounded-xl shadow-lg transition transform hover:scale-[1.02]">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                            Manage My E-Ticket & Queue Status
                        </a>
                    </div>

                    @if($patient)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t pt-6">
                            <div><strong>IC Number:</strong><br>{{ $patient->ic_number }}</div>
                            <div><strong>Phone:</strong><br>{{ $patient->phone_number }}</div>
                            <div class="sm:col-span-2"><strong>Address:</strong><br>{{ $patient->address }}</div>

                            <div class="sm:col-span-2 bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                                <strong>Current Symptoms:</strong>
                                <div class="mt-2 text-sm">
                                    @if($latestTicket)
                                        <p>{{ $latestTicket->current_symptoms }}</p>
                                        <p class="text-xs text-gray-400 mt-1 italic">Recorded for Ticket: {{ $latestTicket->token_number }}</p>
                                    @else
                                        <span class="text-gray-400 italic">No active symptoms recorded.</span>
                                    @endif
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                @if($activePrescriptions && $activePrescriptions->isNotEmpty())
                                    <h3 class="text-xl font-black text-gray-800 mt-8 mb-4 uppercase tracking-tight">Current Medications</h3>
                                    <div class="grid grid-cols-1 gap-6">
                                        @foreach($activePrescriptions as $prescription)
                                            <div class="bg-white border-2 border-blue-50 rounded-2xl shadow-sm overflow-hidden">
                                                <div class="bg-blue-600 px-6 py-2 flex justify-between">
                                                    <span class="text-white text-[10px] font-bold uppercase">{{ $prescription->medication->category ?? 'Medicine' }}</span>
                                                    <span class="text-blue-100 text-[10px]">{{ $prescription->created_at->format('d M Y') }}</span>
                                                </div>
                                                <div class="p-6 flex items-center gap-4">
                                                    <div class="text-blue-600 bg-blue-50 p-3 rounded-full">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                                                    </div>
                                                    <div>
                                                        <h4 class="text-xl font-bold text-gray-900">{{ $prescription->medication->name }}</h4>
                                                        <p class="text-sm text-gray-500">{{ $prescription->dosage }} | {{ $prescription->frequency }}</p>
                                                    </div>
                                                </div>
                                                <div class="px-6 pb-6">
                                                    <div class="bg-blue-50 p-3 rounded-lg border-l-4 border-blue-500">
                                                        <p class="text-sm text-blue-900 font-medium italic">"{{ $prescription->instructions }}"</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="sm:col-span-2 mt-8 pt-6 border-t border-gray-100 flex items-center gap-2 text-red-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                                <span class="text-xs font-bold uppercase">If symptoms persist or worsen, return to the clinic immediately.</span>
                            </div>

                        </div> @else
                        <p class="text-red-500 text-center font-medium">No medical profile found. Please contact staff.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>