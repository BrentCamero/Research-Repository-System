<x-guest-layout>

    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <nav class="fixed top-0 left-0 right-0 bg-[#60A5FA] z-50 px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between max-w-7xl mx-auto">
    
                <div class="flex items-center space-x-3 text-white font-semibold text-lg">
                    <img 
                        src="{{ asset('images/logo_AlamDivCity-Photoroom.png') }}" 
                        alt="Alaminos City Division Logo"
                        class="h-10 w-auto object-contain"
                    >
                    <span>Alaminos Research Repository</span>
                </div>
                
                <div class="flex items-center gap-6">
                    <a href="{{ url('/') }}" class="text-white hover:text-blue-100 transition-colors duration-200">Home</a>
                    <a href="{{ url('/about') }}" class="text-white hover:text-blue-100 transition-colors duration-200">About us</a>
                    @if (Route::has('login'))
                    <nav class="flex items-center justify-end gap-4">
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:bg-blue-600 hover:text-white transition-colors duration-300 ease-in-out border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-lg text-sm leading-normal"
                            >
                                Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="text-white hover:text-blue-100 transition-colors duration-200"
                            >
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:bg-blue-600 hover:text-white transition-colors duration-300 ease-in-out border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-lg text-sm leading-normal">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
                </div>
            </div>
        </nav>
    </body>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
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

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
