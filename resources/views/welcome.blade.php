<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Alaminos City Division Research Repository</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            
        @endif

        <style>
            /* Custom animations */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .fade-in-up {
                animation: fadeInUp 0.8s ease-out;
            }
            
            .glass-effect {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            /* Subtle color accents for feature cards */
            .research-library-accent {
                border-left: 4px solid #F59E0B;
            }

            .smart-search-accent {
                border-left: 4px solid #10B981;
            }

            .collaborative-accent {
                border-left: 4px solid #EF4444;
            }

            .description-bg {
                background: rgba(31, 41, 55, 0.4);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(75, 85, 99, 0.3);
            }
        </style>
    </head>
    <body 
        style="background-image: url('{{ asset('images/alaminos division.jpg') }}');
               background-size: cover;
               background-position: center;
               background-repeat: no-repeat;
               background-attachment: fixed;"
        class="text-[#1b1b18] dark:text-white min-h-screen"
    >

        <!-- Responsive Navbar -->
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
                    <a href="{{ url('/') }}" class="text-white hover:text-blue-100 transition-colors duration-200 font-medium bg-white/20 px-3 py-1 rounded-lg">Home</a>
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

        <!-- Main Content -->
        <div class="pt-20 lg:pt-24 pb-12 px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="max-w-6xl mx-auto text-center fade-in-up">
                <!-- Welcome Message -->
                <div class="mb-8 lg:mb-12">
                    <div class="glass-effect rounded-2xl p-6 lg:p-8 mb-8 inline-block">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-4">
                            Welcome to
                        </h1>
                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-blue-100 mb-2">
                            Alaminos City Division
                        </h2>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-50">
                            Research Repository System
                        </h3>
                    </div>
                    
                    <!-- Description with subtle dark background -->
                    <p class="text-base lg:text-lg text-white max-w-3xl mx-auto leading-relaxed rounded-xl p-6 description-bg shadow-lg">
                        Discover, explore, and access a comprehensive collection of research papers, academic studies, and educational resources from Alaminos City Division.
                    </p>
                </div>

                <!-- Feature Cards with subtle color accents -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mt-12 lg:mt-16 mb-12 lg:mb-16">
                    <!-- Research Library - Yellow accent -->
                    <div class="glass-effect rounded-xl lg:rounded-2xl p-6 lg:p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 research-library-accent">
                        <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 lg:mb-6">
                            <svg class="w-6 h-6 lg:w-8 lg:h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg lg:text-xl font-semibold mb-3 lg:mb-4 text-white">Research Library</h4>
                        <p class="text-blue-100 text-sm lg:text-base">Access student research papers across all senior high schools at Alaminos City Division.</p>
                    </div>

                    <!-- Smart Search - Green accent -->
                    <div class="glass-effect rounded-xl lg:rounded-2xl p-6 lg:p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 smart-search-accent">
                        <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 lg:mb-6">
                            <svg class="w-6 h-6 lg:w-8 lg:h-8 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg lg:text-xl font-semibold mb-3 lg:mb-4 text-white">Smart Search</h4>
                        <p class="text-blue-100 text-sm lg:text-base">Find relevant research quickly with our advanced search and filtering capabilities.</p>
                    </div>

                    <!-- Collaborative - Red accent -->
                    <div class="glass-effect rounded-xl lg:rounded-2xl p-6 lg:p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 collaborative-accent">
                        <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 lg:mb-6">
                            <svg class="w-6 h-6 lg:w-8 lg:h-8 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg lg:text-xl font-semibold mb-3 lg:mb-4 text-white">Collaborative</h4>
                        <p class="text-blue-100 text-sm lg:text-base">To broaden your research, visit research at all of the Alaminos City Division's senior high schools.</p>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="mt-8 lg:mt-12 fade-in-up" style="animation-delay: 0.3s;">
                    @guest
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 lg:px-8 py-3 lg:py-4 bg-white text-blue-600 font-semibold rounded-full hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-sm lg:text-base">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                Get Started
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 lg:px-8 py-3 lg:py-4 glass-effect text-white font-semibold rounded-full hover:bg-white/20 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-sm lg:text-base">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Sign In
                            </a>
                        </div>
                    @else
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 lg:px-8 py-3 lg:py-4 bg-white text-blue-600 font-semibold rounded-full hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-sm lg:text-base">
                            <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            Go to Dashboard
                        </a>
                    @endguest
                </div>

                <!-- Stats Section -->
                <div class="mt-12 lg:mt-16 grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-8 max-w-2xl mx-auto">
                    <?php
                    // Get real counts from database
                    $researchCount = App\Models\ResearchPaper::count();
                    $schoolCount = App\Models\School::count();
                    $studentCount = App\Models\User::where('role', 'student')->where('is_approved', true)->count();
                    $teacherCount = App\Models\User::where('role', 'teacher')->where('is_approved', true)->count();
                    ?>
                    
                    <div class="text-center glass-effect rounded-xl p-4">
                        <div class="text-xl lg:text-2xl font-bold text-white">{{ $researchCount }}</div>
                        <div class="text-blue-100 text-xs lg:text-sm">Research Papers</div>
                    </div>
                    <div class="text-center glass-effect rounded-xl p-4">
                        <div class="text-xl lg:text-2xl font-bold text-white">{{ $schoolCount }}</div>
                        <div class="text-blue-100 text-xs lg:text-sm">Schools</div>
                    </div>
                    <div class="text-center glass-effect rounded-xl p-4">
                        <div class="text-xl lg:text-2xl font-bold text-white">{{ $studentCount }}</div>
                        <div class="text-blue-100 text-xs lg:text-sm">Students</div>
                    </div>
                    <div class="text-center glass-effect rounded-xl p-4">
                        <div class="text-xl lg:text-2xl font-bold text-white">{{ $teacherCount }}</div>
                        <div class="text-blue-100 text-xs lg:text-sm">Teachers</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-[#60A5FA]/80 backdrop-blur-sm border-t border-blue-400 py-8 px-4 lg:px-8">
            <div class="max-w-6xl mx-auto text-center">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-2 text-white">
                        <img 
                            src="{{ asset('images/logo_AlamDivCity-Photoroom.png') }}" 
                            alt="Alaminos City Division Logo"
                            class="h-8 w-auto object-contain"
                        >
                        <span class="font-semibold">Alaminos City Division</span>
                    </div>
                    <div class="text-blue-100 text-sm">
                        &copy; 2025 Alaminos Research Repository System. All rights reserved.
                    </div>
                </div>
            </div>
        </footer>

        <script>
            // Mobile menu functionality
            document.addEventListener('DOMContentLoaded', function() {
                const mobileMenuButton = document.getElementById('mobile-menu-button');
                const mobileMenu = document.getElementById('mobile-menu');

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
            });
        </script>
    </body>
</html>