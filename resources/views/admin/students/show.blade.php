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
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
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
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Button -->

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Enhanced Page Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-2">{{ $student->school->name }}</p>
                            <h1 class="text-4xl font-bold">{{ $student->name }}</h1>
                            <p class="text-blue-100 mt-2">{{ $student->email }}</p>
                        </div>
                        <a href="{{ route('admin.students.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-400 rounded-lg transition text-white font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Back to Students
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="py-8 bg-gray-50 min-h-screen">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- Registration Status -->
                        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 {{ $student->registration_status === 'approved' ? 'border-green-500' : ($student->registration_status === 'rejected' ? 'border-red-500' : 'border-yellow-500') }}">
                            <p class="text-gray-600 text-sm font-medium">Registration Status</p>
                            <div class="mt-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $student->registration_status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($student->registration_status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($student->registration_status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 {{ $student->trashed() ? 'border-red-500' : 'border-green-500' }}">
                            <p class="text-gray-600 text-sm font-medium">Account Status</p>
                            <div class="mt-2">
                                @if($student->trashed())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                        Deactivated
                                    </span>
                                    <p class="text-xs text-gray-500 mt-2">Deactivated on: {{ $student->deleted_at->format('M j, Y') }}</p>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Research Count -->
                        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                            <p class="text-gray-600 text-sm font-medium">Research Papers</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $student->researchPapers->count() }}</p>
                            <p class="text-xs text-gray-500 mt-2">
                                @php
                                    $approved = $student->researchPapers->where('status', 'approved')->count();
                                @endphp
                                {{ $approved }} approved
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Left Column: Student Information -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                                <!-- Card Header -->
                                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-900">Student Information</h3>
                                </div>

                                <!-- Card Body -->
                                <div class="px-6 py-4 space-y-6">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Full Name</p>
                                        <p class="mt-2 text-lg font-medium text-gray-900">{{ $student->name }}</p>
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Email</p>
                                        <p class="mt-2 text-sm text-blue-600 break-all">{{ $student->email }}</p>
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">School</p>
                                        <p class="mt-2 text-sm text-gray-900">{{ $student->school->name }}</p>
                                    </div>

                                    @if($student->strand)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Strand</p>
                                        <p class="mt-2 text-sm text-gray-900">{{ $student->strand->name }}</p>
                                    </div>
                                    @endif

                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Joined</p>
                                        <p class="mt-2 text-sm text-gray-900">{{ $student->created_at->format('M j, Y') }}</p>
                                    </div>

                                    @if($student->approver_id)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Approved By</p>
                                        <p class="mt-2 text-sm text-gray-900">{{ $student->approver->name }}</p>
                                    </div>
                                    @endif
                                </div>

                                <!-- Action Button -->
                                @if(!$student->trashed())
                                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Deactivate {{ $student->name }}? They won\\'t be able to login.')"
                                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                            </svg>
                                            Deactivate Account
                                        </button>
                                    </form>
                                </div>
                                @else
                                <div class="bg-red-50 px-6 py-4 border-t border-red-200">
                                    <p class="text-sm text-red-700 font-medium">
                                        This account has been deactivated
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Right Column: Research Papers -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                                <!-- Card Header -->
                                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-900">Research Papers</h3>
                                    <p class="text-sm text-gray-600 mt-1">Submitted research by this student</p>
                                </div>

                                <!-- Card Body -->
                                <div class="px-6 py-6">
                                    @if($student->researchPapers->count() > 0)
                                        <div class="space-y-4">
                                            @foreach($student->researchPapers as $paper)
                                                <div class="border border-gray-200 rounded-lg p-5 hover:shadow-md hover:border-gray-300 transition">
                                                    <div class="flex justify-between items-start gap-4">
                                                        <div class="flex-1">
                                                            <h4 class="font-semibold text-gray-900">{{ $paper->title }}</h4>
                                                            <p class="text-sm text-gray-600 mt-2">
                                                                {{ Str::limit($paper->abstract, 150) }}
                                                            </p>
                                                        </div>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0
                                                            {{ $paper->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                                               ($paper->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                            {{ ucfirst($paper->status) }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-3 text-xs text-gray-500">
                                                        Submitted: {{ $paper->created_at->format('M j, Y') }}
                                                        @if($paper->file_path)
                                                            • <span class="text-blue-600 font-medium">File Attached</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-12">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">No research papers</h3>
                                            <p class="mt-1 text-sm text-gray-500">This student hasn't submitted any research papers yet.</p>
                                        </div>
                                    @endif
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
    </script>
</x-app-layout>