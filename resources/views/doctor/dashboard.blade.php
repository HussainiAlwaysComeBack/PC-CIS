<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Doctor's Consultation Panel
            </h2>
            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Online: Room 1</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-1 space-y-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <p class="text-sm text-gray-500 font-bold uppercase">Patients Waiting</p>
                        <p class="text-4xl font-black text-blue-600">{{ $tickets->count() }}</p>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                        <div class="p-6">
                            <h3 class="font-bold text-gray-700 mb-4">Upcoming Consultations</h3>
                            
                            @forelse($tickets as $ticket)
                                <div class="flex items-center justify-between p-4 mb-3 bg-gray-50 rounded-xl border border-gray-100 hover:border-blue-300 transition">
                                    <div>
                                        <span class="text-xs font-bold px-2 py-1 bg-blue-600 text-white rounded mr-2">
                                            {{ $ticket->token_number }}
                                        </span>
                                        <span class="font-bold text-gray-800">{{ $ticket->patient->name }}</span>
                                        <p class="text-xs text-gray-500 mt-1">Symptoms: {{ Str::limit($ticket->current_symptoms, 40) }}</p>
                                    </div>
                                    
                                    <a href="{{ route('doctor.consult', $ticket->id) }}" 
                                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow transition">
                                        Start Consultation
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-10">
                                    <p class="text-gray-400 italic">No patients in the queue.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>