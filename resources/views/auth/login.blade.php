<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-black tracking-tighter text-blue-600">
            PC<span class="text-gray-800">CIS</span>
        </h1>
        <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-bold mt-1">
            Patient Centric & Clinical Information System
        </p>
    </div>



    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1 ml-1 tracking-widest">Medical ID / Email</label>
            <x-text-input id="email" class="block w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm bg-gray-50/50 py-3" 
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1 ml-1 tracking-widest">Security Key / Password</label>
            <x-text-input id="password" class="block w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm bg-gray-50/50 py-3"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between px-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-xs text-gray-500 font-medium italic">{{ __('Remember this device') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs text-gray-400 hover:text-blue-600 font-bold transition-colors" href="{{ route('password.request') }}">
                    {{ __('Recovery Access') }}
                </a>
            @endif
        </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <a href="{{ route('auth.google') }}" 
           class="flex items-center justify-center gap-3 w-full py-4 bg-white border-2 border-gray-100 rounded-2xl hover:bg-gray-50 hover:border-blue-100 transition-all group shadow-sm">
            <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-5 h-5 group-hover:scale-110 transition-transform" alt="Google">
            <span class="text-sm font-black text-gray-700 uppercase tracking-tight">Continue with Google</span>
        </a>
    </div>

    <div class="relative py-6">
        <div class="absolute inset-0 flex items-center">
            <span class="w-full border-t border-gray-100"></span>
        </div>
        <div class="relative flex justify-center text-[10px] uppercase font-black text-gray-300">
            <span class="bg-white px-4 tracking-[0.2em]">Internal Auth</span>
        </div>
    </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl shadow-lg shadow-gray-200 transition-all active:scale-[0.98] text-xs uppercase tracking-widest">
                {{ __('Authorize Entry') }}
            </button>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-tight">
                New to the clinic? 
                <a class="text-blue-600 hover:text-blue-800 font-black ml-1 underline underline-offset-4" href="{{ route('register') }}">
                    Create Patient Account
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>