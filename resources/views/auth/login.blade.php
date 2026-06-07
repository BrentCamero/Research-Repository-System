<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <body class="min-h-screen">
        <!-- Navbar -->
        <nav class="fixed top-0 left-0 right-0 bg-[#60A5FA] z-50 px-4 lg:px-8 py-3 shadow-lg">
            <div class="flex items-center justify-between max-w-7xl mx-auto">
                <!-- Logo and Brand -->
                <div class="flex items-center space-x-2 lg:space-x-3 text-white font-semibold text-sm lg:text-lg">
                    <img 
                        src="{{ asset('images/logo_AlamDivCity-Photoroom.png') }}" 
                        alt="Alaminos City Division Logo"
                        class="h-8 lg:h-10 w-auto object-contain"
                    >
                    <span class="hidden sm:inline">Alaminos Research Repository</span>
                    <span class="sm:hidden">Research Repo</span>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-6">
                    <a href="{{ url('/') }}" class="text-white hover:text-blue-100 transition-colors duration-200 font-medium">Home</a>
                    <a href="{{ url('/about') }}" class="text-white hover:text-blue-100 transition-colors duration-200 font-medium">About us</a>
                    @if (Route::has('login'))
                        <div class="flex items-center gap-4">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="inline-block px-4 py-2 bg-white/20 text-white hover:bg-white/30 transition-colors duration-300 rounded-lg text-sm font-medium"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="text-white hover:text-blue-100 transition-colors duration-200 font-medium bg-white/20 px-3 py-1 rounded-lg"
                                >
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-block px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 transition-colors duration-300 rounded-lg text-sm font-medium">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button id="mobile-menu-button" class="text-white p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden absolute top-full left-0 right-0 bg-[#60A5FA] border-t border-blue-400 shadow-lg">
                <div class="px-4 py-4 space-y-4">
                    <a href="{{ url('/') }}" class="block text-white hover:text-blue-100 transition-colors duration-200 font-medium py-2">Home</a>
                    <a href="{{ url('/about') }}" class="block text-white hover:text-blue-100 transition-colors duration-200 font-medium py-2">About us</a>
                    @if (Route::has('login'))
                        <div class="pt-2 border-t border-blue-400 space-y-3">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="block w-full text-center px-4 py-2 bg-white/20 text-white hover:bg-white/30 transition-colors duration-300 rounded-lg text-sm font-medium"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="block text-white hover:text-blue-100 transition-colors duration-200 font-medium py-2 bg-white/20 px-3 rounded"
                                >
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="block w-full text-center px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 transition-colors duration-300 rounded-lg text-sm font-medium">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Main Content - Full Screen Split Layout -->
        <div class="min-h-screen lg:flex">
            <!-- Left Side - Fixed Background Image with Content (Full Height) -->
            <div class="hidden lg:flex lg:w-1/2 min-h-screen fixed left-0 top-0 bottom-0">
                <!-- Background Image -->
                <div 
                    class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-fixed"
                    style="background-image: url('{{ asset('images/alaminos division.jpg') }}'); filter: blur(8px);"
                ></div>
                
                <!-- Dark Overlay with Blur -->
                <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm"></div>
                
                <!-- Content - ADDED MARGIN TOP TO PUSH CONTENT BELOW NAVBAR -->
                <div class="relative z-10 flex flex-col justify-center h-full px-12 lg:px-16 text-white mt-10">
                    <div class="max-w-md">
                        <!-- Logo -->
                        <div class="flex items-center space-x-3 mb-8">
                            <img 
                                src="{{ asset('images/logo_AlamDivCity-Photoroom.png') }}" 
                                alt="Alaminos City Division Logo"
                                class="h-16 w-auto object-contain"
                            >
                            <div>
                                <h1 class="text-2xl font-bold">Alaminos City Division</h1>
                                <p class="text-blue-200 text-sm">Research Repository System</p>
                            </div>
                        </div>

                        <!-- Welcome Message -->
                        <h2 class="text-4xl font-bold mb-6 leading-tight">
                            Welcome to Our Research Community
                        </h2>
                        
                        <p class="text-lg text-blue-100 mb-8 leading-relaxed">
                            Access thousands of research papers, collaborate with students and faculty, 
                            and contribute to the growing knowledge base of Alaminos City Division.
                        </p>

                        <!-- Features List -->
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Access research papers from 9 schools</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Advanced search and filtering</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Secure and reliable platform</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">24/7 access to research materials</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Scrollable Login Form (Full Height) -->
            <div class="w-full lg:ml-auto lg:w-1/2 min-h-screen flex items-center justify-start px-4 sm:px-6 lg:px-8 py-12 bg-white">
                <div class="w-full max-w-md mx-auto lg:mx-0 lg:ml-8 space-y-8 mt-16 lg:mt-0">
                    <!-- Mobile Logo (shown only on mobile) -->
                    <div class="lg:hidden text-center mb-8">
                        <div class="flex items-center justify-center space-x-3 mb-4">
                            <img 
                                src="{{ asset('images/logo_AlamDivCity-Photoroom.png') }}" 
                                alt="Alaminos City Division Logo"
                                class="h-12 w-auto object-contain"
                            >
                            <div class="text-left">
                                <h1 class="text-lg font-bold text-gray-900">Alaminos City Division</h1>
                                <p class="text-gray-600 text-sm">Research Repository System</p>
                            </div>
                        </div>
                    </div>

                    <!-- Login Card -->
                    <div class="bg-white rounded-2xl p-8">
                        <!-- Header -->
                        <div class="text-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
                            <p class="text-gray-600 mt-2">Sign in to your account</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                        </svg>
                                    </div>
                                    <input id="email" 
                                           name="email" 
                                           type="email" 
                                           :value="old('email')" 
                                           required 
                                           autofocus 
                                           autocomplete="username"
                                           class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           placeholder="Enter your email">
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                    </div>
                                    <input id="password" 
                                           name="password" 
                                           type="password" 
                                           required 
                                           autocomplete="current-password"
                                           class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           placeholder="Enter your password">
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="flex items-center justify-between">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" 
                                           type="checkbox" 
                                           name="remember"
                                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a class="text-sm text-blue-600 hover:text-blue-500 transition-colors duration-200 font-medium" href="{{ route('password.request') }}">
                                        {{ __('Forgot password?') }}
                                    </a>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl">
                                Sign In
                            </button>

                            <!-- Register Link -->
                            @if (Route::has('register'))
                                <div class="text-center pt-4">
                                    <p class="text-gray-600 text-sm">
                                        Don't have an account?
                                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500 font-semibold transition-colors duration-200 ml-1">
                                            Create one here
                                        </a>
                                    </p>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Mobile menu functionality
            document.addEventListener('DOMContentLoaded', function() {
                const mobileMenuButton = document.getElementById('mobile-menu-button');
                const mobileMenu = document.getElementById('mobile-menu');

                if (mobileMenuButton && mobileMenu) {
                    mobileMenuButton.addEventListener('click', function() {
                        mobileMenu.classList.toggle('hidden');
                        
                        // Change icon based on menu state
                        const icon = mobileMenuButton.querySelector('svg');
                        if (mobileMenu.classList.contains('hidden')) {
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                        } else {
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                        }
                    });

                    // Close mobile menu when clicking outside
                    document.addEventListener('click', function(event) {
                        if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                            mobileMenu.classList.add('hidden');
                            const icon = mobileMenuButton.querySelector('svg');
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                        }
                    });

                    // Close mobile menu on window resize
                    window.addEventListener('resize', function() {
                        if (window.innerWidth >= 1024) {
                            mobileMenu.classList.add('hidden');
                            const icon = mobileMenuButton.querySelector('svg');
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                        }
                    });
                }
            });
        </script>
    </body>
</x-guest-layout>