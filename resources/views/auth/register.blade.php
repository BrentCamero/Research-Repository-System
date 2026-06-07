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
                            Join Our Research Community
                        </h2>
                        
                        <p class="text-lg text-blue-100 mb-8 leading-relaxed">
                            Create your account to submit research papers, collaborate with peers, 
                            and access thousands of academic resources across Alaminos City Division.
                        </p>

                        <!-- Features List -->
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Submit and manage research papers</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Access research from 9 schools</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Collaborate with students and faculty</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-blue-100">Track approval status in real-time</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Scrollable Register Form (Full Height) -->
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

                    <!-- Register Card -->
                    <div class="bg-white rounded-2xl p-8">
                        <!-- Header -->
                        <div class="text-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-900">Create Account</h2>
                            <p class="text-gray-600 mt-2">Join our research community</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="space-y-6" id="registerForm">
                            @csrf

                            <!-- LRN (Learner Reference Number) -->
                            <div>
                                <label for="lrn" class="block text-sm font-medium text-gray-700 mb-2">Learner Reference Number (LRN)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <input id="lrn" 
                                           name="lrn" 
                                           type="text" 
                                           value="{{ old('lrn') }}" 
                                           required 
                                           autofocus
                                           maxlength="12"
                                           inputmode="numeric"
                                           class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           placeholder="Enter 12-digit LRN">
                                    <div id="lrnStatus" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"></div>
                                </div>
                                <p id="lrnMessage" class="mt-2 text-sm text-gray-600"></p>
                                <x-input-error :messages="$errors->get('lrn')" class="mt-2" />
                            </div>

                            <!-- Student Information Section -->
                            <div id="studentInfoSection" class="hidden p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm font-medium text-blue-900" id="studentName"></p>
                                <p class="text-xs text-blue-700" id="studentSection"></p>
                            </div>

                            <!-- Name -->
                            <div id="nameField" class="hidden">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <input id="name" 
                                           name="name" 
                                           type="text" 
                                           value="{{ old('name') }}" 
                                           required 
                                           autocomplete="name"
                                           class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           placeholder="Enter your full name">
                                </div>
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div id="emailField" class="hidden">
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
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="username"
                                           class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           placeholder="Enter your email">
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- School Selection -->
                            <div id="schoolField" class="hidden">
                                <label for="school_id" class="block text-sm font-medium text-gray-700 mb-2">School</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <select id="school_id" 
                                            name="school_id" 
                                            required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 appearance-none bg-white">
                                        <option value="">Select Your School</option>
                                        @foreach(\App\Models\School::all() as $school)
                                            <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <x-input-error :messages="$errors->get('school_id')" class="mt-2" />
                            </div>

                            <!-- Strand Selection -->
                            <div id="strandField" class="hidden">
                                <label for="strand_id" class="block text-sm font-medium text-gray-700 mb-2">Strand</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <select id="strand_id" 
                                            name="strand_id" 
                                            required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 appearance-none bg-white">
                                        <option value="">Select Strand</option>
                                        @foreach(\App\Models\Strand::all() as $strand)
                                            <option value="{{ $strand->id }}" {{ old('strand_id') == $strand->id ? 'selected' : '' }}>
                                                {{ $strand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <x-input-error :messages="$errors->get('strand_id')" class="mt-2" />
                            </div>

                            <!-- Password Section -->
                            <div id="passwordSection" class="hidden space-y-6">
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
                                               autocomplete="new-password"
                                               class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                               placeholder="Create a password">
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                        </div>
                                        <input id="password_confirmation" 
                                               name="password_confirmation" 
                                               type="password" 
                                               required 
                                               autocomplete="new-password"
                                               class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                               placeholder="Confirm your password">
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submitBtn" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl">
                                Create Account
                            </button>

                            <!-- Login Link -->
                            <div class="text-center pt-4">
                                <p class="text-gray-600 text-sm">
                                    Already have an account?
                                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 font-semibold transition-colors duration-200 ml-1">
                                        Sign in here
                                    </a>
                                </p>
                            </div>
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

                // LRN validation and whitelist check
                const lrnInput = document.getElementById('lrn');
                const lrnStatus = document.getElementById('lrnStatus');
                const lrnMessage = document.getElementById('lrnMessage');
                const studentInfoSection = document.getElementById('studentInfoSection');
                const studentName = document.getElementById('studentName');
                const studentSection = document.getElementById('studentSection');
                const passwordSection = document.getElementById('passwordSection');
                const submitBtn = document.getElementById('submitBtn');
                const registerForm = document.getElementById('registerForm');
                
                // Fields to auto-fill and hide
                const nameInput = document.getElementById('name');
                const nameField = document.getElementById('nameField');
                const emailField = document.getElementById('emailField');
                const schoolField = document.getElementById('schoolField');
                const strandField = document.getElementById('strandField');
                const schoolSelect = document.getElementById('school_id');
                const strandSelect = document.getElementById('strand_id');
                
                let isLrnValid = false;

                // Filter input to allow only digits
                lrnInput.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                });

                // Validate LRN on input change (debounced)
                let lrnTimeout;
                lrnInput.addEventListener('input', function() {
                    clearTimeout(lrnTimeout);
                    const lrn = this.value;

                    // Clear message and status
                    lrnStatus.innerHTML = '';
                    lrnMessage.innerHTML = '';
                    studentInfoSection.classList.add('hidden');
                    passwordSection.classList.add('hidden');
                    emailField.classList.add('hidden');
                    // Keep Name, School, Strand hidden during typing
                    nameField.classList.add('hidden');
                    schoolField.classList.add('hidden');
                    strandField.classList.add('hidden');
                    isLrnValid = false;
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

                    // Clear auto-filled values when LRN is cleared
                    nameInput.value = '';
                    nameInput.readOnly = false;
                    nameInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                    schoolSelect.value = '';
                    strandSelect.value = '';

                    // If LRN is empty, don't validate
                    if (lrn.length === 0) {
                        return;
                    }

                    // Show loading message
                    if (lrn.length < 12) {
                        lrnMessage.innerHTML = '<span class="text-gray-500">Enter all 12 digits</span>';
                        return;
                    }

                    lrnTimeout = setTimeout(function() {
                        // Show loading indicator
                        lrnStatus.innerHTML = '<svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                        lrnMessage.innerHTML = '<span class="text-blue-500">Checking whitelist...</span>';

                        // Make AJAX request
                        fetch('/api/whitelist/check-lrn', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({ lrn: lrn })
                        })
                        .then(response => response.json())
                        .then(data => {
                            lrnStatus.innerHTML = '';

                            if (data.valid) {
                                // Success - show checkmark
                                lrnStatus.innerHTML = '<svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                                lrnMessage.innerHTML = `<span class="text-green-600 font-medium">${data.message}</span>`;
                                
                                // Populate student info
                                studentName.innerHTML = `<strong>${data.student.name}</strong>`;
                                studentSection.innerHTML = `Section: ${data.student.section}`;
                                studentInfoSection.classList.remove('hidden');

                                // Auto-fill name field
                                nameInput.value = data.student.name;
                                nameInput.readOnly = true;
                                nameInput.classList.add('bg-gray-100', 'cursor-not-allowed');
                                nameField.classList.add('hidden');

                                // Auto-fill and hide school field
                                if (data.student.school_id) {
                                    schoolSelect.value = data.student.school_id;
                                    schoolField.classList.add('hidden');
                                }

                                // Auto-fill strand if available
                                if (data.student.strand) {
                                    // Try to find strand by name
                                    const strandOptions = Array.from(strandSelect.options);
                                    const matchingOption = strandOptions.find(opt => 
                                        opt.text.toLowerCase().includes(data.student.strand.toLowerCase())
                                    );
                                    if (matchingOption) {
                                        strandSelect.value = matchingOption.value;
                                        strandField.classList.add('hidden');
                                    }
                                }

                                // Show email and password sections and enable submit
                                emailField.classList.remove('hidden');
                                passwordSection.classList.remove('hidden');
                                isLrnValid = true;
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            } else if (data.exists) {
                                // Account already exists
                                lrnStatus.innerHTML = '<svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0-12a9 9 0 110 18 9 9 0 010-18z"></path></svg>';
                                lrnMessage.innerHTML = `<span class="text-yellow-600">${data.message}</span>`;
                                isLrnValid = false;
                                submitBtn.disabled = true;
                                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            } else {
                                // Not in whitelist
                                lrnStatus.innerHTML = '<svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
                                lrnMessage.innerHTML = `<span class="text-red-600">${data.message}</span>`;
                                isLrnValid = false;
                                submitBtn.disabled = true;
                                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            lrnStatus.innerHTML = '<svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
                            lrnMessage.innerHTML = '<span class="text-red-600">Error checking whitelist. Please try again.</span>';
                        });
                    }, 500); // Debounce for 500ms
                });

                // Form submission validation
                registerForm.addEventListener('submit', function(e) {
                    if (!isLrnValid) {
                        e.preventDefault();
                        lrnMessage.innerHTML = '<span class="text-red-600">Please verify your LRN first</span>';
                    }
                });
            });
        </script>
    </body>
</x-guest-layout>