<x-app-layout>
    <div class="flex min-h-screen pt-16">
        <!-- Vertical Navbar (same as your other admin pages) -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh; scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">            <div class="pt-16">
                <div class="p-6">
                    <!-- Logo and Title -->
                    <div class="text-center mb-8">
                        <div class="mb-4">
                            <svg class="w-12 h-12 text-white mx-auto" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                        </div>
                        <h2 class="text-white text-lg font-bold">ADMIN PANEL</h2>
                    </div>

                    <!-- Navigation Links -->
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('dashboard') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.teachers.create') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                </svg>
                                Teacher Register
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.teachers.index') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Teacher Account
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.students.index') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Student Account
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.research.pending') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                Pending Approvals
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.tags.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M7.75 2.75a.75.75 0 00-1.5 0v14.5a.75.75 0 001.5 0V2.75zM13 17.25a.75.75 0 01-.75-.75v-14.5a.75.75 0 011.5 0v14.5a.75.75 0 01-1.5 0z"></path>
                                    <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.5.75a.75.75 0 00-1.5 0v6.5a.75.75 0 001.5 0v-6.5zm2-1a.75.75 0 00-1.5 0v8.5a.75.75 0 001.5 0v-8.5zm3-1a.75.75 0 00-1.5 0v10.5a.75.75 0 001.5 0V3.75zm3 1a.75.75 0 00-1.5 0v8.5a.75.75 0 001.5 0v-8.5z" clip-rule="evenodd"></path>
                                </svg>
                                Tag Management
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.research.browse') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="#ffffff" viewBox="0 0 2050 2050" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M830.4,1228.3q4.1,41.1,9.6,80.9c12.2,86.2,29.5,163.3,51.5,229.3,10.3,30.6,21.4,58.4,33.2,82.6a610.2,610.2,0,0,0,200.6,0c11.8-24.2,22.9-52,33.2-82.6,22-66,39.3-143.1,51.5-229.3q5.6-39.7,9.6-80.9Z"></path>
                                    <path d="M1226.2,911.7H823.8c-2,37.2-2.9,75-2.9,113.3s.9,76.1,2.9,113.3h402.4c2-37.2,2.9-75,2.9-113.3S1228.2,948.9,1226.2,911.7Z"></path>
                                    <path d="M1243.9,483c31.9,95.9,54.5,212.1,66.1,338.7h284.3c-3.8-10.8-7.9-21.4-12.4-32a606.3,606.3,0,0,0-321.6-321.6c-8.3-3.5-16.7-6.8-25.1-9.9C1238.1,466.2,1241,474.5,1243.9,483Z"></path>
                                    <path d="M1319.1,1025q0,57.4-2.7,113.3h302.4a610.8,610.8,0,0,0,0-226.6H1316.4Q1319.1,967.5,1319.1,1025Z"></path>
                                    <path d="M730.9,1025q0-57.4,2.7-113.3H431.2a610.8,610.8,0,0,0,0,226.6H733.6Q730.9,1082.5,730.9,1025Z"></path>
                                    <path d="M806.1,1567c-31.9-95.9-54.5-212.1-66.1-338.7H455.7c3.8,10.8,7.9,21.4,12.4,32a606.3,606.3,0,0,0,321.6,321.6c8.3,3.5,16.7,6.8,25.1,9.9C811.9,1583.8,809,1575.5,806.1,1567Z"></path>
                                    <path d="M1310,1228.3c-11.6,126.6-34.2,242.8-66.1,338.7-2.9,8.5-5.8,16.8-8.7,24.8,8.4-3.1,16.8-6.4,25.1-9.9a606.3,606.3,0,0,0,321.6-321.6c4.5-10.6,8.6-21.2,12.4-32Z"></path>
                                    <path d="M1219.6,821.7q-4-41.1-9.6-80.9c-12.2-86.2-29.5-163.3-51.5-229.3-10.3-30.6-21.4-58.4-33.2-82.6a610.2,610.2,0,0,0-200.6,0c-11.8,24.2-22.9,52-33.2,82.6-22,66-39.3,143.1-51.5,229.3q-5.6,39.8-9.6,80.9Z"></path>
                                    <path d="M740,821.7c11.6-126.6,34.2-242.8,66.1-338.7,2.9-8.5,5.8-16.8,8.7-24.8-8.4,3.1-16.8,6.4-25.1,9.9A606.3,606.3,0,0,0,468.1,789.7c-4.5,10.6-8.6,21.2-12.4,32Z"></path>
                                  </svg>
                                Browse
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Button -->

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Page Header - RESPONSIVE -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-4 sm:py-6 px-3 sm:px-6 lg:px-8">
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                        Deactivated Teacher Accounts
                    </h1>
                    <p class="text-gray-600 mt-1 text-sm sm:text-base">
                        View and restore previously deactivated teacher accounts.
                    </p>
                </div>
            </div>

            <!-- Content -->
            <div class="py-4 sm:py-8">
                <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Search Section - RESPONSIVE -->
                    <div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm mb-6">
                        <form method="GET" action="{{ route('admin.teachers.trashed') }}" class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                            <div class="flex-1">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                    class="w-full border border-gray-300 rounded-md shadow-sm px-3 sm:px-4 py-2 text-sm" 
                                    placeholder="Search deactivated teachers...">
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 w-full sm:w-auto">
                                <button type="submit" class="bg-blue-500 text-white px-3 sm:px-4 py-2 rounded hover:bg-blue-600 text-sm sm:text-base w-full sm:w-auto">
                                    Search
                                </button>
                                <a href="{{ route('admin.teachers.trashed') }}" class="bg-gray-500 text-white px-3 sm:px-4 py-2 rounded hover:bg-gray-600 text-sm sm:text-base w-full sm:w-auto text-center">
                                    Clear
                                </a>
                                <a href="{{ route('admin.teachers.index') }}" class="bg-green-500 text-white px-3 sm:px-4 py-2 rounded hover:bg-green-600 text-sm sm:text-base w-full sm:w-auto text-center">
                                    Active Teachers
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Teachers Table -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                            <div class="flex justify-between items-center mb-4 sm:mb-6">
                                <h3 class="text-lg font-semibold">
                                    Deactivated Teachers ({{ $teachers->total() }} total)
                                </h3>
                            </div>

                            @if($teachers->count() > 0)
                                <div class="overflow-x-auto">
                                    <div class="inline-block min-w-full align-middle">
                                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                                            <table class="min-w-full divide-y divide-gray-300">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900 sm:px-6">Teacher Information</th>
                                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900 sm:px-6 hidden sm:table-cell">School</th>
                                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900 sm:px-6 hidden md:table-cell">Deactivated On</th>
                                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900 sm:px-6">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200 bg-white">
                                                    @foreach($teachers as $teacher)
                                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 sm:px-6">
                                                                <div class="flex items-center">
                                                                    <div class="flex-shrink-0 h-8 w-8 bg-red-100 rounded-full flex items-center justify-center">
                                                                        <svg class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="ml-3">
                                                                        <div class="font-medium text-gray-900 truncate max-w-[120px] sm:max-w-none">{{ $teacher->name }}</div>
                                                                        <div class="text-gray-500 text-xs truncate max-w-[120px] sm:max-w-none">{{ $teacher->email }}</div>
                                                                        <!-- MOBILE-ONLY extra info -->
                                                                        <div class="sm:hidden mt-1 text-xs text-gray-600">
                                                                            <div>School: {{ $teacher->school->name ?? 'No School' }}</div>
                                                                            <div>Deactivated: {{ $teacher->deleted_at->format('M j, Y') }}</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 hidden sm:table-cell sm:px-6">
                                                                <div class="text-gray-900">{{ $teacher->school->name ?? 'No School' }}</div>
                                                                <div class="text-gray-500 text-xs">Assigned School</div>
                                                            </td>
                                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 hidden md:table-cell sm:px-6">
                                                                <div>{{ $teacher->deleted_at->format('M j, Y') }}</div>
                                                                <div class="text-xs text-gray-400">{{ $teacher->deleted_at->format('g:i A') }}</div>
                                                            </td>
                                                            <td class="whitespace-nowrap px-3 py-4 text-sm font-medium sm:px-6">
                                                                <form action="{{ route('admin.teachers.restore', $teacher->id) }}" method="POST" class="inline w-full sm:w-auto">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            onclick="return confirm('Restore {{ $teacher->name }}? They will be able to login again.')"
                                                                            class="w-full bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200 flex items-center justify-center text-xs sm:text-sm">
                                                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                        Restore
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                @if($teachers->hasPages())
                                    <div class="mt-4 sm:mt-6">
                                        {{ $teachers->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No deactivated teachers</h3>
                                    <p class="mt-1 text-sm text-gray-500">All teacher accounts are currently active.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu scripts (same as your other pages) -->
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        
        // Prevent body scroll when sidebar is open on mobile
        if (!sidebar.classList.contains('-translate-x-full')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    });

        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.getElementById('sidebar-overlay');
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>