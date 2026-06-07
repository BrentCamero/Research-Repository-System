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
                    <h1 class="text-3xl font-bold text-gray-900">Upload Student Whitelist</h1>
                    <p class="text-gray-600 mt-1">Import students from CSV or Excel file</p>
                </div>
            </div>

            <!-- Content -->
            <div class="py-8">
                <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                            @if(session('errors') && count(session('errors')) > 0)
                                <div class="mt-3 text-sm text-green-700">
                                    <p class="font-medium mb-2">Rows skipped:</p>
                                    <ul class="list-disc ml-5 space-y-1">
                                        @foreach(session('errors') as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                {{ session('error') }}
                            </p>
                        </div>
                    @endif

                    <!-- Debug Info (remove in production) -->
                    @if(auth()->user()->school_id === null)
                        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-yellow-800 font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Warning: Your account is not assigned to a school!
                            </p>
                            <p class="text-yellow-700 text-sm mt-1">Please contact your administrator to assign your account to a school before uploading student whitelists.</p>
                        </div>
                    @endif

                    <div class="bg-white rounded-lg shadow-sm p-8">
                        <!-- Instructions -->
                        <div class="mb-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h3 class="font-semibold text-blue-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000-2A4 4 0 000 5v10a4 4 0 004 4h12a4 4 0 004-4V5a4 4 0 00-4-4 1 1 0 000 2 2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5z" clip-rule="evenodd"></path>
                                </svg>
                                File Format Requirements:
                            </h3>
                            <ul class="text-blue-800 text-sm space-y-1 ml-4">
                                <li><strong>Required columns:</strong> LRN, Name, Section</li>
                                <li><strong>Optional columns:</strong> Grade Level, Strand</li>
                                <li><strong>LRN format:</strong> Must be exactly 12 digits</li>
                                <li><strong>File types:</strong> .csv, .xlsx, .xls (Max 5MB)</li>
                                <li><strong>First row:</strong> Should contain column headers</li>
                            </ul>
                        </div>

                        <!-- Template Download -->
                        <div class="mb-8">
                            <p class="text-gray-700 font-medium mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Download template file:
                            </p>
                            <a href="{{ route('teacher.whitelist.downloadTemplate') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Download Template (Excel)
                            </a>
                        </div>

                        <!-- Upload Form -->
                        <form action="{{ route('teacher.whitelist.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-6">
                                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Select File</label>
                                <input type="file" name="file" id="file" accept=".csv,.xlsx,.xls" 
                                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('file') border-red-500 @enderror">
                                @error('file')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex gap-2">
                                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                                    Upload & Import
                                </button>
                                <a href="{{ route('teacher.whitelist.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-medium">
                                    Cancel
                                </a>
                            </div>
                        </form>

                        <!-- Example Table -->
                        <div class="mt-12">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                                </svg>
                                Example CSV format:
                            </h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm border border-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left border-r border-gray-200">LRN</th>
                                            <th class="px-4 py-2 text-left border-r border-gray-200">Name</th>
                                            <th class="px-4 py-2 text-left border-r border-gray-200">Section</th>
                                            <th class="px-4 py-2 text-left border-r border-gray-200">Grade Level</th>
                                            <th class="px-4 py-2 text-left">Strand</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-gray-200">
                                            <td class="px-4 py-2 border-r border-gray-200">123456789012</td>
                                            <td class="px-4 py-2 border-r border-gray-200">John Doe</td>
                                            <td class="px-4 py-2 border-r border-gray-200">11-A</td>
                                            <td class="px-4 py-2 border-r border-gray-200">Grade 11</td>
                                            <td class="px-4 py-2">STEM</td>
                                        </tr>
                                        <tr class="border-b border-gray-200">
                                            <td class="px-4 py-2 border-r border-gray-200">123456789013</td>
                                            <td class="px-4 py-2 border-r border-gray-200">Jane Smith</td>
                                            <td class="px-4 py-2 border-r border-gray-200">12-B</td>
                                            <td class="px-4 py-2 border-r border-gray-200">Grade 12</td>
                                            <td class="px-4 py-2">ABM</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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
</x-app-layout>
