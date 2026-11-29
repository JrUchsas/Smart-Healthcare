<x-guest-layout>
    <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl p-6 sm:p-8">
        <div class="mb-6">
            <div class="text-xs font-mono text-[#0f766e] dark:text-[#2dd4bf] mb-1">Medical Practitioner Portal</div>
            <h2 class="text-[22px] font-medium tracking-[-0.02em] text-zinc-900 dark:text-[#ededed]">Doctor Registration</h2>
            <p class="text-[13px] text-zinc-600 dark:text-[#a1a1a6] mt-1">Join the medical network and configure consultation shifts</p>
            <div class="mt-3 px-3 py-2 bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-lg text-xs text-zinc-700 dark:text-[#a1a1a6] flex items-center justify-between">
                <span>Looking for care as a patient?</span>
                <a href="{{ route('register.patient') }}" class="font-medium text-[#0f766e] dark:text-[#2dd4bf] hover:underline underline-offset-2">Register as a Patient</a>
            </div>
        </div>

        <form method="POST" action="{{ route('register.doctor') }}">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" :value="__('Doctor Name')" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Dr. Sarah Jenkins" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Professional Email')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="doctor@smarthealthcare.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Qualification -->
        <div class="mt-4">
            <x-input-label for="qualification" :value="__('Medical Qualification')" />
            <x-text-input id="qualification" class="block mt-1.5 w-full" type="text" name="qualification" :value="old('qualification')" placeholder="MBBS, MD (Cardiology)" />
            <x-input-error :messages="$errors->get('qualification')" class="mt-2" />
        </div>

        <!-- Phone Number -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Contact Phone Number')" />
            <x-text-input id="phone" class="block mt-1.5 w-full" type="text" name="phone" :value="old('phone')" placeholder="+880 1712-345678" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline underline-offset-4 rounded-md" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register as Doctor') }}
            </x-primary-button>
        </div>
    </form>
    </div>
</x-guest-layout>
