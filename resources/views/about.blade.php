<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>About Us - Alaminos City Division Research Repository</title>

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

            .content-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .sdg-card {
                background: linear-gradient(135deg, #1a56db 0%, #1e429f 100%);
                border: 1px solid #3730a3;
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
                    <a href="{{ url('/') }}" class="text-white hover:text-blue-100 transition-colors duration-200 font-medium">Home</a>
                    <a href="{{ url('/about') }}" class="text-white hover:text-blue-100 transition-colors duration-200 font-medium bg-white/20 px-3 py-1 rounded-lg">About us</a>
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
                    <a href="{{ url('/about') }}" class="block text-white hover:text-blue-100 transition-colors duration-200 font-medium py-2 bg-white/20 px-3 rounded">About us</a>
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
            <div class="max-w-6xl mx-auto">
                <!-- Page Header -->
                <div class="text-center mb-12 fade-in-up">
                    <div class="glass-effect rounded-2xl p-6 lg:p-8 inline-block">
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                            About Our Project
                        </h1>
                        <p class="text-lg lg:text-xl text-blue-100 max-w-3xl mx-auto">
                            Learn about our mission to enhance research accessibility for Senior High School students in Alaminos City Division
                        </p>
                    </div>
                </div>

                <!-- Project Overview Section -->
                <div class="fade-in-up mb-12">
                    <div class="content-card rounded-2xl p-8 shadow-lg">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800">Project Overview</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            <p class="text-lg mb-6">
                                This project, called <strong>"Research Repository System for Enhanced Research Accessibility for Senior High School Students in Alaminos City Division"</strong>, seeks to create a single centralized web repository system that maximizes the accessibility, organization and preservation of students' research outputs across nine (9) public senior high schools in the Alaminos City Division.
                            </p>
                            <p class="text-lg mb-6">
                                Currently, research papers are stored physically, making it difficult to locate research papers and causing them to be duplicated and inaccessible, in addition to other management challenges. The repository system will address these topics as a safe, digital repository to store, search, upload, and access research papers, anytime and anywhere.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Methodology & Development Section -->
                <div class="fade-in-up mb-12" style="animation-delay: 0.2s;">
                    <div class="content-card rounded-2xl p-8 shadow-lg">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800">Methodology & Development</h2>
                        </div>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-4">Research Approach</h3>
                                <p class="text-gray-700 mb-4">
                                    The system was developed and implemented using descriptive and developmental research methods guided by Agile Software Development methods of design and implementation to build the system through iterative prototyping and user feedback.
                                </p>
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <h4 class="font-semibold text-blue-800 mb-2">Data Collection</h4>
                                    <p class="text-blue-700 text-sm">
                                        Data were gathered from 87 respondents, which included students, faculty members, and research coordinators in the schools.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-4">System Architecture</h3>
                                <p class="text-gray-700 mb-4">
                                    The repository system whenever constructed via three role access for super administrators, administrators, and users provided organized management and appropriate access.
                                </p>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <h4 class="font-semibold text-green-800 mb-2">System Evaluation</h4>
                                    <p class="text-green-700 text-sm">
                                        Evaluation of the system revealed acceptable for functionality, efficiency, usability, compatibility, reliability, and security with an Overall rating interpreted as excellent.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Impact & SDG Section -->
                <div class="fade-in-up mb-12" style="animation-delay: 0.4s;">
                    <div class="sdg-card rounded-2xl p-8 shadow-lg text-white">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl lg:text-3xl font-bold">Impact & Sustainable Development</h2>
                        </div>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-xl font-semibold mb-4">Educational Impact</h3>
                                <p class="text-blue-100 leading-relaxed">
                                    The Research Repository System has established a substantial ease of access to research in making collaboration among schools easier while enhancing the research culture in Alaminos City Division.
                                </p>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-4">UN Sustainable Development Goals</h3>
                                <div class="bg-white/10 rounded-lg p-4">
                                    <div class="flex items-center mb-3">
                                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                                            <span class="text-blue-600 font-bold text-lg">4</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white">SDG 4</h4>
                                            <p class="text-blue-100 text-sm">Quality Education</p>
                                        </div>
                                    </div>
                                    <p class="text-blue-100 text-sm">
                                        The RRS adopts the United Nations Sustainable Development Goal (SDG) No. 4 on Quality Education, ensuring inclusive and equitable quality education and promoting lifelong learning opportunities for all.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Key Features Section -->
                <div class="fade-in-up" style="animation-delay: 0.6s;">
                    <div class="content-card rounded-2xl p-8 shadow-lg">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800">Key Achievements</h2>
                        </div>
                        <div class="grid md:grid-cols-3 gap-6">
                            <div class="text-center p-6 bg-blue-50 rounded-xl">
                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="font-semibold text-gray-800 text-lg mb-1">Schools Served</div>
                                <p class="text-gray-600 text-sm">Public senior high schools in Alaminos City Division</p>
                            </div>
                            
                            <div class="text-center p-6 bg-green-50 rounded-xl">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="font-semibold text-gray-800 text-lg mb-1">Participants</div>
                                <p class="text-gray-600 text-sm">Students, faculty, and research coordinators involved</p>
                            </div>
                            
                            <div class="text-center p-6 bg-purple-50 rounded-xl">
                                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div class="font-semibold text-gray-800 text-lg mb-1">Digital Access</div>
                                <p class="text-gray-600 text-sm">Research papers accessible anytime, anywhere</p>
                            </div>
                        </div>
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