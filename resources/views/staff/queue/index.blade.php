<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Live Clinic Queue
            </h2>
            <div class="flex gap-4">
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-400">Remote: {{ $queues->where('is_remote', true)->count() }}</span>
                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded border border-blue-400">Walk-in: {{ $queues->where('is_remote', false)->count() }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NEW: WALK-IN CHECK-IN BAR --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 border-l-4 border-blue-600">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider mb-4">Quick Walk-in Check-in</h3>
                <form action="{{ route('queue.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Patient Search</label>
                        <select name="patient_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select a registered patient...</option>
                            @foreach(\App\Models\patients::orderBy('name')->get() as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->ic_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Symptoms</label>
                        <input type="text" name="current_symptoms" required placeholder="e.g. Cough and Fever" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Check-in Patient
                        </button>
                    </div>
                </form>
                <p class="mt-2 text-xs text-gray-400 italic">* Only patients already registered in the system appear here.</p>
            </div>

            {{-- LIVE QUEUE TABLE --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Token</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Symptom Intake</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($queues as $ticket)
                        <tr class="{{ $ticket->status == 'calling' ? 'bg-yellow-50 animate-pulse' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-lg text-blue-600">
                                {{ $ticket->token_number }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $ticket->patient->name }}</div>
                                <div class="text-xs text-gray-500">IC: {{ $ticket->patient->ic_number }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($ticket->is_remote)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Remote</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Walk-in</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 italic">
                                "{{ Str::limit($ticket->current_symptoms, 40) }}"
                            </td>
                            <td class="px-6 py-4">
                                <span class="capitalize px-2 py-1 text-xs font-bold rounded {{ $ticket->status == 'calling' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium flex justify-end gap-2">
                                @if($ticket->status == 'waiting')
                                <form action="{{ route('queue.call', $ticket) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 font-bold">Call</button>
                                </form>
                                @endif

                                @if($ticket->status == 'calling')
                                <form action="{{ route('queue.consult', $ticket) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Consult</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                The queue is currently empty.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>