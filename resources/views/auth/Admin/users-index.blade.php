@include('auth.Admin.admin-nav')

<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Personnel Management</h2>
                <p class="text-sm text-gray-500 italic">Add, edit, or revoke access for Doctors and Staff.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 transition">
                + Register New Personnel
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase">Personnel</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase">Role</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase">Employee ID</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="{{ $user->role == 2 ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }} px-3 py-1 rounded-full text-[10px] font-black">
                                {{ $user->role == 2 ? 'DOCTOR' : 'STAFF' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $user->employee_id }}</td>
                        <td class="px-6 py-4 flex gap-3">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 font-bold text-xs uppercase hover:underline">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Confirm revocation of access?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 font-bold text-xs uppercase hover:text-red-600">Revoke</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-400 italic">No medical personnel registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>