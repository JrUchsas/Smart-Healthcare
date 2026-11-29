<x-guest-layout>
    @if (session('status'))
        <div class="text-center space-y-5">
            <x-auth-session-status class="text-sm font-medium" :status="session('status')" />

            <div>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0f766e] hover:bg-[#115e59] active:scale-[0.98] border border-transparent rounded-lg font-medium text-sm text-white focus:outline-none focus:ring-2 focus:ring-[#0f766e] focus:ring-offset-2 transition-[background-color,transform] duration-150">
                    {{ __('Back to Login') }}
                </a>
            </div>
        </div>
    @else
        <div class="mb-4 text-sm text-zinc-600 dark:text-zinc-400">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <a class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline underline-offset-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f766e]" href="{{ route('login') }}">
                    {{ __('Back to Login') }}
                </a>

                <x-primary-button>
                    {{ __('Email Password Reset Link') }}
                </x-primary-button>
            </div>
        </form>
    @endif
</x-guest-layout>
