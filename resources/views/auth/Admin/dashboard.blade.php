@include('auth.Admin.admin-nav')
<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <h2 class="text-3xl font-black text-gray-900 mb-8 tracking-tight">Clinic Command Center</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-blue-600 p-6 rounded-3xl shadow-lg shadow-blue-200 text-white">
                <p class="text-xs font-bold uppercase opacity-80">Today's Tickets</p>
                <h3 class="text-5xl font-black">{{ $todayTickets }}</h3>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase">Active Doctors</p>
                <h3 class="text-4xl font-black text-gray-900">{{ $doctorCount }}</h3>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase">Total Staff</p>
                <h3 class="text-4xl font-black text-gray-900">{{ $staffCount }}</h3>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase">System Status</p>
                <h3 class="text-xl font-black text-green-500 flex items-center gap-2">
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-ping"></span> ONLINE
                </h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h4 class="font-black text-gray-900 mb-6 uppercase text-sm tracking-widest">Administrative Actions</h4>
                <div class="space-y-4">
                    <a href="{{ route('admin.users.create') }}" class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-blue-50 transition group">
                        <span class="font-bold text-gray-700 group-hover:text-blue-700">Register New Personnel</span>
                        <span class="text-blue-600">→</span>
                    </a>
                    <a href="{{ route('admin.settings') }}" class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-gray-100 transition group">
                        <span class="font-bold text-gray-700">System Configurations</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h4 class="font-black text-gray-900 mb-6 uppercase text-sm tracking-widest">Recent Staff Logins</h4>
                <div class="divide-y divide-gray-50">
                    @foreach($users->take(5) as $user)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800 text-sm">{{ $user->name }}</p>
                            <p class="text-[10px] text-gray-400 italic">{{ $user->role == 2 ? 'Doctor' : 'Staff' }}</p>
                        </div>
                        <span class="text-[10px] text-gray-300 font-mono italic">Recently Active</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>