@include('auth.Staff.staff-nav')

<x-app-layout>
    <div class="md:ml-64 min-h-screen bg-gray-50/50">
        <div class="py-12 px-8">
            <div class="mb-10">
                <h2 class="text-4xl font-black text-gray-900 tracking-tight italic">PHARMACY DISPENSARY</h2>
                <p class="text-gray-500 font-medium">Verify medications before handing over to patients.</p>
            </div>

            <div class="space-y-6">
                @forelse($pending as $ticketId => $group)
                    <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                            
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">
                                        Ticket #{{ $group->first()->queueTicket->token_number ?? 'N/A' }}
                                    </span>
                                    <span class="text-xs font-bold text-gray-400 italic">Created {{ $group->first()->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-2xl font-black text-gray-900">{{ $group->first()->patient->name }}</h3>
                                
                                <div class="mt-4 space-y-2">
                                    @foreach($group as $item)
                                        <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                            <div class="h-2 w-2 bg-blue-500 rounded-full"></div>
                                            <p class="text-sm font-bold text-gray-700">
                                                {{ $item->medication->name }} 
                                                <span class="text-gray-400 ml-2 font-normal">({{ $item->dosage }} | {{ $item->frequency }} for {{ $item->duration_days }} days)</span>
                                            </p>
                                        </div>
                                    @endforeach
                                </div>

                                <p class="mt-4 text-xs font-medium text-gray-500 bg-yellow-50 p-3 rounded-lg border border-yellow-100 italic">
                                    <span class="font-black text-yellow-700 uppercase mr-2">Doctor Notes:</span>
                                    {{ $group->first()->instructions ?? 'No specific instructions provided.' }}
                                </p>
                            </div>

                            <div class="w-full md:w-auto">
                                <form action="{{ route('staff.pharmacy.dispense', $ticketId) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="w-full bg-green-500 hover:bg-green-600 text-white font-black px-10 py-5 rounded-2xl shadow-lg shadow-green-100 transition-all flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        DISPENSE ORDER
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 bg-white rounded-[2rem] border border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold italic">No pending medications to dispense.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>