<x-layouts.staff-layout>
    <x-slot name="header_title">Staff Command Center</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-indigo-600 p-6 rounded-3xl shadow-lg shadow-indigo-100 text-white">
            <p class="text-xs font-bold uppercase opacity-80">Total Patients</p>
            <h3 class="text-5xl font-black">{{ $patientCount }}</h3>
        </div>
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <p class="text-xs font-bold text-gray-400 uppercase">Queue Today</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $queueToday }}</h3>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <p class="text-xs font-bold text-red-500 uppercase">Pending Pharmacy</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $pendingPharmacy }}</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
            <h4 class="font-black text-gray-900 mb-2 uppercase text-sm tracking-widest">Patient Intake</h4>
            <p class="text-gray-500 text-sm mb-6">Admit a new patient and generate an active queue token.</p>
            
            <div class="space-y-4">
                <a href="{{ route('patients.create') }}" 
                   class="flex items-center justify-between p-5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 transition group border border-indigo-100">
                    <span class="font-bold text-indigo-700">+ New Registration</span>
                    <span class="text-indigo-600 font-black text-xl">→</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h4 class="font-black text-gray-900 uppercase text-sm tracking-widest">Latest Arrival</h4>
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-black animate-pulse">LIVE</span>
            </div>

            @if($latestPatient)
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl">
                    <div>
                        <p class="text-xl font-black text-gray-900">{{ $latestPatient->name }}</p>
                        <p class="text-xs text-gray-400 mt-1 font-mono font-bold">{{ $latestPatient->ic_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-black text-indigo-600">{{ $latestPatient->created_at->format('H:i') }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-bold">Registration Time</p>
                    </div>
                </div>
            @else
                <p class="text-gray-400 italic text-sm text-center py-4">No patients registered today.</p>
            @endif
        </div>

    </div>
</x-layouts.staff-layout>