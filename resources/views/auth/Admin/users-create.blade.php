@include('auth.Admin.admin-nav')
<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
            <h2 class="text-2xl font-black text-gray-900 mb-6">Register Medical Personnel</h2>
            
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Full Name</label>
                    <input type="text" name="name" class="w-full rounded-xl border-gray-200 shadow-sm" required>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Email Address</label>
                    <input type="email" name="email" class="w-full rounded-xl border-gray-200 shadow-sm" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Role</label>
                        <select name="role" class="w-full rounded-xl border-gray-200 shadow-sm">
                            <option value="1">Staff</option>
                            <option value="2">Doctor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Employee ID</label>
                        <input type="text" name="employee_id" class="w-full rounded-xl border-gray-200 shadow-sm" placeholder="DOC-123" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Temporary Password</label>
                    <input type="password" name="password" class="w-full rounded-xl border-gray-200 shadow-sm" required>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border-gray-200 shadow-sm" required>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 text-white font-black py-3 rounded-xl hover:bg-blue-700 transition">
                        CONFIRM REGISTRATION
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>