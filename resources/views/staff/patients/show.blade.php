<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-black text-gray-800">{{ $patient->name }}</h2>
                        <p class="text-gray-500">IC: {{ $patient->ic_number }} | ID: #PAT-{{ $patient->id }}</p>
                    </div>
                    <div class="text-right">
                        <span class="block text-xs font-bold text-gray-400 uppercase">Contact</span>
                        <p class="text-gray-700 font-medium">{{ $patient->phone_number }}</p>
                    </div>
                </div>
            </div>

            <h3 class="text-xl font-bold text-gray-800 mb-6">Full Prescription History</h3>
            
            <div class="space-y-6">
                @forelse($patient->prescriptions as $prescription)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-blue-500 flex justify-between items-center">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-blue-600 uppercase">{{ $prescription->created_at->format('d M Y') }}</span>
                                <span class="text-gray-300">|</span>
                                <h4 class="text-lg font-black text-gray-800">{{ $prescription->medication->name }}</h4>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                <span class="font-bold text-gray-700">Dosage:</span> {{ $prescription->dosage }} | 
                                <span class="font-bold text-gray-700">Instructions:</span> {{ $prescription->medication->usage_instructions }}
                            </p>
                        </div>
                        <div class="text-right ml-4">
                            <span class="block text-xs font-bold text-gray-400 uppercase">Prescribed By</span>
                            <p class="text-sm font-bold text-gray-700">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-12 text-center rounded-3xl border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 italic">This patient has no recorded medical history in our system.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>