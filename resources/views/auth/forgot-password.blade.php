<x-guest-layout>
    <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl p-6 sm:p-8">
        @if (session('status'))
            <div class="text-center space-y-5">
                <x-auth-session-status class="text-sm font-medium" :status="session('status')" />

                <div>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-9 px-4 bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] border border-transparent rounded-lg font-medium text-[13px] focus:outline-none focus:ring-2 focus:ring-[#2dd4bf]/60 transition-[background-color,transform] duration-150">
                        {{ __('Back to Login') }}
                    </a>
                </div>
            </div>
        @else
            <div class="mb-4 text-sm text-zinc-600 dark:text-[#a1a1a6]">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-5">
                    <a class="text-sm text-zinc-600 dark:text-[#a1a1a6] hover:text-zinc-900 dark:hover:text-[#ededed] underline underline-offset-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2dd4bf]" href="{{ route('login') }}">
                        {{ __('Back to Login') }}
                    </a>

                    <x-primary-button>
                        {{ __('Email Password Reset Link') }}
                    </x-primary-button>
                </div>
            </form>
        @endif
    </div>
</x-guest-layout>
