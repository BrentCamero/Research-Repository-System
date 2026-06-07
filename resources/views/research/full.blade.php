<x-app-layout>
    <div class="flex min-h-screen pt-16">
        <!-- Sidebar Navigation (same as proposal page) -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh;">
            <div class="pt-16">
                <div class="p-6">
                    <div class="text-center mb-8">
                        <div class="mb-4">
                            <svg class="w-12 h-12 text-white mx-auto" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                        </div>
                        <h2 class="text-white text-lg font-bold">RESEARCH REPOSITORY</h2>
                    </div>
                    <ul class="space-y-4">
                        <li><a href="{{ route('dashboard') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>Home</a></li>
                        <li><a href="{{ route('research.index') }}" class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 bg-blue-800"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>Submission</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Page Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-800 text-white border-b">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold">
                                 Upload Full Research
                            </h1>
                            <p class="mt-2 text-green-100">
                                Page 2 of 2: Your proposal was approved! Now upload your complete research with all chapters
                            </p>
                        </div>
                        <div class="bg-white text-green-900 rounded-full px-6 py-3 font-bold text-lg">
                            Step 2/2
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Indicator -->
            <div class="bg-white border-b">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center">✓</div>
                            <span class="ml-2 font-semibold text-green-700">Proposal Approved</span>
                        </div>
                        <div class="flex-1 h-1 bg-green-600"></div>
                        <div class="flex items-center">
                            <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">2</div>
                            <span class="ml-2 font-semibold text-gray-900">Full Research</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approved Proposal Summary -->
            <div class="bg-green-50 border-l-4 border-green-400 p-6 mx-4 sm:mx-6 lg:mx-8 mt-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-sm font-medium text-green-800">Your Approved Proposal:</h3>
                        <div class="mt-2 text-sm text-green-700">
                            <p class="font-semibold">{{ $researchPaper->title }}</p>
                            <p class="text-xs mt-1">Members: {{ $researchPaper->members }}</p>
                            @if($researchPaper->proposal_feedback)
                                <p class="text-xs mt-2 italic">"{{ $researchPaper->proposal_feedback }}"</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="py-8">
                <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-8">
                            <form method="POST" action="{{ route('research.full.store', $researchPaper) }}" id="fullResearchForm">
                                @csrf

                                <!-- Research Year -->
                                <div class="mb-6">
                                    <x-input-label for="research_year" :value="__('Research Year *')" />
                                    <select id="research_year" name="research_year" required
                                            class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                                        <option value="">Select Year</option>
                                        @for($year = now()->year; $year >= 2000; $year--)
                                            <option value="{{ $year }}" {{ $year == now()->year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                    <x-input-error :messages="$errors->get('research_year')" class="mt-2" />
                                </div>

                                <!-- Teacher Adviser -->
                                <div class="mb-6">
                                    <x-input-label for="adviser_id" :value="__('Teacher Adviser *')" />
                                    <select id="adviser_id" name="adviser_id" required
                                            class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                                        <option value="">Select Your Teacher Adviser</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}">{{ $teacher->name }} - {{ $teacher->email }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('adviser_id')" class="mt-2" />
                                </div>

                                <!-- Research Chapters -->
                                <div class="space-y-6 border-t pt-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Research Chapters</h3>
                                    
                                    @foreach(['chapter1' => 'CHAPTER 1: INTRODUCTION', 'chapter2' => 'CHAPTER 2: METHODOLOGY', 'chapter3' => 'CHAPTER 3: RESULTS', 'chapter4' => 'CHAPTER 4: DISCUSSION', 'chapter5' => 'CHAPTER 5: CONCLUSION', 'references' => 'REFERENCES'] as $field => $label)
                                    <div class="section-group">
                                        <x-input-label :for="$field" :value="__($label)" />
                                        <div class="editor-container mt-2">
                                            <div id="{{ $field }}-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="{{ $field }}" name="{{ $field }}" style="display: none;" required></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get($field)" class="mt-2" />
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Submit Button -->
                                <div class="flex items-center justify-between pt-6 border-t mt-6">
                                    <a href="{{ route('research.index') }}" 
                                       class="inline-flex items-center px-6 py-3 bg-gray-200 border border-gray-300 rounded-md font-semibold text-gray-700 hover:bg-gray-300">
                                        Cancel
                                    </a>
                                    
                                    <button type="submit" 
                                            class="inline-flex items-center px-8 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        Submit Full Research & Generate PDF
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quill.js -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <style>
        .section-group { padding: 1.5rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; background: #f9fafb; }
        .ql-editor { min-height: 200px; font-size: 14px; line-height: 1.6; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = ['chapter1', 'chapter2', 'chapter3', 'chapter4', 'chapter5', 'references'];
            const editors = {};

            sections.forEach(section => {
                const editor = new Quill(`#${section}-editor`, {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'align': [] }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    }
                });

                editors[section] = editor;

                // Sync to textarea
                editor.on('text-change', function() {
                    document.getElementById(section).value = editor.root.innerHTML;
                });
            });

            // Form validation
            document.getElementById('fullResearchForm').addEventListener('submit', function(e) {
                sections.forEach(section => {
                    const content = editors[section].getText().trim();
                    if (content.length < 50) {
                        e.preventDefault();
                        alert(`${section.toUpperCase()} must have at least 50 characters`);
                        return false;
                    }
                });
            });
        });
    </script>
</x-app-layout>
