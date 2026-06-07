<x-app-layout>
    <div class="flex min-h-screen pt-16">
        <!-- Vertical Navbar -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh; scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">
            <div class="pt-16">
                <div class="p-6">
                    <div class="text-center mb-8">
                        <div class="mb-4">
                            <svg class="w-12 h-12 text-white mx-auto" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                        </div>
                        <h2 class="text-white text-lg font-bold">RESEARCH REPOSITORY</h2>
                    </div>

                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.whitelist.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" clip-rule="evenodd"></path>
                                    <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"></path>
                                </svg>
                                Manage Whitelist
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.research.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                               <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                              </svg>
                                Review Research
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.students.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Student Account
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.research.browse') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                               <svg class="w-5 h-5 mr-3" fill="#ffffff" viewBox="0 0 2050 2050" xmlns="http://www.w3.org/2000/svg">
                                <path d="M830.4,1228.3q4.1,41.1,9.6,80.9c12.2,86.2,29.5,163.3,51.5,229.3,10.3,30.6,21.4,58.4,33.2,82.6a610.2,610.2,0,0,0,200.6,0c11.8-24.2,22.9-52,33.2-82.6,22-66,39.3-143.1,51.5-229.3q5.6-39.7,9.6-80.9Z"></path>
                                <path d="M1226.2,911.7H823.8c-2,37.2-2.9,75-2.9,113.3s.9,76.1,2.9,113.3h402.4c2-37.2,2.9-75,2.9-113.3S1228.2,948.9,1226.2,911.7Z"></path>
                                <path d="M1243.9,483c31.9,95.9,54.5,212.1,66.1,338.7h284.3c-3.8-10.8-7.9-21.4-12.4-32a606.3,606.3,0,0,0-321.6-321.6c-8.3-3.5-16.7-6.8-25.1-9.9C1238.1,466.2,1241,474.5,1243.9,483Z"></path>
                                <path d="M1319.1,1025q0,57.4-2.7,113.3h302.4a610.8,610.8,0,0,0,0-226.6H1316.4Q1319.1,967.5,1319.1,1025Z"></path>
                                <path d="M730.9,1025q0-57.4,2.7-113.3H431.2a610.8,610.8,0,0,0,0,226.6H733.6Q730.9,1082.5,730.9,1025Z"></path>
                                <path d="M806.1,1567c-31.9-95.9-54.5-212.1-66.1-338.7H455.7c3.8,10.8,7.9,21.4,12.4,32a606.3,606.3,0,0,0,321.6,321.6c8.3,3.5,16.7,6.8,25.1,9.9C811.9,1583.8,809,1575.5,806.1,1567Z"></path>
                                <path d="M1310,1228.3c-11.6,126.6-34.2,242.8-66.1,338.7-2.9,8.5-5.8,16.8-8.7,24.8,8.4-3.1,16.8-6.4,25.1-9.9a606.3,606.3,0,0,0,321.6-321.6c4.5-10.6,8.6-21.2,12.4-32Z"></path>
                                <path d="M1219.6,821.7q-4-41.1-9.6-80.9c-12.2-86.2-29.5-163.3-51.5-229.3-10.3-30.6-21.4-58.4-33.2-82.6a610.2,610.2,0,0,0-200.6,0c-11.8,24.2-22.9-52-33.2-82.6-22,66-39.3,143.1-51.5,229.3q-5.6,39.8-9.6,80.9Z"></path>
                                <path d="M740,821.7c11.6-126.6,34.2-242.8,66.1-338.7,2.9-8.5,5.8-16.8,8.7-24.8-8.4,3.1-16.8,6.4-25.1,9.9A606.3,606.3,0,0,0,468.1,789.7c-4.5,10.6-8.6,21.2-12.4,32Z"></path>
                              </svg>
                                Browse Research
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
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Manage Whitelist</h1>
                            <p class="text-gray-600 mt-1">Control which students can register for accounts</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('teacher.whitelist.uploadForm') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Upload CSV/Excel
                            </a>
                            <a href="{{ route('teacher.whitelist.createForm') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add Student
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-600">
                            <p class="text-gray-600 text-sm font-medium">Total Students</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] }}</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-600">
                            <p class="text-gray-600 text-sm font-medium">Active</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['active'] }}</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-red-600">
                            <p class="text-gray-600 text-sm font-medium">Inactive</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['inactive'] }}</p>
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    @if ($message = Session::get('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-green-800">✓ {{ $message }}</p>
                        </div>
                    @endif

                    @if ($message = Session::get('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800">✗ {{ $message }}</p>
                        </div>
                    @endif

                    @if ($errors = Session::get('errors'))
                        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-yellow-800 font-medium mb-2">Import Warnings:</p>
                            <ul class="text-yellow-700 text-sm space-y-1">
                                @foreach($errors as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- No School Assignment Warning -->
                    @if(isset($no_school) && $no_school)
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 font-medium">🚫 Account Not Setup</p>
                            <p class="text-red-700 text-sm mt-1">Your teacher account is not assigned to a school. Please contact your administrator to complete your account setup before managing student whitelists.</p>
                        </div>
                    @endif

                    <!-- Search and Filter -->
                    <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
                        <form method="GET" action="{{ route('teacher.whitelist.index') }}" class="flex gap-4">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by LRN, name, or section..." 
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">

                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Search
                            </button>
                            <a href="{{ route('teacher.whitelist.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">
                                Clear
                            </a>
                        </form>
                    </div>

                    <!-- Whitelist Table -->
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        @if($whitelist->count() > 0)
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">LRN</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Full Name</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Section</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Grade / Strand</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Whitelist Status</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Registration Status</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Added By</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($whitelist as $entry)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $entry->lrn }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $entry->full_name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $entry->section }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $entry->grade_level ?? '—' }} / {{ $entry->strand ?? '—' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                @if($entry->is_active)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                @php
                                                    $student = \App\Models\User::find($entry->student_id);
                                                @endphp
                                                @if($student)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Registered
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Not Registered
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $entry->addedBy->name ?? 'Unknown' }}</td>
                                            <td class="px-6 py-4 text-sm">
                                                @php
                                                    $student = \App\Models\User::find($entry->student_id);
                                                @endphp
                                                @if($student)
                                                    <!-- Student user exists: Show View button (they've registered) -->
                                                    <a href="{{ route('teacher.students.show', $student->id) }}" class="text-indigo-600 hover:text-indigo-900 text-xs font-medium">View</a>
                                                @else
                                                    <!-- No student user: Show Delete button (not registered yet) -->
                                                    <form action="{{ route('teacher.whitelist.destroy', $entry) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium"
                                                                onclick="return confirm('Delete this entry? This action cannot be undone.')">Delete</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            @if($whitelist->hasPages())
                                <div class="px-6 py-4 border-t border-gray-200">
                                    {{ $whitelist->links() }}
                                </div>
                            @endif
                        @else
                            <div class="p-8 text-center">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-500 text-lg">No students in whitelist yet</p>
                                <p class="text-gray-400 mt-2">Upload a CSV file or add students manually to get started</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>

    <script>
        // Mobile menu toggle
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });
    </script>
</x-app-layout>
