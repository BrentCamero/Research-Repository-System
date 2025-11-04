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
        <h2 class="text-2xl font-bold mb-4">Registration Submitted</h2>
        <p>Your registration has been submitted for approval.</p>
        <p>Please wait for your teacher to approve your account. You will receive an email when your account is activated.</p>
    </div>

    <div class="mt-4 flex items-center justify-between">
        <a href="{{ route('login') }}" class="underline text-sm text-gray-600 hover:text-gray-900">
            Return to login
        </a>
    </div>
</x-guest-layout>