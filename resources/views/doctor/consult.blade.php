<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-6">
                        <h3 class="text-xs font-bold text-blue-600 uppercase mb-2">Active Consultation</h3>
                        <h2 class="text-2xl font-black text-gray-800">{{ $ticket->patient->name }}</h2>
                        <p class="text-sm text-gray-500 mb-4">Token: #{{ $ticket->token_number }}</p>
                        
                        <div class="pt-4 border-t border-gray-50">
                            <p class="text-xs font-bold text-gray-700">Symptoms:</p>
                            <p class="text-sm text-gray-600 italic mt-2 bg-blue-50 p-3 rounded-xl border-l-4 border-blue-400">
                                "{{ $ticket->current_symptoms }}"
                            </p>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-xs font-bold text-red-600 uppercase mb-4">Medical History</h3>
                            <div class="space-y-4 max-h-[300px] overflow-y-auto">
                                @forelse($ticket->patient->prescriptions as $past)
                                    <div class="border-b border-gray-50 pb-3 last:border-0">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">{{ $past->created_at->format('d M Y') }}</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $past->medication->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $past->dosage }}</p>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400 italic">No prior history.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-2xl font-bold mb-6 text-gray-700">Medical Filing Cabinet</h2>

                    <div x-data="{ selectedMeds: [] }">
                        <form id="final-form" action="{{ route('doctor.complete', $ticket->id) }}" method="POST">
                            @csrf

                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Doctor's Diagnosis & Instructions</label>
                                <textarea name="doctor_notes" rows="3" class="w-full rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500" required placeholder="Enter diagnosis..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                @foreach($medications->groupBy('category') as $category => $items)
                                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                                        <h3 class="font-bold text-gray-800 border-b pb-2 mb-4">{{ $category }}</h3>
                                        <div class="space-y-4">
                                            @foreach($items as $med)
                                                <div class="space-y-2 pb-2 border-b border-gray-50 last:border-0">
                                                    <button type="button" 
                                                        @click="selectedMeds.includes({{ $med->id }}) 
                                                            ? selectedMeds = selectedMeds.filter(id => id !== {{ $med->id }}) 
                                                            : selectedMeds.push({{ $med->id }})"
                                                        :class="selectedMeds.includes({{ $med->id }}) ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'"
                                                        class="w-full text-left p-4 rounded-xl transition-all flex justify-between items-center group">
                                                        <span class="font-medium text-sm">{{ $med->name }}</span>
                                                        <span x-show="selectedMeds.includes({{ $med->id }})" class="text-[10px] font-bold">SELECTED</span>
                                                    </button>

                                                    <div x-show="selectedMeds.includes({{ $med->id }})" 
                                                         x-transition
                                                         class="px-2">
                                                        <input type="text" 
                                                               name="frequencies[{{ $med->id }}]" 
                                                               placeholder="Frequency (e.g., 3x daily / after meals)" 
                                                               class="w-full text-xs rounded-lg border-gray-200 text-black focus:ring-blue-500"
                                                               :required="selectedMeds.includes({{ $med->id }})">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <template x-for="medId in selectedMeds">
                                <input type="hidden" name="medication_ids[]" :value="medId">
                            </template>

                            <div class="mt-8">
                                <button type="submit" class="w-full py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg hover:bg-blue-700 transition-all uppercase tracking-widest">
                                    Finalize & Send to Pharmacy
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>