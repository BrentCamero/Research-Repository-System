<x-app-layout>
    <!-- Remove the header slot and move it to main content -->
    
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
                            <a href="{{ route('research.proposal.create') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                </svg>
                                Write Research
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('research.index') }}" 
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
                               <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                              </svg>
                                Submission
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('student.research.index') }}" 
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
                        Research Paper Details
                    </h1>
                    <p class="text-gray-600 mt-1">
                        View detailed information about your research paper submission.
                    </p>
                </div>
            </div>

            <!-- Research Paper Details Content -->
            <div class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-8">
                            <!-- Back Button -->
                            <a href="{{ route('research.index') }}" 
                               class="text-blue-600 hover:text-blue-800 mb-6 inline-flex items-center transition-colors duration-200 ">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Back to My Research
                            </a>

                            <!-- Paper Title -->
                            <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ $research->title }}</h1>
                            
                            <!-- Status and Date Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">Status</h3>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if($research->status === 'approved') bg-green-100 text-green-800
                                        @elseif($research->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        @if($research->status === 'approved')
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        @elseif($research->status === 'rejected')
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                        @endif
                                        {{ ucfirst($research->status) }}
                                    </span>
                                </div>
                                
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">Research Details</h3>
                                    <p class="text-gray-600">Submitted: {{ $research->created_at->format('F j, Y g:i A') }}</p>
                                    @if($research->status === 'approved')
                                    <p class="text-gray-600">Research ID: {{ $research->research_id }}</p>
                                    <p class="text-gray-600">Research Year: {{ $research->research_year }}</p>
                                    @if($research->approvedBy)
                                        <p class="text-gray-600">Approved by: {{ $research->approvedBy->name }}</p>
                                    @endif
                                    @endif
                                    @if($research->adviser)
                                    <p class="text-gray-600">Research Adviser: {{ $research->adviser->name }}</p>
                                    @endif

                                </div>
                            </div>

                            <!-- Abstract -->
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Abstract</h3>
                                <div class="bg-gray-50 p-6 rounded-lg">
                                    <p class="text-gray-700 leading-relaxed">{{ $research->abstract }}</p>
                                </div>
                            </div>

                            <!-- Research Members -->
                            @if($research->members)
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Research Members</h3>
                                <div class="bg-gray-50 p-6 rounded-lg">
                                    <p class="text-gray-600 whitespace-pre-line">{{ $research->members }}</p>
                                </div>
                            </div>
                            @endif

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
                                    <p class="text-gray-500 italic">No tags assigned to this research paper.</p>
                                </div>
                            </div>
                            @endif

                            <!-- Achievements/Badges -->
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Achievements & Recognition</h3>
                                <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-6 rounded-lg border border-purple-200">
                                    @php
                                        $achievements = $research->achievements()->orderByDesc('awarded_date')->get();
                                    @endphp
                                    
                                    @if($achievements->count() > 0)
                                        <div class="space-y-4">
                                            @foreach($achievements as $achievement)
                                                <div class="border border-purple-200 rounded-lg overflow-hidden hover:shadow-md transition">
                                                    <!-- Badge Display (Always Visible) -->
                                                    <div class="p-4 bg-white">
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
                                                            <button onclick="toggleStudentAchievementDetails({{ $achievement->id }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                                                <span>View Details</span>
                                                                <svg id="chevron-student-{{ $achievement->id }}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Detailed Information (Collapsible) -->
                                                    <div id="details-student-{{ $achievement->id }}" class="hidden bg-gray-50 border-t border-purple-200 px-4 py-3">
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
                                    @else
                                        <p class="text-gray-500 italic text-center py-8">No achievements yet. Keep up the great work! 🌟</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Document Download -->
                            <div class="mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Research Document</h3>
                                <a href="{{ Storage::url($research->file_path) }}" target="_blank" 
                                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 inline-flex items-center transition-colors duration-200 shadow-md">
                                   <svg class="w-5 h-5 mr-2" fill="white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7.2a2.7 2.7 0 1 0 0 5.4 2.7 2.7 0 0 0 0-5.4z"/>
                                  </svg>
                                  
                                    View Document
                                </a>
                                <p class="text-sm text-gray-500 mt-2">
                                    Click to view your research paper in PDF format.
                                </p>
                            </div>

                            <!-- Feedback Section -->
                            @if($research->feedback)
                            <div class="mt-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
                                <h3 class="text-xl font-semibold text-blue-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Teacher Feedback
                                </h3>
                                <p class="text-gray-700 leading-relaxed">{{ $research->feedback }}</p>
                            </div>
                            @endif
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
        function toggleStudentAchievementDetails(achievementId) {
            const details = document.getElementById(`details-student-${achievementId}`);
            const chevron = document.getElementById(`chevron-student-${achievementId}`);
            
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