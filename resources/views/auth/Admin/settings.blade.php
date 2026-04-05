@include('auth.Admin.admin-nav')
<x-app-layout>
    <div class="ml-64 py-12 px-8">
        <h2 class="text-3xl font-black text-gray-900 mb-8">System Settings</h2>
        
        <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl space-y-6">
            @csrf
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 divide-y">
                <div class="p-6 flex items-center justify-between">
                    <div class="max-w-xs">
                        <h4 class="font-bold text-gray-900">Clinic Display Name</h4>
                        <p class="text-xs text-gray-500">How the clinic name appears on tickets and headers.</p>
                    </div>
                    <input type="text" name="clinic_name" value="{{ $settings['clinic_name'] ?? 'PC(CIS) Clinic' }}" class="rounded-xl border-gray-200 w-64">
                </div>

                <div class="p-6 flex items-center justify-between">
                    <div class="max-w-xs">
                        <h4 class="font-bold text-gray-900">Queue Status</h4>
                        <p class="text-xs text-gray-500">Instantly stop the issuance of new e-tickets.</p>
                    </div>
                    <select name="queue_active" class="rounded-xl border-gray-200 w-64">
                        <option value="1" {{ ($settings['queue_active'] ?? '1') == '1' ? 'selected' : '' }}>Active (Accepting Patients)</option>
                        <option value="0" {{ ($settings['queue_active'] ?? '1') == '0' ? 'selected' : '' }}>Paused (Emergency Only)</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-10 py-3 rounded-xl font-black shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                SAVE SYSTEM CONFIGURATION
            </button>
        </form>
    </div>
</x-app-layout>