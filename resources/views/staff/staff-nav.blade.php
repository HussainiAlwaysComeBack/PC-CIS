<aside class="w-64 min-h-screen bg-white border-r border-gray-100 hidden md:flex flex-col shrink-0">
    <div class="p-8 mb-4">
        <h1 class="text-2xl font-black tracking-tighter text-gray-900 uppercase">
            PC<span class="text-blue-600">.</span>CIS
        </h1>
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mt-1">
            Staff Operations
        </p>
    </div>

    <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
        <div class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Main</div>

        <a href="{{ route('staff.dashboard') }}" 
           class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all {{ request()->routeIs('staff.dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xs font-bold uppercase tracking-tight">Dashboard</span>
        </a>

        <div class="pt-6 pb-3 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Patient Management</div>

        <a href="{{ route('patients.create') }}" 
           class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all {{ request()->routeIs('patients.create') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xs font-bold uppercase tracking-tight">New Registration</span>
        </a>

        <a href="{{ route('staff.patients.index') }}" 
           class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all {{ request()->routeIs('staff.patients.index') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xs font-bold uppercase tracking-tight">Records Vault</span>
        </a>

        <div class="pt-6 pb-3 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Clinic Flow</div>

        <a href="{{ route('staff.queue') }}" 
           class="flex items-center gap-3 px-5 py-3 rounded-2xl transition-all {{ request()->routeIs('staff.queue') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xs font-bold uppercase tracking-tight">Live Queue</span>
        </a>
    </nav>

    <div class="p-6 bg-gray-50 m-4 rounded-3xl border border-gray-100">
        <div class="mb-4">
            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Logged In As</p>
            <p class="text-sm font-black text-gray-900 truncate">{{ Auth::user()->name }}</p>
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 bg-white border border-gray-200 text-gray-700 hover:bg-red-50 hover:text-red-600 hover:border-red-100 transition-all rounded-2xl font-bold text-[10px] uppercase tracking-widest shadow-sm">
                Sign Out
            </button>
        </form>
    </div>
</aside>