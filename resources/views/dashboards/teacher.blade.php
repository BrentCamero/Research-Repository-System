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
                        <h2 class="text-white text-lg font-bold">RESEARCH REPOSITORY</h2>
                        <p class="text-green-50 text-sm mt-1">{{ Auth::user()->school->name ?? 'School' }}</p>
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
                            <a href="{{ route('teacher.whitelist.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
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
            <!-- Page Header inside main content -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-2xl font-bold text-gray-900">
                        Teacher Dashboard
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Welcome back, {{ Auth::user()->name }}! Manage your school's research repository.
                    </p>
                    <p class="text-blue-600 font-medium mt-1">
                        {{ Auth::user()->school->name ?? 'School Not Assigned' }}
                    </p>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @php
                        // Get all data for the dashboard
                        $researchStatus = [
                            'approved' => App\Models\ResearchPaper::whereHas('user', function($q) {
                                $q->where('school_id', Auth::user()->school_id);
                            })->where('status', 'approved')->count(),
                            'pending' => App\Models\ResearchPaper::whereHas('user', function($q) {
                                $q->where('school_id', Auth::user()->school_id);
                            })->where('status', 'pending')->count(),
                            'rejected' => App\Models\ResearchPaper::whereHas('user', function($q) {
                                $q->where('school_id', Auth::user()->school_id);
                            })->where('status', 'rejected')->count(),
                        ];

                        // Get proposal research pending approvals
                        $proposalPending = App\Models\ResearchPaper::whereHas('user', function($q) {
                            $q->where('school_id', Auth::user()->school_id);
                        })->where('proposal_status', 'pending_proposal')->count();

                        // Get full research pending approvals (pending_final)
                        $fullResearchPending = App\Models\ResearchPaper::whereHas('user', function($q) {
                            $q->where('school_id', Auth::user()->school_id);
                        })->where('proposal_status', 'pending_final')->count();

                        // Get strand distribution for students in the school
                        $strandDistribution = App\Models\User::where('school_id', Auth::user()->school_id)
                            ->where('role', 'student')
                            ->whereNull('deleted_at')
                            ->where('registration_status', '!=', 'rejected')
                            ->with('strand')
                            ->get()
                            ->groupBy(function($user) {
                                return $user->strand->name ?? 'Unassigned';
                            })
                            ->map(function($group) {
                                return $group->count();
                            })
                            ->toArray();
                    @endphp

                    <!-- Statistics Charts Section -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">Analytics</h2>
                            <button id="toggleChartsBtn" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 text-sm font-medium">
                                Hide Charts
                            </button>
                        </div>
                        <div id="chartsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Research Status Distribution Chart -->
                            <div class="bg-white p-4 rounded-lg shadow-sm border">
                                <h3 class="text-base font-semibold mb-3 text-gray-900">Research Status</h3>
                                <div class="relative">
                                    <canvas id="researchStatusChart" width="150" height="150"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-gray-700">
                                                {{ array_sum($researchStatus) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Total</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 space-y-1">
                                    @foreach($researchStatus as $status => $count)
                                    <div class="flex justify-between items-center text-xs">
                                        <div class="flex items-center">
                                            <span class="inline-block w-2 h-2 rounded-full mr-2 
                                                @if($status === 'approved') bg-green-500
                                                @elseif($status === 'pending') bg-yellow-500
                                                @else bg-red-500 @endif"></span>
                                            <span class="capitalize">{{ $status }}</span>
                                        </div>
                                        <span class="font-semibold text-xs">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Strand Distribution Chart -->
                            <div class="bg-white p-4 rounded-lg shadow-sm border">
                                <h3 class="text-base font-semibold mb-3 text-gray-900">Student Strands</h3>
                                <div class="relative">
                                    <canvas id="strandDistributionChart" width="150" height="150"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-gray-700">
                                                {{ array_sum($strandDistribution) }}
                                            </div>
                                            <div class="text-xs text-gray-500">Students</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 space-y-1">
                                    @php
                                        $strandColors = ['bg-teal-500', 'bg-cyan-500', 'bg-blue-500', 'bg-indigo-500', 'bg-purple-500', 'bg-pink-500'];
                                    @endphp
                                    @foreach($strandDistribution as $strand => $count)
                                    <div class="flex justify-between items-center text-xs">
                                        <div class="flex items-center">
                                            <span class="inline-block w-2 h-2 rounded-full mr-2 {{ $strandColors[$loop->index % 6] }}"></span>
                                            <span class="truncate text-xs" title="{{ $strand }}">{{ $strand }}</span>
                                        </div>
                                        <span class="font-semibold text-xs">{{ $count }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Action Cards -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h2>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Proposal Research Pending Card -->
                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-amber-500">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <p class="text-gray-600 text-sm font-medium">Proposal Research</p>
                                        <div class="text-3xl font-bold text-amber-600 mt-2">{{ $proposalPending }}</div>
                                    </div>
                                    <div class="bg-amber-200 p-3 rounded-lg">
                                        <svg class="w-6 h-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-xs mb-4">Proposals awaiting review</p>
                                <a href="{{ route('teacher.research.index') }}" 
                                   class="inline-flex items-center gap-2 bg-amber-500 text-white px-3 py-2 rounded-lg hover:bg-amber-600 transition-colors duration-200 font-medium text-sm">
                                    Review
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Full Research Pending Card -->
                            <div class="bg-gradient-to-br from-orange-50 to-orange-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-500">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <p class="text-gray-600 text-sm font-medium">Full Research</p>
                                        <div class="text-3xl font-bold text-orange-600 mt-2">{{ $fullResearchPending }}</div>
                                    </div>
                                    <div class="bg-orange-200 p-3 rounded-lg">
                                        <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-xs mb-4">Research awaiting review</p>
                                <a href="{{ route('teacher.research.index') }}" 
                                   class="inline-flex items-center gap-2 bg-orange-500 text-white px-3 py-2 rounded-lg hover:bg-orange-600 transition-colors duration-200 font-medium text-sm">
                                    Review
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Student Management Card -->
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <p class="text-gray-600 text-sm font-medium">Student Accounts</p>
                                        <div class="text-3xl font-bold text-blue-600 mt-2">
                                            @php
                                                $totalStudents = App\Models\User::where('school_id', Auth::user()->school_id)
                                                    ->where('role', 'student')
                                                    ->where('registration_status', '!=', 'rejected')
                                                    ->whereNull('deleted_at')
                                                    ->count();
                                            @endphp
                                            {{ $totalStudents }}
                                        </div>
                                    </div>
                                    <div class="bg-blue-200 p-3 rounded-lg">
                                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-xs mb-4">Total registered students</p>
                                <a href="{{ route('teacher.students.index') }}" 
                                   class="inline-flex items-center gap-2 bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 font-medium text-sm">
                                    Manage
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Whitelist Management Card -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <p class="text-gray-600 text-sm font-medium">Whitelist</p>
                                        <div class="text-3xl font-bold text-purple-600 mt-2">
                                            @php
                                                $whitelistCount = App\Models\StudentWhitelist::where('school_id', Auth::user()->school_id)
                                                    ->where('is_active', true)
                                                    ->count();
                                            @endphp
                                            {{ $whitelistCount }}
                                        </div>
                                    </div>
                                    <div class="bg-purple-200 p-3 rounded-lg">
                                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-xs mb-4">Active in whitelist</p>
                                <a href="{{ route('teacher.whitelist.index') }}" 
                                   class="inline-flex items-center gap-2 bg-purple-500 text-white px-3 py-2 rounded-lg hover:bg-purple-600 transition-colors duration-200 font-medium text-sm">
                                    Update
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @php
                                $recentResearch = App\Models\ResearchPaper::whereHas('user', function($q) {
                                    $q->where('school_id', Auth::user()->school_id);
                                })->latest()->take(5)->get();
                            @endphp
                            
                            @if($recentResearch->isEmpty())
                                <div class="p-8 text-center">
                                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 font-medium">No research activity yet</p>
                                    <p class="text-gray-400 text-sm mt-2">Research submissions will appear here</p>
                                </div>
                            @else
                                @foreach($recentResearch as $research)
                                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-base font-semibold text-gray-900">{{ $research->title }}</h4>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    By: {{ $research->user->name }}
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    Submitted: {{ $research->created_at->format('M d, Y') }}
                                                </p>
                                            </div>
                                            <div class="ml-4">
                                                @if($research->status === 'approved')
                                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Approved
                                                    </span>
                                                @elseif($research->status === 'rejected')
                                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Rejected
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v3.5a1 1 0 102 0V6zm0 7a1 1 0 10-2 0v1a1 1 0 102 0v-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Pending
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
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
                strandDistribution: ['#14B8A6', '#06B6D4', '#3B82F6', '#6366F1', '#8B5CF6', '#EC4899']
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

            // Strand Distribution Chart
            const strandDistributionCtx = document.getElementById('strandDistributionChart').getContext('2d');
            new Chart(strandDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($strandDistribution)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($strandDistribution)) !!},
                        backgroundColor: colors.strandDistribution,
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
                                    return `${label}: ${value} students (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        });

        // Toggle Charts Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleChartsBtn');
            const chartsContainer = document.getElementById('chartsContainer');
            let chartsVisible = true;

            toggleBtn.addEventListener('click', function() {
                chartsVisible = !chartsVisible;
                
                if (chartsVisible) {
                    chartsContainer.style.display = 'grid';
                    toggleBtn.textContent = 'Hide Charts';
                    toggleBtn.classList.remove('bg-gray-500', 'hover:bg-gray-600');
                    toggleBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                } else {
                    chartsContainer.style.display = 'none';
                    toggleBtn.textContent = 'Show Charts';
                    toggleBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                    toggleBtn.classList.add('bg-gray-500', 'hover:bg-gray-600');
                }
            });
        });
    </script>
</x-app-layout>