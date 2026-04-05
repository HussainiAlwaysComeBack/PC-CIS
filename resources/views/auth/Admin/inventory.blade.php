@include('auth.Admin.admin-nav')
<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Pharmacy & Inventory</h2>
            <div class="text-sm font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-full">
                System Time: {{ now()->format('H:i A') }}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-12">
            <div class="lg:col-span-1 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xs font-black text-gray-400 uppercase mb-4 tracking-widest">Update Stock</h3>
                <form action="{{ route('admin.medication.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="name" placeholder="Medication Name" class="w-full rounded-xl border-gray-200">
                    <input type="text" name="dosage_form" placeholder="Form (e.g., Tablet)" class="w-full rounded-xl border-gray-200">
                    <input type="text" name="strength" placeholder="Strength (e.g., 500mg)" class="w-full rounded-xl border-gray-200">
                    <button class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-black transition">Add to Inventory</button>
                </form>
            </div>


            <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xs font-black text-gray-400 uppercase mb-4 tracking-widest">Current Stock List</h3>
                <div class="overflow-y-auto max-h-[300px]">
                    <table class="w-full text-left text-sm">
                        <thead class="sticky top-0 bg-white italic text-gray-400">
                            <tr><th class="pb-2">Name</th><th class="pb-2">Form</th><th class="pb-2">Strength</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($medications as $m)
                            <tr><td class="py-2 font-bold">{{ $m->name }}</td><td>{{ $m->dosage_form }}</td><td>{{ $m->strength }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <h3 class="p-6 font-black text-gray-900 border-b">Recent Prescription Logs</h3>
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr class="text-[10px] font-black text-gray-400 uppercase">
                        <th class="px-6 py-4">Patient</th>
                        <th class="px-6 py-4">Medication</th>
                        <th class="px-6 py-4">Instruction</th>
                        <th class="px-6 py-4">Prescribed By</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($prescriptions as $pr)
                    <tr class="text-sm">
                        <td class="px-6 py-4 font-bold">{{ $pr->patient->name }}</td>
                        <td class="px-6 py-4 text-blue-600 font-bold">{{ $pr->medication->name }} ({{ $pr->medication->strength }})</td>
                        <td class="px-6 py-4">{{ $pr->dosage }} | {{ $pr->frequency }} for {{ $pr->duration_days }} days</td>
                        <td class="px-6 py-4 font-mono text-xs uppercase">{{ $pr->doctor->name ?? 'System' }}</td>
                        <td class="px-6 py-4 text-gray-400">{{ $pr->created_at->format('d M') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>