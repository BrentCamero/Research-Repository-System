<x-guest-layout>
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
                                    class="text-white hover:text-blue-100 transition-colors duration-200 font-medium"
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
                                    class="block text-white hover:text-blue-100 transition-colors duration-200 font-medium py-2"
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
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Left Side - Fixed Background Image with Content (Full Height) -->
            <div class="hidden lg:flex lg:w-1/2 min-h-screen fixed left-0 top-0 bottom-0">
                <!-- Background Image -->
                <div 
                    class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-fixed"
                    style="background-image: url('{{ asset('images/alaminos division.jpg') }}'); filter: blur(8px);"
                ></div>
                
                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                
                <!-- Content -->
                <div class="relative z-10 flex flex-col justify-center h-full px-12 lg:px-16 text-white">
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
                            Registration Submitted
                        </h2>
                        
                        <p class="text-lg text-blue-100 mb-8 leading-relaxed">
                            Thank you for joining our research community! Your account is currently under review and will be activated soon.
                        </p>

                        <!-- Features List -->
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Secure account verification</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Quick approval process</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Email notification</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Ready for research submission</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Scrollable Pending Approval Content (Full Height) -->
            <div class="w-full lg:ml-auto lg:w-1/2 min-h-screen flex items-center justify-start px-4 sm:px-6 lg:px-8 py-12 bg-white">
                <div class="w-full max-w-md mx-auto lg:mx-0 lg:ml-8 space-y-8">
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

                    <!-- Pending Approval Card -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100 text-center">
                        @if(session('student_approved'))
                            <!-- Success Icon - Approved -->
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>

                            <!-- Header - Approved -->
                            <div class="mb-6">
                                <h2 class="text-3xl font-bold text-gray-900 mb-3">Registration Successful!</h2>
                                <div class="w-16 h-1 bg-green-500 rounded-full mx-auto"></div>
                            </div>

                            <!-- Message - Approved -->
                            <div class="space-y-4 mb-8">
                                <p class="text-lg text-gray-700 leading-relaxed">
                                    Your account has been approved and is ready to use!
                                </p>
                                <p class="text-gray-600 leading-relaxed">
                                    You can now log in and start exploring the research repository. Welcome to our community!
                                </p>
                            </div>

                            <!-- Additional Info - Approved -->
                            <div class="bg-green-50 rounded-lg p-4 mb-6">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-sm text-green-800">
                                        Your account is active and you can start using the platform immediately!
                                    </p>
                                </div>
                            </div>

                            <!-- Action Button - Approved -->
                            <div class="mt-6">
                                <a href="{{ route('login') }}" 
                                   class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-200 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                    Login Now
                                </a>
                            </div>
                        @else
                            <!-- Success Icon - Pending -->
                            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>

                            <!-- Header - Pending -->
                            <div class="mb-6">
                                <h2 class="text-3xl font-bold text-gray-900 mb-3">Registration Submitted</h2>
                                <div class="w-16 h-1 bg-yellow-500 rounded-full mx-auto"></div>
                            </div>

                            <!-- Message - Pending -->
                            <div class="space-y-4 mb-8">
                                <p class="text-lg text-gray-700 leading-relaxed">
                                    Your registration has been successfully submitted for approval.
                                </p>
                                <p class="text-gray-600 leading-relaxed">
                                    Please wait for your teacher to approve your account. You will receive an email notification when your account is activated and ready to use.
                                </p>
                            </div>

                            <!-- Additional Info - Pending -->
                            <div class="bg-yellow-50 rounded-lg p-4 mb-6">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-sm text-yellow-800">
                                        Approval typically takes 24-48 hours. If you have any questions, please contact your teacher directly.
                                    </p>
                                </div>
                            </div>

                            <!-- Action Button - Pending -->
                            <div class="mt-6">
                                <a href="{{ route('login') }}" 
                                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                    Return to Login
                                </a>
                            </div>
                        @endif

                        <!-- Support Text -->
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500">
                                Need help? Contact your school administrator or teacher for assistance.
                            </p>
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