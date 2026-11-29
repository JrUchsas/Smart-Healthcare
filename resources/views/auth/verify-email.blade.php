<x-guest-layout>
    <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl p-6 sm:p-8">
        <div class="mb-4 text-sm text-zinc-600 dark:text-[#a1a1a6]">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-[#15803d] dark:text-[#4cc38a]">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="mt-5 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <x-primary-button>
                        {{ __('Resend Verification Email') }}
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="underline text-sm text-zinc-600 dark:text-[#a1a1a6] hover:text-zinc-900 dark:hover:text-[#ededed] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2dd4bf]">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
