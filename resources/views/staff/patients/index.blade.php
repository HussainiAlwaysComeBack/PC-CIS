<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Patient Directory
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-6 flex justify-between items-center">
                    <form action="{{ route('staff.patients.index') }}" method="GET" class="flex gap-2 w-full max-w-md">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by Name or IC..." class="border-gray-300 rounded-md shadow-sm w-full">

                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            Search
                        </button>

                        @if(request('search'))
                            <a href="{{ route('staff.patients.index') }}"
                                class="text-gray-500 py-2 px-2 hover:underline">Clear</a>
                        @endif
                    </form>

                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IC Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-500 uppercase">Allergies</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($patients as $patient)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium">{{ $patient->name }}</td>
                                <td class="px-6 py-4">{{ $patient->ic_number }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('staff.patients.show', $patient->id) }}"
                                        class="text-blue-600 hover:text-blue-900 font-bold">
                                        View Medical File
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    @if($patient->allergies)
                                        <span class="text-red-600 bg-red-50 px-2 py-1 rounded text-sm border border-red-200">
                                            {{ $patient->allergies }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm italic">None recorded</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $patient->phone_number }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('patients.edit', $patient->id) }}"
                                        class="text-blue-600 hover:underline font-semibold">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">
                                    No patients found matching your search.
                                </td>
                            </tr>
                        @endforelse



                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>