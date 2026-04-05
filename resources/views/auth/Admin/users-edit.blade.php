@include('auth.Admin.admin-nav')
<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-black text-gray-900">Edit Personnel</h2>
                <span class="text-xs font-mono text-gray-400">UID: {{ $user->id }}</span>
            </div>
            
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="w-full rounded-xl border-gray-200">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Role</label>
                        <select name="role" class="w-full rounded-xl border-gray-200">
                            <option value="1" {{ $user->role == 1 ? 'selected' : '' }}>Staff</option>
                            <option value="2" {{ $user->role == 2 ? 'selected' : '' }}>Doctor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Employee ID</label>
                        <input type="text" name="employee_id" value="{{ $user->employee_id }}" class="w-full rounded-xl border-gray-200">
                    </div>
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white font-black py-3 rounded-xl hover:bg-black transition">UPDATE ACCESS</button>
            </form>
        </div>
    </div>
</x-app-layout>