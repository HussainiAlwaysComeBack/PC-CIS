<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Profile: {{ $patient->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('patients.update', $patient->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Full Name</label>
                        <input type="text" name="name" value="{{ $patient->name }}" class="border-gray-300 rounded-md shadow-sm w-full">
                    </div>

                    <div class="mb-4 text-gray-500">
                        <label class="block font-medium text-sm text-gray-700">IC Number (Not Editable)</label>
                        <p class="p-2 bg-gray-100 rounded">{{ $patient->ic_number }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ $patient->phone_number }}" class="border-gray-300 rounded-md shadow-sm w-full">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Address</label>
                        <textarea name="address" class="border-gray-300 rounded-md shadow-sm w-full">{{ $patient->address }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Allergies</label>
                        <textarea name="allergies" class="border-gray-300 rounded-md shadow-sm w-full">{{ $patient->allergies }}</textarea>
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Patient
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>