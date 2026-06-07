<x-app-layout>
    <div class="flex min-h-screen pt-16">
        <!-- Vertical Navbar (simplified) -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" id="sidebar">
            <div class="pt-16">
                <div class="p-6">
                    <div class="text-center mb-8">
                        <svg class="w-12 h-12 text-white mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                        </svg>
                        <h2 class="text-white text-lg font-bold">RESEARCH REPOSITORY</h2>
                    </div>

                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('dashboard') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.whitelist.index') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" clip-rule="evenodd"></path>
                                </svg>
                                Manage Whitelist
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Page Header -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-3xl font-bold text-gray-900">Add Student to Whitelist</h1>
                    <p class="text-gray-600 mt-1">Manually add a single student</p>
                </div>
            </div>

            <!-- Content -->
            <div class="py-8">
                <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-white rounded-lg shadow-sm p-8">
                        <form action="{{ route('teacher.whitelist.store') }}" method="POST">
                            @csrf

                            <!-- LRN -->
                            <div class="mb-6">
                                <label for="lrn" class="block text-sm font-medium text-gray-700 mb-2">LRN <span class="text-red-600">*</span></label>
                                <input type="text" name="lrn" id="lrn" placeholder="12-digit number (e.g., 123456789012)" 
                                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('lrn') border-red-500 @enderror"
                                       value="{{ old('lrn') }}" maxlength="12" pattern="\d{12}">
                                @error('lrn')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-gray-500 text-xs mt-1">Must be exactly 12 digits</p>
                            </div>

                            <!-- Full Name -->
                            <div class="mb-6">
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-600">*</span></label>
                                <input type="text" name="full_name" id="full_name" placeholder="Student's full name" 
                                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('full_name') border-red-500 @enderror"
                                       value="{{ old('full_name') }}">
                                @error('full_name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Section -->
                            <div class="mb-6">
                                <label for="section" class="block text-sm font-medium text-gray-700 mb-2">Section <span class="text-red-600">*</span></label>
                                <input type="text" name="section" id="section" placeholder="e.g., 11-A, Grade 11" 
                                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('section') border-red-500 @enderror"
                                       value="{{ old('section') }}">
                                @error('section')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Grade Level (Optional) -->
                            <div class="mb-6">
                                <label for="grade_level" class="block text-sm font-medium text-gray-700 mb-2">Grade Level <span class="text-gray-500">(Optional)</span></label>
                                <input type="text" name="grade_level" id="grade_level" placeholder="e.g., Grade 11, Grade 12" 
                                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('grade_level') }}">
                            </div>

                            <!-- Strand (Optional) -->
                            <div class="mb-8">
                                <label for="strand" class="block text-sm font-medium text-gray-700 mb-2">Strand <span class="text-gray-500">(Optional)</span></label>
                                <select name="strand" id="strand" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Select Strand --</option>
                                    <option value="ABM" {{ old('strand') === 'ABM' ? 'selected' : '' }}>ABM (Accountancy, Business, Management)</option>
                                    <option value="STEM" {{ old('strand') === 'STEM' ? 'selected' : '' }}>STEM (Science, Technology, Engineering, Mathematics)</option>
                                    <option value="HUMSS" {{ old('strand') === 'HUMSS' ? 'selected' : '' }}>HUMSS (Humanities & Social Sciences)</option>
                                    <option value="GAS" {{ old('strand') === 'GAS' ? 'selected' : '' }}>GAS (General Academic Strand)</option>
                                    <option value="TVL" {{ old('strand') === 'TVL' ? 'selected' : '' }}>TVL (Technical-Vocational Livelihood)</option>
                                </select>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex gap-2">
                                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                                    Add Student
                                </button>
                                <a href="{{ route('teacher.whitelist.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-medium">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Back Link -->
                    <div class="mt-6">
                        <a href="{{ route('teacher.whitelist.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            ← Back to Whitelist
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>

    <script>
        // Real-time LRN validation
        document.getElementById('lrn').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Only digits
            e.target.value = value.substring(0, 12);
        });
    </script>
</x-app-layout>
