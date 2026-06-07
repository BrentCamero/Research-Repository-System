<x-app-layout>
    <div class="flex min-h-screen pt-16 bg-gray-50">
        <!-- Your existing navbar code here -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh; scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">            
        <div class="pt-16">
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
                        <p class="text-blue-50 text-sm mt-1">{{ Auth::user()->school->name ?? 'School' }}</p>
                    </div>

                    <!-- Navigation Links -->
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
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 {{ request()->routeIs('teacher.research.index') ? 'bg-blue-800' : '' }}">
                               <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                              </svg>
                                Review Research
                            </a>
                            <!-- Dropdown submenu for pending items -->
                            <ul class="ml-8 mt-2 space-y-2">
                                <li>
                                    <a href="{{ route('teacher.research.proposals') }}" 
                                       class="flex items-center text-blue-100 hover:text-white hover:bg-blue-800 rounded-lg px-3 py-2 text-sm transition-colors duration-200 {{ request()->routeIs('teacher.research.proposals') ? 'bg-blue-800 text-white' : '' }}">
                                        Pending Proposals
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('teacher.research.full') }}" 
                                       class="flex items-center text-blue-100 hover:text-white hover:bg-blue-800 rounded-lg px-3 py-2 text-sm transition-colors duration-200 {{ request()->routeIs('teacher.research.full') ? 'bg-blue-800 text-white' : '' }}">
                                        Pending Full Research
                                    </a>
                                </li>
                            </ul>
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
            <!-- Page Header -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-2xl font-bold text-gray-900">Research Paper Approvals</h1>
                    <p class="text-gray-600 mt-1">
                        Review and approve student research submissions for {{ Auth::user()->school->name ?? 'your school' }}
                    </p>
                </div>
            </div>

            <!-- Page Content -->
            <div class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                    <!-- Enhanced Tag Conflict Alerts & Pending Submissions -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                Pending Submissions & Duplication Alerts
                            </h2>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">Review student research submissions with intelligent duplication detection and risk assessment</p>
                        
                        <!-- Status Filter Tabs (only on proposals page) -->
                        @if(request()->routeIs('teacher.research.proposals'))
                        <div class="flex gap-2 mb-6 border-b border-gray-200">
                            <a href="{{ route('teacher.research.proposals', array_merge(request()->except('proposal_status'), ['proposal_status' => 'pending'])) }}" 
                               class="px-4 py-3 font-medium text-sm border-b-2 transition-colors {{ !request('proposal_status') || request('proposal_status') === 'pending' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                Pending Review
                            </a>
                            <a href="{{ route('teacher.research.proposals', array_merge(request()->except('proposal_status'), ['proposal_status' => 'revision'])) }}"
                               class="px-4 py-3 font-medium text-sm border-b-2 transition-colors {{ request('proposal_status') === 'revision' ? 'border-yellow-600 text-yellow-600' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                Revision Requested
                            </a>
                        </div>
                        @endif
                        
                        <!-- Summary Cards -->
                        <div id="alertSummary" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <p class="text-sm text-gray-600">High Risk</p>
                                <p id="highRiskCount" class="text-3xl font-bold text-red-600">0</p>
                                <p class="text-xs text-gray-500 mt-1">Over-researched topics</p>
                            </div>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Moderate Risk</p>
                                <p id="moderateRiskCount" class="text-3xl font-bold text-yellow-600">0</p>
                                <p class="text-xs text-gray-500 mt-1">Common topics</p>
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Low Risk</p>
                                <p id="lowRiskCount" class="text-3xl font-bold text-green-600">0</p>
                                <p class="text-xs text-gray-500 mt-1">Unique topics</p>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Total Pending</p>
                                <p id="totalPendingAlerts" class="text-3xl font-bold text-blue-600">0</p>
                                <p class="text-xs text-gray-500 mt-1">Awaiting review</p>
                            </div>
                        </div>


                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Approved Card - Show on main and full pages -->
                        @if(request()->routeIs('teacher.research.index') || request()->routeIs('teacher.research.full'))
                            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500">
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-600">Approved</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $approvedResearch->total() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Search and Filter Form -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6 shadow-sm">
                        <form method="GET" action="{{ request()->routeIs('teacher.research.proposals') ? route('teacher.research.proposals') : (request()->routeIs('teacher.research.full') ? route('teacher.research.full') : route('teacher.research.index')) }}" class="space-y-4">
                            <!-- First Row: Search Input -->
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Research</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}"
                                    class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2"
                                    placeholder="Search by title, abstract, or student name">
                            </div>

                            <!-- Second Row: Filters -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <!-- Risk Level Filter - Disabled, calculated on-the-fly -->
                                <!-- <div>
                                    <label for="risk_level" class="block text-sm font-medium text-gray-700 mb-1">Filter by Risk Level</label>
                                    <select name="risk_level" id="risk_level" class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2" disabled>
                                        <option value="">All Risk Levels</option>
                                        <option value="low">Low Risk</option>
                                        <option value="moderate">Moderate Risk</option>
                                        <option value="high">High Risk</option>
                                    </select>
                                </div> -->

                                <!-- Strand Filter -->
                                <div>
                                    <label for="strand" class="block text-sm font-medium text-gray-700 mb-1">Filter by Strand</label>
                                    <select name="strand" id="strand" class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                        <option value="">All Strands</option>
                                        <option value="ABM" {{ request('strand') === 'ABM' ? 'selected' : '' }}>ABM</option>
                                        <option value="STEM" {{ request('strand') === 'STEM' ? 'selected' : '' }}>STEM</option>
                                        <option value="HUMSS" {{ request('strand') === 'HUMSS' ? 'selected' : '' }}>HUMSS</option>
                                        <option value="GAS" {{ request('strand') === 'GAS' ? 'selected' : '' }}>GAS</option>
                                        <option value="TVL" {{ request('strand') === 'TVL' ? 'selected' : '' }}>TVL</option>
                                    </select>
                                </div>

                                <!-- Tag Filter -->
                                <div>
                                    <label for="tag_id" class="block text-sm font-medium text-gray-700 mb-1">Filter by Tag</label>
                                    <select name="tag_id" id="tag_id" class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                        <option value="">All Tags</option>
                                        @if(isset($tags))
                                            @foreach($tags as $tag)
                                                <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                                                    {{ $tag->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <!-- Buttons Column -->
                                <div class="flex gap-2 items-end">
                                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200 font-medium">
                                        <svg class="w-4 h-4 mr-1 inline" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                        </svg>
                                        Search
                                    </button>
                                    <a href="{{ request()->routeIs('teacher.research.proposals') ? route('teacher.research.proposals') : (request()->routeIs('teacher.research.full') ? route('teacher.research.full') : route('teacher.research.index')) }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors duration-200 font-medium text-center">
                                        <svg class="w-4 h-4 mr-1 inline" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        Clear
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Active Filters Display -->
                    @if(request()->has('search') && !empty(request('search')) || request()->has('risk_level') && !empty(request('risk_level')) || request()->has('strand_id') && !empty(request('strand_id')) || request()->has('tag_id') && !empty(request('tag_id')))
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 flex items-center gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 5.707A1 1 0 013 5V3z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="flex flex-wrap gap-2 flex-1 items-center">
                                <span class="text-sm font-medium text-gray-700">Active Filters:</span>
                                
                                @if(request()->has('search') && !empty(request('search')))
                                    <a href="{{ request()->fullUrlWithQuery(array_merge(request()->query(), ['search' => null])) }}" 
                                       class="inline-flex items-center gap-1 bg-white border border-blue-300 text-blue-700 px-3 py-1 rounded-full text-sm hover:bg-blue-100 transition-colors">
                                        <span>Search: "{{ request('search') }}"</span>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </a>
                                @endif

                                @if(request()->has('strand_id') && !empty(request('strand_id')))
                                    @php
                                        $selectedStrand = isset($strands) ? $strands->firstWhere('id', request('strand_id')) : null;
                                    @endphp
                                    @if($selectedStrand)
                                        <a href="{{ request()->fullUrlWithQuery(array_merge(request()->query(), ['strand_id' => null])) }}" 
                                           class="inline-flex items-center gap-1 bg-white border border-blue-300 text-blue-700 px-3 py-1 rounded-full text-sm hover:bg-blue-100 transition-colors">
                                            <span>Strand: {{ $selectedStrand->name }}</span>
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </a>
                                    @endif
                                @endif

                                @if(request()->has('tag_id') && !empty(request('tag_id')))
                                    @php
                                        $selectedTag = isset($tags) ? $tags->firstWhere('id', request('tag_id')) : null;
                                    @endphp
                                    @if($selectedTag)
                                        <a href="{{ request()->fullUrlWithQuery(array_merge(request()->query(), ['tag_id' => null])) }}" 
                                           class="inline-flex items-center gap-1 bg-white border border-blue-300 text-blue-700 px-3 py-1 rounded-full text-sm hover:bg-blue-100 transition-colors">
                                            <span>Tag: #{{ $selectedTag->name }}</span>
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            @if(session('success'))
                                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(isset($showPaginated) && $showPaginated)
                                <!-- SINGLE PAGINATED LIST WHEN STATUS FILTER IS APPLIED -->
                                <div class="mb-8">
                                    <h3 class="text-lg font-semibold mb-4 {{ $currentStatus == 'pending' ? 'text-orange-600' : 'text-green-600' }} flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            @if($currentStatus == 'pending')
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            @else
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            @endif
                                        </svg>
                                        {{ ucfirst($currentStatus) }} Research ({{ $researchPapers->total() }})
                                    </h3>
                                    
                                    @if($researchPapers->isEmpty())
                                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-gray-500">No {{ $currentStatus }} research papers found.</p>
                                        </div>
                                    @else
                                        <div class="space-y-6">
                                            @foreach($researchPapers as $research)
                                                @if($currentStatus == 'pending')
                                                    <!-- PENDING RESEARCH CARD -->
                                                    <div class="border border-gray-200 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden">
                                                        <!-- Card Header -->
                                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                                                            <div class="flex justify-between items-start">
                                                                <div class="flex-1">
                                                                    <h4 class="font-bold text-xl text-gray-900 mb-2">{{ $research->title }}</h4>
                                                                    <div class="flex flex-wrap gap-3 text-sm">
                                                                        <span class="flex items-center text-gray-700">
                                                                            <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                                            </svg>
                                                                            {{ $research->user->name ?? 'Unknown User' }}
                                                                        </span>
                                                                        <span class="flex items-center text-gray-600">
                                                                            <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                                            </svg>
                                                                            {{ $research->created_at->format('M j, Y') }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                @php
                                                                    $statusConfig = [
                                                                        'pending_proposal' => ['label' => 'Proposal Review', 'color' => 'yellow'],
                                                                        'proposal_revision' => ['label' => 'Needs Revision', 'color' => 'orange'],
                                                                        'pending_final' => ['label' => 'Final Review', 'color' => 'blue'],
                                                                    ];
                                                                    $status = $statusConfig[$research->proposal_status] ?? ['label' => 'Pending', 'color' => 'gray'];
                                                                @endphp
                                                                <span class="bg-{{ $status['color'] }}-100 text-{{ $status['color'] }}-800 px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
                                                                    {{ $status['label'] }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Card Body -->
                                                        <div class="p-6">
                                                            <p class="text-gray-700 leading-relaxed mb-4">{{ Str::limit($research->abstract, 180) }}</p>

                                                            <!-- Tags -->
                                                            @if($research->tags && $research->tags->count() > 0)
                                                            <div class="flex flex-wrap gap-2 mb-4">
                                                                @foreach($research->tags->take(4) as $tag)
                                                                    <span class="inline-flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">
                                                                        #{{ $tag->name }}
                                                                    </span>
                                                                @endforeach
                                                                @if($research->tags->count() > 4)
                                                                    <span class="inline-flex items-center bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-medium">
                                                                        +{{ $research->tags->count() - 4 }} more
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            @endif

                                                            <!-- Action Buttons -->
                                                            <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-100">
                                                                <!--View Details -->
                                                                <button onclick="showDetailsModal({{ $research->id }})" 
                                                                   class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                                                    </svg>
                                                                    Details
                                                                </button>
                                                                
                                                                <!-- PDF Button -->
                                                                @if($research->file_path && $research->file_path !== 'pending_proposal')
                                                                <a href="{{ Storage::url($research->file_path) }}" target="_blank" 
                                                                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                                                    </svg>
                                                                    View PDF
                                                                </a>
                                                                @endif

                                                                <!-- Approval Buttons -->
                                                                @if($research->proposal_status === 'pending_proposal' || $research->proposal_status === 'proposal_revision')
                                                                    <form action="{{ route('teacher.proposal.approve', $research) }}" method="POST" class="inline-flex">
                                                                        @csrf
                                                                        <button type="submit" 
                                                                                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                                            </svg>
                                                                            Approve Proposal
                                                                        </button>
                                                                    </form>

                                                                    <button onclick="requestProposalRevision({{ $research->id }}, '{{ addslashes($research->title) }}')" 
                                                                            class="inline-flex items-center px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                                                        </svg>
                                                                        Request Revision
                                                                    </button>
                                                                @elseif($research->proposal_status === 'pending_final')
                                                                <!-- FINAL STAGE BUTTONS -->
                                                                <form action="{{ route('teacher.final.approve', $research) }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200 text-sm flex items-center">
                                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                        Final Approval
                                                                    </button>
                                                                </form>

                                                                <form action="{{ route('teacher.research.reject', $research) }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200 text-sm flex items-center">
                                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                        Reject
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <!-- OLD SYSTEM -->
                                                                <form action="{{ route('teacher.research.approve', $research) }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200 text-sm flex items-center">
                                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                        Approve
                                                                    </button>
                                                                </form>

                                                                <form action="{{ route('teacher.research.reject', $research) }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200 text-sm flex items-center">
                                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                       Reject
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @else
                                                    <!-- APPROVED RESEARCH CARD -->
                                                    <div class="border border-gray-200 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden">
                                                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-gray-200">
                                                            <div class="flex justify-between items-start">
                                                                <div class="flex-1">
                                                                    <h4 class="font-bold text-lg text-gray-900 mb-1">{{ $research->title }}</h4>
                                                                    <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                                                        <span class="flex items-center">
                                                                            <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                                            </svg>
                                                                            {{ $research->user->name }}
                                                                        </span>
                                                                        @if($research->research_id)
                                                                        <span class="inline-flex items-center bg-green-100 text-green-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                                                            ID: {{ $research->research_id }}
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold flex items-center whitespace-nowrap">
                                                                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                                    </svg>
                                                                    Approved
                                                                </span>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="p-6">
                                                            <div class="flex flex-wrap gap-2 justify-end">
                                                                <a href="{{ route('teacher.research.show', $research) }}" 
                                                                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                                                    </svg>
                                                                   View Details
                                                                </a>
                                                                <form action="{{ route('teacher.research.reset-pending', $research) }}" method="POST" class="inline-flex">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            onclick="return confirm('Reset \"{{ $research->title }}\" back to pending? This will require re-approval.')"
                                                                            class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors">
                                                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                                                        </svg>
                                                                        Reset to Pending
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        
                                        <!-- PAGINATION -->
                                        <div class="mt-6">
                                            {{ $researchPapers->appends(request()->query())->links() }}
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- ORIGINAL DUAL SECTION DESIGN (ALL STATUS) -->
                                
                                <!-- Pending Research Section - ONLY show on proposals and full pages -->
                                @if(request()->routeIs('teacher.research.proposals') || request()->routeIs('teacher.research.full'))
                                <div class="mb-12">
                                    <h3 class="text-lg font-semibold mb-4 text-orange-600 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                        Pending Approval ({{ $pendingResearch->total() }})
                                    </h3>
                                    
                                    @if($pendingResearch->isEmpty())
                                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-gray-500">No research papers pending approval.</p>
                                        </div>
                                    @else
                                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                                            <div class="overflow-x-auto">
                                                <table class="w-full">
                                                    <thead>
                                                        <tr class="bg-gray-50 border-b border-gray-200">
                                                            <th class="text-left px-6 py-3 text-sm font-semibold text-gray-700">Research Title</th>
                                                            <th class="text-left px-6 py-3 text-sm font-semibold text-gray-700">Student</th>
                                                            <th class="text-left px-6 py-3 text-sm font-semibold text-gray-700">Submitted</th>
                                                            <th class="text-center px-6 py-3 text-sm font-semibold text-gray-700">Risk Level</th>
                                                            <th class="text-right px-6 py-3 text-sm font-semibold text-gray-700">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-200">
                                                        @foreach($pendingResearch as $research)
                                                            <tr class="hover:bg-gray-50 transition-colors">
                                                                <td class="px-6 py-4">
                                                                    <p class="font-medium text-gray-900">{{ $research->title }}</p>
                                                                </td>
                                                                <td class="px-6 py-4">
                                                                    <p class="text-sm text-gray-700">{{ $research->user->name ?? 'Unknown' }}</p>
                                                                </td>
                                                                <td class="px-6 py-4">
                                                                    <p class="text-sm text-gray-600">{{ $research->created_at->format('M j, Y') }}</p>
                                                                </td>
                                                                <td class="px-6 py-4 text-center">
                                                                    @php
                                                                        $riskLevel = strtoupper($research->overall_risk_level ?? 'LOW');
                                                                        
                                                                        if($riskLevel === 'HIGH') {
                                                                            $riskClass = 'bg-red-100 text-red-800';
                                                                            $riskText = 'High Risk';
                                                                        } elseif($riskLevel === 'MEDIUM') {
                                                                            $riskClass = 'bg-yellow-100 text-yellow-800';
                                                                            $riskText = 'Moderate Risk';
                                                                        } else {
                                                                            $riskClass = 'bg-green-100 text-green-800';
                                                                            $riskText = 'Low Risk';
                                                                        }
                                                                    @endphp
                                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $riskClass }}">{{ $riskText }}</span>
                                                                </td>
                                                                <td class="px-6 py-4 text-right">
                                                                    <div class="flex justify-end gap-2">
                                                                        @if($research->proposal_status === 'pending_proposal' || $research->proposal_status === 'proposal_revision')
                                                                            <!-- For pending proposals, show proposal review modal -->
                                                                            <button onclick="openProposalDetailsModal({{ $research->id }}, '{{ addslashes($research->user->name ?? 'Student') }}')" 
                                                                                    type="button"
                                                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                View Details
                                                                            </button>
                                                                        @else
                                                                            <!-- For approved/pending final, show full research -->
                                                                            <a href="{{ route('teacher.research.show', $research) }}"
                                                                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors inline-block">
                                                                                View Details
                                                                            </a>
                                                                        @endif
                                                                        
                                                                        @if($research->proposal_status === 'pending_proposal' || $research->proposal_status === 'proposal_revision')
                                                                            <button onclick="requestProposalRevision({{ $research->id }}, '{{ addslashes($research->title) }}')" 
                                                                                    type="button"
                                                                                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                Revision
                                                                            </button>
                                                                            
                                                                            <form action="{{ route('teacher.proposal.approve', $research) }}" method="POST" class="inline">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                    Approve
                                                                                </button>
                                                                            </form>
                                                        @else
                                                                            <!-- Request Full Research Revision Button -->
                                                                            <button type="button"
                                                                                    onclick="openRevisionModal({{ $research->id }}, 'full')"
                                                                                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                Request Revision
                                                                            </button>
                                                                            
                                                                            <form action="{{ route('teacher.final.approve', $research) }}" method="POST" class="inline">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                    Approve
                                                                                </button>
                                                                            </form>
                                                                            
                                                                            <form action="{{ route('teacher.research.reject', $research) }}" method="POST" class="inline">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors">
                                                                                    Reject
                                                                                </button>
                                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                                        
                                        <!-- PENDING PAGINATION -->
                                        @if($pendingResearch->hasPages())
                                            <div class="mt-6">
                                                {{ $pendingResearch->appends(['approved_page' => $approvedResearch->currentPage()])->links() }}
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                @endif

                                <!-- Recently Approved Section - ONLY show on main page -->
                                @if(request()->routeIs('teacher.research.index'))
                                <div>
                                    <h3 class="text-lg font-semibold mb-4 text-green-600 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Recently Approved ({{ $approvedResearch->total() }})
                                    </h3>
                                    
                                    @if($approvedResearch->isEmpty())
                                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-gray-500">No research papers approved yet.</p>
                                        </div>
                                    @else
                                        <div class="space-y-4">
                                            @foreach($approvedResearch as $research)
                                                <div class="border border-green-200 bg-green-50 rounded-lg p-4 hover:shadow-sm transition-shadow duration-200">
                                                    <div class="flex justify-between items-start mb-3">
                                                        <div class="flex-1">
                                                            <h4 class="font-semibold text-gray-900">{{ $research->title }}</h4>
                                                            <p class="text-sm text-gray-600 mt-1">
                                                                By: {{ $research->user->name }}  
                                                                Approved: {{ $research->updated_at->format('M j, Y g:i A') }}
                                                                @if($research->approvedBy)
                                                                    by {{ $research->approvedBy->name }}
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Approved</span>
                                                    </div>
                                                    
                                                    <div class="flex justify-end space-x-2">
                                                        <a href="{{ route('teacher.research.show', $research) }}" 
                                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm transition-colors duration-200">
                                                           View Details
                                                        </a>
                                                        <form method="POST" style="display: inline;" onsubmit="return confirmReset('{{ $research->title }}');">
                                                            @csrf
                                                            @method('POST')
                                                            <input type="hidden" name="_method" value="POST">
                                                            <input type="hidden" name="research_id" value="{{ $research->id }}">
                                                            <button type="button" 
                                                                    class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm transition-colors duration-200"
                                                                    onclick="submitResetForm({{ $research->id }}, '{{ $research->title }}')">
                                                                ↻ Reset to Pending
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- APPROVED PAGINATION -->
                                        @if($approvedResearch->hasPages())
                                            <div class="mt-6">
                                                {{ $approvedResearch->appends(['pending_page' => $pendingResearch->currentPage()])->links() }}
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>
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

        // Handle reset button submission
        window.submitResetForm = function(researchId, title) {
            if (confirm(`Reset "${title}" back to pending? This will require re-approval.`)) {
                // Submit the reset request via fetch
                const url = `/teacher/research/${researchId}/reset-pending`;
                const token = document.querySelector('meta[name="csrf-token"]').content;
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.status === 200 || response.status === 302 || response.status === 301) {
                        // Success - reload the page
                        setTimeout(() => {
                            window.location.href = '/teacher/research';
                        }, 100);
                    } else {
                        alert('Error resetting paper. Status: ' + response.status);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                    console.error('Error:', error);
                });
            }
        };
    </script>

    <!-- Load Enhanced Teacher Alerts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        loadTeacherAlerts();
    });

    async function loadTeacherAlerts() {
        try {
            const response = await fetch('/api/tags/alerts', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            
            // Update summary counts
            document.getElementById('highRiskCount').textContent = data.summary.high_priority;
            document.getElementById('moderateRiskCount').textContent = data.summary.moderate_priority;
            document.getElementById('lowRiskCount').textContent = data.summary.low_priority;
            document.getElementById('totalPendingAlerts').textContent = data.summary.total_pending;

            // Display pending submissions with alerts
            displayPendingSubmissions(data.submissions);
        } catch (error) {
            console.error('Error loading alerts:', error);
            document.getElementById('pendingSubmissionsList').innerHTML = 
                '<p class="text-red-500 text-sm">Error loading submission alerts</p>';
        }
    }

    function displayPendingSubmissions(submissions) {
        const container = document.getElementById('pendingSubmissionsList');
        
        if (!submissions || submissions.length === 0) {
            container.innerHTML = '<p class="text-gray-500 text-sm text-center py-8">No pending submissions</p>';
            return;
        }
        
        container.innerHTML = submissions.map(submission => {
            const riskColors = {
                'high': { bg: 'bg-red-50', border: 'border-red-300', text: 'text-red-700', badge: 'bg-red-600' },
                'moderate': { bg: 'bg-yellow-50', border: 'border-yellow-300', text: 'text-yellow-700', badge: 'bg-yellow-600' },
                'low': { bg: 'bg-green-50', border: 'border-green-300', text: 'text-green-700', badge: 'bg-green-600' }
            };
            
            const colors = riskColors[submission.risk] || riskColors['low'];
            
            return `
                <div class="border ${colors.border} ${colors.bg} rounded-lg p-5">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-bold text-gray-900 text-lg">${submission.research_title}</h3>
                                <span class="${colors.badge} text-white text-xs px-2 py-1 rounded-full font-semibold uppercase">${submission.risk} RISK</span>
                            </div>
                            <p class="text-sm text-gray-600">
                                by <span class="font-medium">${submission.student_name}</span>  ${submission.submitted_at}
                            </p>
                        </div>
                    </div>

                    <!-- Warning Message -->
                    <div class="mb-3 p-3 bg-white rounded-lg border ${colors.border}">
                        <p class="${colors.text} font-semibold text-sm">${submission.warning_message}</p>
                    </div>

                    <!-- Tag Usage Statistics -->
                    <div class="mb-3">
                        <h4 class="text-xs font-semibold text-gray-700 mb-2 uppercase">Tag Usage Analysis:</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            ${submission.tag_stats.map(stat => {
                                const levelColors = {
                                    'low': 'bg-green-100 text-green-800 border-green-300',
                                    'moderate': 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                    'high': 'bg-red-100 text-red-800 border-red-300'
                                };
                                const levelLabels = {
                                    'low': ' Unique',
                                    'moderate': ' Common',
                                    'high': ' Over-researched'
                                };
                                return `
                                    <div class="flex items-center justify-between p-2 bg-white rounded border ${levelColors[stat.level].split(' ').pop()}">
                                        <span class="text-sm font-medium">${stat.name}</span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-600">${stat.count} uses</span>
                                            <span class="text-xs px-2 py-1 rounded ${levelColors[stat.level]} font-semibold">${levelLabels[stat.level]}</span>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </div>

                    <!-- Similar Papers -->
                    ${submission.similar_papers && submission.similar_papers.length > 0 ? `
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-700 mb-2 uppercase flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"/></svg>
                            Similar Existing Research:
                        </h4>
                        <div class="space-y-2">
                            ${submission.similar_papers.slice(0, 3).map(paper => `
                                <div class="bg-white p-2 rounded border border-gray-200 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="font-medium text-gray-900">${paper.title}</span>
                                        <span class="text-xs font-semibold ${paper.similarity >= 75 ? 'text-red-600' : paper.similarity >= 50 ? 'text-yellow-600' : 'text-blue-600'}">${paper.similarity}% match</span>
                                    </div>
                                    <p class="text-xs text-gray-600">by ${paper.author} (${paper.year})</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}

                    <!-- Recommendations -->
                    ${submission.recommendations && submission.recommendations.length > 0 ? `
                    <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded">
                        <h4 class="text-xs font-semibold text-blue-900 mb-2 uppercase">Teacher Recommendations:</h4>
                        <ul class="space-y-1">
                            ${submission.recommendations.map(rec => `
                                <li class="text-xs text-blue-800 flex items-start gap-1">
                                    <span class="mt-0.5"></span>
                                    <span>${rec}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                    ` : ''}

                    <!-- Action Buttons -->
                    <div class="flex gap-2 pt-3 border-t border-gray-300">
                        ${submission.proposal_status === 'pending_proposal' ? `
                            <!-- Proposal Stage Buttons -->
                            <form method="POST" action="/teacher/research/proposal/${submission.research_id}/approve" class="flex-1">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                     Approve Proposal
                                </button>
                            </form>
                            <button onclick="requestProposalRevision(${submission.research_id}, '${submission.research_title}')" class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                ️ Request Revision
                            </button>
                        ` : submission.proposal_status === 'pending_final' ? `
                            <!-- Final Stage Buttons -->
                            <a href="/teacher/research/${submission.research_id}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center transition-colors">
                                Review Full Research
                            </a>
                            <form method="POST" action="/teacher/research/final/${submission.research_id}/approve" class="flex-1">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Final Approval
                                </button>
                            </form>
                        ` : `
                            <a href="/teacher/research/${submission.research_id}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center transition-colors">
                                ️View Details
                            </a>
                        `}
                    </div>
                </div>
            `;
        }).join('');
    }

    // Action handler for revision requests (proposal or full research)
    function openRevisionModal(researchId, type = 'proposal') {
        console.log('openRevisionModal called with ID:', researchId, 'Type:', type);
        
        // Show a modal dialog instead of prompt
        const modalHTML = `
            <div id="revisionModalOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                    <div class="bg-yellow-600 text-white px-6 py-4">
                        <h3 class="text-lg font-bold">Request ${type === 'full' ? 'Full Research ' : ''}Revision</h3>
                        <p class="text-sm text-yellow-100 mt-1">Provide feedback for the student</p>
                    </div>
                    <div class="p-6">
                        <textarea id="revisionFeedback" placeholder="Enter your feedback (minimum 10 characters)..." 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent resize-none" 
                                  rows="5"></textarea>
                        <p id="revisionError" class="text-red-600 text-sm mt-2 hidden"></p>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex gap-3 justify-end border-t">
                        <button onclick="closeRevisionModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition font-medium">
                            Cancel
                        </button>
                        <button onclick="submitRevisionFeedback(${researchId}, '${type}')" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition font-medium">
                            Send Revision Request
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        // Remove any existing modal
        const existing = document.getElementById('revisionModalOverlay');
        if (existing) existing.remove();
        
        // Add modal to page
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Focus on textarea
        setTimeout(() => {
            document.getElementById('revisionFeedback').focus();
        }, 100);
    }
    
    // Action handler for proposal revision (for backwards compatibility)
    function requestProposalRevision(researchId, title) {
        console.log('requestProposalRevision called with ID:', researchId, 'Title:', title);
        openRevisionModal(researchId, 'proposal');
    }
    
    function closeRevisionModal() {
        const modal = document.getElementById('revisionModalOverlay');
        if (modal) modal.remove();
    }
    
    function submitRevisionFeedback(researchId, type = 'proposal') {
        const feedback = document.getElementById('revisionFeedback')?.value || '';
        const trimmedFeedback = feedback.trim();
        const errorEl = document.getElementById('revisionError');
        
        if (!trimmedFeedback) {
            errorEl.textContent = 'Please enter feedback.';
            errorEl.classList.remove('hidden');
            return;
        }
        
        if (trimmedFeedback.length < 10) {
            errorEl.textContent = 'Feedback must be at least 10 characters.';
            errorEl.classList.remove('hidden');
            return;
        }
        
        // Create and submit form
        const form = document.createElement('form');
        form.method = 'POST';
        
        // Determine the route based on type
        if (type === 'full') {
            form.action = `/teacher/research/full/${researchId}/request-revision`;
        } else {
            form.action = `/teacher/research/proposal/${researchId}/revise`;
        }
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            alert('Security token not found. Please refresh the page.');
            return;
        }
        
        form.innerHTML = `
            <input type="hidden" name="_token" value="${csrfToken.content}">
            <input type="hidden" name="feedback" value="${trimmedFeedback.replace(/"/g, '&quot;')}">
        `;
        
        document.body.appendChild(form);
        closeRevisionModal();
        form.submit();
    }
    
    // Close modal when clicking overlay
    document.addEventListener('click', function(e) {
        if (e.target.id === 'revisionModalOverlay') {
            closeRevisionModal();
        }
    });

    // Modal for viewing full research details
    function showDetailsModal(researchId) {
        fetch(`/teacher/research/${researchId}/details`)
            .then(response => response.json())
            .then(data => {
                const modal = document.getElementById('detailsModal');
                document.getElementById('modalTitle').textContent = data.title;
                document.getElementById('modalStudent').textContent = data.student_name;
                document.getElementById('modalSchool').textContent = data.school;
                document.getElementById('modalStrand').textContent = data.strand || 'N/A';
                document.getElementById('modalDateSubmitted').textContent = data.date_submitted;
                document.getElementById('modalMembers').textContent = data.members;
                document.getElementById('modalAbstract').textContent = data.abstract;
                document.getElementById('modalTags').innerHTML = data.tags.map(tag => 
                    `<span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">${tag}</span>`
                ).join(' ');
                
                modal.classList.remove('hidden');
            });
    }

    function closeDetailsModal() {
        document.getElementById('detailsModal').classList.add('hidden');
    }
    </script>

    <!-- Details Modal -->
    <div id="detailsModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-8 border w-11/12 max-w-4xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-start mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Research Details</h2>
                <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-6">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                    <p id="modalTitle" class="text-gray-900 text-lg font-medium"></p>
                </div>

                <!-- Student Info Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Student Name</label>
                        <p id="modalStudent" class="text-gray-900"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">School</label>
                        <p id="modalSchool" class="text-gray-900"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Strand</label>
                        <p id="modalStrand" class="text-gray-900"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Date Submitted</label>
                        <p id="modalDateSubmitted" class="text-gray-900"></p>
                    </div>
                </div>

                <!-- Research Members -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Research Members</label>
                    <p id="modalMembers" class="text-gray-900 whitespace-pre-line"></p>
                </div>

                <!-- Tags -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tags</label>
                    <div id="modalTags" class="flex flex-wrap gap-2"></div>
                </div>

                <!-- Abstract -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Abstract</label>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 max-h-96 overflow-y-auto">
                        <p id="modalAbstract" class="text-gray-900 whitespace-pre-line leading-relaxed"></p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button onclick="closeDetailsModal()" 
                        class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors duration-200">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Teacher Proposal Details Modal -->
    <x-teacher-proposal-modal />

</x-app-layout>

