<x-app-layout>
    <!-- Remove the header slot since we're adding our own header -->
    
    <div class="flex min-h-screen pt-16">
        <!-- Vertical Navbar -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh; scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">            <div class="pt-16">
                <div class="p-6">
                    <!-- Logo and Title -->
                    <div class="text-center mb-8">
                        <!-- Book Logo -->
                        <div class="mb-4">
                            <svg class="w-12 h-12 text-white mx-auto" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                        </div>
                        <!-- Title -->
                        <h2 class="text-white text-lg font-bold">ADMIN PANEL</h2>
                    </div>

                    <!-- Navigation Links -->
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.teachers.create') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                </svg>
                                Teacher Register
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.teachers.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Teacher Account
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.students.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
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
                            <a href="{{ route('admin.research.browse') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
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
                        
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Button -->

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Page Header inside main content -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-2xl font-bold text-gray-900">
                        Admin Dashboard - Division Office
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Welcome back, {{ Auth::user()->name }}! Manage the entire research repository system.
                    </p>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Statistics Circle Graphs Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">System Overview</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Research Status Distribution -->
                            <div class="bg-white p-6 rounded-lg shadow-sm border">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Research Status</h3>
                                <div class="relative">
                                    <canvas id="researchStatusChart" width="200" height="200"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-700">
                                                {{ array_sum($researchStatus) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Total</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2">
                                    @foreach($researchStatus as $status => $count)
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center">
                                            <span class="inline-block w-3 h-3 rounded-full mr-2 
                                                @if($status === 'approved') bg-green-500
                                                @elseif($status === 'pending') bg-yellow-500
                                                @else bg-red-500 @endif"></span>
                                            <span class="capitalize">{{ $status }}</span>
                                        </div>
                                        <span class="font-semibold">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- User Role Distribution -->
                            <div class="bg-white p-6 rounded-lg shadow-sm border">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">User Distribution</h3>
                                <div class="relative">
                                    <canvas id="userRoleChart" width="200" height="200"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-700">
                                                {{ array_sum($userRoles) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Total</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2">
                                    @foreach($userRoles as $role => $count)
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center">
                                            <span class="inline-block w-3 h-3 rounded-full mr-2 
                                                @if($role === 'students') bg-purple-500
                                                @elseif($role === 'teachers') bg-green-500
                                                @elseif($role === 'superadmins') bg-blue-500
                                                @else bg-yellow-500 @endif"></span>
                                            <span class="capitalize">{{ str_replace('_', ' ', $role) }}</span>
                                        </div>
                                        <span class="font-semibold">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- School Research Distribution -->
                            <div class="bg-white p-6 rounded-lg shadow-sm border">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">School Distribution</h3>
                                <div class="relative">
                                    <canvas id="schoolChart" width="200" height="200"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-700">
                                                {{ array_sum($topSchools) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Research</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2 max-h-32 overflow-y-auto custom-scrollbar">
                                    @php
                                        $schoolColors = ['bg-indigo-500', 'bg-purple-500', 'bg-pink-500', 'bg-red-500', 'bg-orange-500', 'bg-gray-500'];
                                    @endphp
                                    @foreach($topSchools as $school => $count)
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center truncate">
                                            <span class="inline-block w-3 h-3 rounded-full mr-2 {{ $schoolColors[$loop->index % 6] }}"></span>
                                            <span class="truncate" title="{{ $school }}">{{ $school }}</span>
                                        </div>
                                        <span class="font-semibold flex-shrink-0 ml-2">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Strand Research Distribution -->
                            <div class="bg-white p-6 rounded-lg shadow-sm border">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Strand Distribution</h3>
                                <div class="relative">
                                    <canvas id="strandChart" width="200" height="200"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-700">
                                                {{ array_sum($topStrands) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Research</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2 max-h-32 overflow-y-auto custom-scrollbar">
                                    @php
                                        $strandColors = ['bg-teal-500', 'bg-cyan-500', 'bg-blue-500', 'bg-indigo-500', 'bg-purple-500', 'bg-gray-500'];
                                    @endphp
                                    @foreach($topStrands as $strand => $count)
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center truncate">
                                            <span class="inline-block w-3 h-3 rounded-full mr-2 {{ $strandColors[$loop->index % 6] }}"></span>
                                            <span class="truncate" title="{{ $strand }}">{{ $strand }}</span>
                                        </div>
                                        <span class="font-semibold flex-shrink-0 ml-2">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Cards Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Quick Statistics</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Students Overview -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Students</h3>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-purple-600">
                                        {{ $summaryStats['students'] }}
                                    </div>
                                    <p class="text-gray-600">Registered students</p>
                                    <a href="{{ route('admin.students.index') }}" 
                                       class="inline-block mt-3 bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 transition-colors duration-200">
                                        Manage Students
                                    </a>
                                </div>
                            </div>
                        
                            <!-- Teachers Overview -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Teachers</h3>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-green-600">{{ $summaryStats['teachers'] }}</div>
                                    <p class="text-gray-600">Active teachers</p>
                                    <a href="{{ route('admin.teachers.index') }}" 
                                       class="inline-block mt-3 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors duration-200">
                                        Manage Teachers
                                    </a>
                                </div>
                            </div>
                        
                            <!-- Research Overview -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Research Papers</h3>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">{{ $summaryStats['research_papers'] }}</div>
                                    <p class="text-gray-600">Total submissions</p>
                                    <a href="{{ route('admin.research.browse') }}" 
                                       class="inline-block mt-3 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors duration-200">
                                        Browse Research
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Stats Row -->
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Pending Approvals -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Pending Approvals</h3>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-yellow-600">
                                        {{ $summaryStats['pending_approvals'] }}
                                    </div>
                                    <p class="text-gray-600">Research papers awaiting review</p>
                                    <a href="{{ route('admin.research.pending') }}" 
                                    class="inline-block mt-3 bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition-colors duration-200">
                                        Review Approvals
                                    </a>
                                </div>
                            </div>
                        
                            <!-- Schools Overview -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">Schools</h3>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-indigo-600">
                                        {{ $summaryStats['schools'] }}
                                    </div>
                                    <p class="text-gray-600">Participating schools</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Custom scrollbar for the lists */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 2px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    <script>
        // Mobile menu toggle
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

        // Close sidebar when clicking overlay
        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Close sidebar when clicking on a link (mobile)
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

        // Chart.js initialization
        document.addEventListener('DOMContentLoaded', function() {
            // Colors for charts
            const colors = {
                researchStatus: ['#10B981', '#F59E0B', '#EF4444'],
                userRoles: ['#8B5CF6', '#10B981', '#3B82F6', '#F59E0B'],
                schools: ['#6366F1', '#8B5CF6', '#EC4899', '#EF4444', '#F59E0B', '#6B7280'],
                strands: ['#14B8A6', '#06B6D4', '#3B82F6', '#6366F1', '#8B5CF6', '#6B7280']
            };

            // Research Status Chart
            const researchStatusCtx = document.getElementById('researchStatusChart').getContext('2d');
            new Chart(researchStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Pending', 'Rejected'],
                    datasets: [{
                        data: [
                            {{ $researchStatus['approved'] }},
                            {{ $researchStatus['pending'] }},
                            {{ $researchStatus['rejected'] }}
                        ],
                        backgroundColor: colors.researchStatus,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    cutout: '70%',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // User Role Distribution Chart
            const userRoleCtx = document.getElementById('userRoleChart').getContext('2d');
            new Chart(userRoleCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Students', 'Teachers', 'Superadmins', 'Pending Approval'],
                    datasets: [{
                        data: [
                            {{ $userRoles['students'] }},
                            {{ $userRoles['teachers'] }},
                            {{ $userRoles['superadmins'] }},
                            {{ $userRoles['pending_approval'] }}
                        ],
                        backgroundColor: colors.userRoles,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    cutout: '70%',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // School Research Distribution Chart
            const schoolCtx = document.getElementById('schoolChart').getContext('2d');
            new Chart(schoolCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($topSchools)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($topSchools)) !!},
                        backgroundColor: colors.schools,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    cutout: '70%',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} research papers (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Strand Research Distribution Chart
            const strandCtx = document.getElementById('strandChart').getContext('2d');
            new Chart(strandCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($topStrands)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($topStrands)) !!},
                        backgroundColor: colors.strands,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    cutout: '70%',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} research papers (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>