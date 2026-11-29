<x-guest-layout>
    <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-[22px] font-medium tracking-[-0.02em] text-zinc-900 dark:text-[#ededed]">Sign in to Smart Healthcare</h2>
            <p class="text-[13px] text-zinc-600 dark:text-[#a1a1a6] mt-1">Access your patient, doctor, or administrator portal</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-zinc-300 dark:border-zinc-600 dark:bg-[#111214] text-[#0f766e] shadow-xs focus:ring-[#0f766e]" name="remember">
                <span class="ms-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-5">
            @if (Route::has('password.request'))
                <a class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline underline-offset-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f766e]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- Register Link -->
        <div class="mt-6 pt-5 border-t border-zinc-900/10 dark:border-white/10 text-center">
            <p class="text-sm text-zinc-600 dark:text-zinc-400">
                Don't have an account?
                <a class="font-medium text-[#0f766e] dark:text-[#2dd4bf] hover:text-[#115e59] dark:hover:text-[#5eead4] underline underline-offset-4 ms-1" href="{{ route('register.patient') }}">
                    Register
                </a>
            </p>
        </div>
    </form>
    </div>
</x-guest-layout>
