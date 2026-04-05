<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register New Patient') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-600 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-600 font-bold rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('patients.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">IC Number</label>
                        <input type="text" name="ic_number" value="{{ old('ic_number') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Home Address</label>
                        <textarea name="address" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Email (For Patient Login)</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Allergies</label>
                        <textarea name="allergies" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('allergies') }}</textarea>
                    </div>

                   <div class="mb-4 border-t pt-4">
    <label class="block text-gray-700 font-bold text-blue-600">Initial Symptoms (Optional)</label>
    <p class="text-xs text-gray-500 mb-2 italic">Fill this in only if you want to add them to the queue immediately after registration.</p>
    <textarea name="current_symptoms" placeholder="e.g. Fever and headache..." class="w-full border-gray-300 rounded-md shadow-sm">{{ old('current_symptoms') }}</textarea>
</div>

<div class="flex gap-4">
    <button type="submit" name="action" value="register_only" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition">
        Register Only
    </button>
    
    <button type="submit" name="action" value="register_and_queue" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition shadow-lg">
        Register & Add to Queue
    </button>
</div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>