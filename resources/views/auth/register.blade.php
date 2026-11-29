<x-guest-layout>
    <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-[22px] font-medium tracking-[-0.02em] text-zinc-900 dark:text-[#ededed]">Create an account</h2>
            <p class="text-[13px] text-zinc-600 dark:text-[#a1a1a6] mt-1">Select your role to set up your Smart Healthcare profile</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Account Type Selector -->
        <div class="mb-4">
            <x-input-label for="user_type" :value="__('Account role')" />
            <div class="grid grid-cols-2 gap-3 mt-1.5">
                <label class="flex items-center p-3 border border-zinc-900/15 dark:border-white/15 rounded-lg cursor-pointer hover:bg-[#f6f5f1] dark:hover:bg-[#222429] has-[:checked]:border-[#0f766e] dark:has-[:checked]:border-[#2dd4bf] has-[:checked]:bg-[#0f766e]/10 transition-colors duration-150">
                    <input type="radio" name="user_type" value="patient" class="text-[#0f766e] focus:ring-[#0f766e]" {{ old('user_type', 'patient') === 'patient' ? 'checked' : '' }}>
                    <span class="ms-2 text-sm font-medium text-zinc-800 dark:text-zinc-200">Patient</span>
                </label>
                <label class="flex items-center p-3 border border-zinc-900/15 dark:border-white/15 rounded-lg cursor-pointer hover:bg-[#f6f5f1] dark:hover:bg-[#222429] has-[:checked]:border-[#0f766e] dark:has-[:checked]:border-[#2dd4bf] has-[:checked]:bg-[#0f766e]/10 transition-colors duration-150">
                    <input type="radio" name="user_type" value="doctor" class="text-[#0f766e] focus:ring-[#0f766e]" {{ old('user_type') === 'doctor' ? 'checked' : '' }}>
                    <span class="ms-2 text-sm font-medium text-zinc-800 dark:text-zinc-200">Doctor</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nadia Rahman" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1.5 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline underline-offset-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f766e]" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
    </div>
</x-guest-layout>
