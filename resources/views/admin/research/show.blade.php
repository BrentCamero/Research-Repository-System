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
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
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
                        Research Paper Details
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Viewing research paper details
                    </p>
                </div>
            </div>

            <!-- Your Existing Content with Blue Colors -->
            <div class="py-8">
                <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    

                    <!-- Research Paper Card -->
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6">
                            <!-- Header with school info -->
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full font-medium ml-2">
                                        <i class="fas fa-school mr-1"></i>{{ $research->user->school->name ?? 'No School' }}
                                    </span>
                                    @if($research->user->trashed())
                                    <span class="bg-gray-500 text-white text-sm px-3 py-1 rounded-full font-medium ml-2">
                                        <i class="fas fa-user-slash mr-1"></i>Former Student
                                    </span>
                                    @endif
                                </div>
                                <div class="text-right text-sm text-gray-500">
                                    <div>Research ID: {{ $research->research_id }}</div>
                                    <div>Research Year: {{ $research->research_year }}</div>
                                    @if($research->approvedBy)
                                        <div>Approved by: {{ $research->approvedBy->name }}</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Title -->
                            <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $research->title }}</h1>

                            <!-- Author & Strand Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="font-semibold text-gray-700 mb-2">Author Information</h4>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex items-center">
                                            <i class="fas fa-user mr-2 text-gray-500 w-4"></i>
                                            <span class="text-gray-600">{{ $research->user->name }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-envelope mr-2 text-gray-500 w-4"></i>
                                            <span class="text-gray-600">{{ $research->user->email }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-graduation-cap mr-2 text-gray-500 w-4"></i>
                                            <span class="text-gray-600">{{ $research->user->strand->name ?? 'No Strand' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-700 mb-2">Research Details</h4>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar mr-2 text-gray-500 w-4"></i>
                                            <span class="text-gray-600">Submitted: {{ $research->created_at->format('F j, Y g:i A') }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-clock mr-2 text-gray-500 w-4"></i>
                                            <span class="text-gray-600">Last updated: {{ $research->updated_at->format('F j, Y g:i A') }}</span>
                                        </div>
                                        @if($research->file_path)
                                        <div class="flex items-center">
                                            <i class="fas fa-file-pdf mr-2 text-red-500 w-4"></i>
                                            <span class="text-gray-600">PDF document available</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Members -->
                            @if($research->members)
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Research Members</h3>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-gray-700 whitespace-pre-line">{{ $research->members }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Abstract -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Abstract</h3>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $research->abstract }}</p>
                                </div>
                            </div>

                            <!-- Research Tags -->
                            @if($research->tags && $research->tags->count() > 0)
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Research Tags</h3>
                                <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                                    <div class="flex flex-wrap gap-3">
                                        @foreach($research->tags as $tag)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition-colors duration-200 shadow-sm">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M17.493 9.086l-5.579-5.579A2 2 0 0010 2H4a2 2 0 00-2 2v6a2 2 0 00.586 1.414l5.579 5.579A2 2 0 0010 18h6a2 2 0 002-2v-6a2 2 0 00-.507-1.414zM6 7a1 1 0 100-2 1 1 0 000 2z"></path>
                                                </svg>
                                                {{ $tag->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <p class="text-sm text-blue-700 mt-4 pt-4 border-t border-blue-200">
                                        <strong>Total Tags:</strong> {{ $research->tags->count() }} tag{{ $research->tags->count() !== 1 ? 's' : '' }}
                                    </p>
                                </div>
                            </div>
                            @else
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Research Tags</h3>
                                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                                    <p class="text-gray-500 text-center">No tags selected for this research paper</p>
                                </div>
                            </div>
                            @endif

                            <!-- Achievements/Badges -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Achievements & Recognition</h3>
                                <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-4 rounded-lg border border-purple-200">
                                    @php
                                        $achievements = $research->achievements()->orderByDesc('awarded_date')->get();
                                    @endphp
                                    
                                    @if($achievements->count() > 0)
                                        <div class="space-y-3">
                                            @foreach($achievements as $achievement)
                                                <div class="border border-purple-200 rounded-lg overflow-hidden hover:shadow-md transition">
                                                    <!-- Badge Display (Always Visible) -->
                                                    <div class="p-3 bg-white">
                                                        <div class="flex justify-between items-start gap-4">
                                                            <div class="flex-1">
                                                                <h4 class="font-semibold text-gray-900">{{ $achievement->title }}</h4>
                                                                @if($achievement->awarded_date)
                                                                    <p class="text-xs text-gray-600">Awarded: {{ $achievement->awarded_date->format('M d, Y') }}</p>
                                                                @endif
                                                            </div>
                                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $achievement->getColorClass() }}">{{ ucfirst($achievement->color) }}</span>
                                                        </div>
                                                        
                                                        <!-- Collapsible Details Toggle -->
                                                        <div class="mt-3 flex justify-between items-center">
                                                            <button onclick="toggleAdminAchievementDetails({{ $achievement->id }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                                                <span>View Details</span>
                                                                <svg id="chevron-admin-{{ $achievement->id }}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Detailed Information (Collapsible) -->
                                                    <div id="details-admin-{{ $achievement->id }}" class="hidden bg-gray-50 border-t border-purple-200 px-3 py-2">
                                                        <div class="space-y-2 text-sm">
                                                            @if($achievement->organization)
                                                                <div>
                                                                    <span class="font-medium text-gray-700">Organization:</span>
                                                                    <p class="text-gray-600">{{ $achievement->organization }}</p>
                                                                </div>
                                                            @endif
                                                            
                                                            @if($achievement->award_type)
                                                                <div>
                                                                    <span class="font-medium text-gray-700">Award Type:</span>
                                                                    <p class="text-gray-600">{{ ucfirst($achievement->award_type) }}</p>
                                                                </div>
                                                            @endif
                                                            
                                                            @if($achievement->description)
                                                                <div>
                                                                    <span class="font-medium text-gray-700">Description:</span>
                                                                    <p class="text-gray-600">{{ $achievement->description }}</p>
                                                                </div>
                                                            @endif
                                                            
                                                            @if($achievement->notes)
                                                                <div>
                                                                    <span class="font-medium text-gray-700">Notes:</span>
                                                                    <p class="text-gray-600">{{ $achievement->notes }}</p>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button onclick="openAchievementModal({{ $research->id }})" class="mt-4 text-sm text-blue-600 hover:text-blue-800 font-medium transition inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            Manage Achievements
                                        </button>
                                    @else
                                        <p class="text-gray-500 italic text-center py-8">No achievements yet. Keep up the great work! <svg class="w-5 h-5 inline text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></p>
                                        <div class="text-center">
                                            <button onclick="openAchievementModal({{ $research->id }})" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition inline-flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M11.49 3.84c-.3-1.81 2.84-1.81 2.54 0l-.42 2.52h2.54c1.81 0 2.75 2.1 1.06 3.06l-2.05 1.48.41 2.54c.3 1.81-1.51 2.75-3.19 1.79L10 13.13l-2.06 1.5c-1.68.96-3.49 0-3.19-1.79l.41-2.54-2.05-1.48c-1.69-.96-.75-3.06 1.06-3.06h2.54l-.42-2.52z"></path></svg>
                                                Add Achievement
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Approval Information -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Approval Information</h3>
                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <p class="font-medium text-gray-700">Status:</p>
                                            <p class="text-green-700">{{ ucfirst($research->status) }}</p>
                                        </div>
                                        @if($research->approvedBy)
                                        <div>
                                            <p class="font-medium text-gray-700">Approved by:</p>
                                            <p class="text-green-700">{{ $research->approvedBy->name }}</p>
                                        </div>
                                        @endif
                                        @if($research->feedback)
                                        <div class="md:col-span-2">
                                            <p class="font-medium text-gray-700">Feedback:</p>
                                            <p class="text-green-700 whitespace-pre-line">{{ $research->feedback }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                                <div class="flex space-x-3">
                                    @if($research->file_path)
                                    <a href="{{ route('research.download', $research) }}"  
                                       target="_blank"
                                       class="bg-green-600 text-white px-4 py-2 rounded-md inline-flex items-center hover:bg-green-700 transition-colors">
                                       <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                        Download PDF
                                    </a>
                                    @endif
                                    <a href="{{ route('admin.students.show', $research->user->id) }}" 
                                       class="bg-blue-600 text-white px-4 py-2 rounded-md inline-flex items-center hover:bg-blue-700 transition-colors">
                                       <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                        View Student
                                    </a>
                                </div>
                                <div class="flex space-x-3">
                                     <!-- ADD RESET TO PENDING BUTTON -->
                                    @if($research->status === 'approved')
                                    <form action="{{ route('admin.research.reset-pending', $research) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                onclick="return confirm('Reset this research back to pending status? This will send it back to the teacher for re-review.')"
                                                class="bg-yellow-500 text-white px-4 py-2 rounded-md inline-flex items-center hover:bg-yellow-600 transition-colors">
                                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                            Reset to Pending
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('admin.research.browse') }}" 
                                       class="bg-gray-500 text-white px-4 py-2 rounded-md inline-flex items-center hover:bg-gray-600 transition-colors">
                                       <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                    </svg>
                                        Back to List
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Achievement Modal Component -->
    @include('components.achievement-modal')

    <!-- Overlay for mobile -->
    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>

    <script>
        // Toggle achievement details
        function toggleAdminAchievementDetails(achievementId) {
            const details = document.getElementById(`details-admin-${achievementId}`);
            const chevron = document.getElementById(`chevron-admin-${achievementId}`);
            
            if (details.classList.contains('hidden')) {
                details.classList.remove('hidden');
                chevron.style.transform = 'rotate(180deg)';
            } else {
                details.classList.add('hidden');
                chevron.style.transform = 'rotate(0deg)';
            }
        }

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
    </script>
</x-app-layout>