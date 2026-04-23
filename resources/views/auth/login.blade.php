<x-guest-layout>
    <x-auth-session-status class="mb-4 border border-white/20 bg-white/10 px-4 py-2 text-xs text-white" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-text-input id="email" class="block w-full border border-white/35 bg-transparent px-4 py-2 text-center text-xs uppercase tracking-wide text-white placeholder:text-white/55" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-text-input id="password" class="field block w-full"
                type="password"
                name="password"
                required autocomplete="current-password"
                placeholder="Password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <input type="hidden" name="remember" value="1">

        <x-primary-button class="w-full justify-center border-none bg-white px-4 py-2 text-xs font-bold text-[#2c4ec4] hover:bg-[#f2f2f2]">
            {{ __('Login') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-[10px] text-white/90">
        <p>Akun demo: `admin@simbest.test`, `wd3@simbest.test`, `ti@simbest.test`</p>
        <p>Password: `password`</p>
        @if (Route::has('password.request'))
            <a class="mt-2 inline-block text-white/80 underline" href="{{ route('password.request') }}">Lupa password</a>
        @endif
    </div>
</x-guest-layout>
