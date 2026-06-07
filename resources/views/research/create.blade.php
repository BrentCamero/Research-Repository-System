<x-app-layout>
    <div class="flex min-h-screen pt-16">
        <!-- Your existing vertical navbar code remains exactly the same -->
        <nav class="bg-blue-900 w-64 min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" 
        id="sidebar"
        style="overflow-y: auto; max-height: 100vh; scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">            <!-- KEEP EXISTING NAVBAR CODE EXACTLY AS IS -->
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
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200 bg-blue-800">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                </svg>
                                Write Research
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('research.index') }}"
                               class="flex items-center text-white hover:bg-blue-800 rounded-lg px-4 py-3 transition-colors duration-200">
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
                        Write Research Paper
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Write your research paper using our structured format. A PDF will be automatically generated.
                    </p>
                </div>
            </div>

            <!-- Submit Research Content -->
            <div class="py-8">
                <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-8">
                            <form method="POST" action="{{ route('research.store') }}" class="space-y-6" id="researchForm">
                                @csrf

                                <!-- Title -->
                                <div>
                                    <x-input-label for="title" :value="__('Research Title')" />
                                    <x-text-input id="title" class="block mt-2 w-full" type="text" name="title" required autofocus        
                                                 placeholder="Enter your research paper title" />
                                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                </div>

                                <!-- Abstract -->
                                <div>
                                    <x-input-label for="abstract" :value="__('Abstract')" />
                                    <textarea id="abstract" name="abstract" rows="6"
                                              class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition duration-200"
                                              placeholder="Provide a brief summary of your research paper (objectives, methodology, findings, conclusions)..."
                                              required></textarea>
                                    <x-input-error :messages="$errors->get('abstract')" class="mt-2" />
                                </div>

                                <!-- Research Members -->
                                <div>
                                    <x-input-label for="members" :value="__('Research Members')" />
                                    <textarea id="members" name="members" rows="3"
                                              class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition duration-200"
                                              placeholder="Enter member names separated by commas&#10;Example: Juan Dela Cruz, Maria Santos, Pedro Reyes"></textarea>
                                    <x-input-error :messages="$errors->get('members')" class="mt-2" />
                                    <p class="text-sm text-gray-500 mt-2 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                        Separate multiple members with commas
                                    </p>
                                </div>

                                <!-- SMART TAG SELECTOR -->
                                <x-smart-tag-selector />

                                <!-- Research Year -->
                                <div>
                                    <x-input-label for="research_year" :value="__('Research Year')" />
                                    <select id="research_year" name="research_year" required
                                            class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition duration-200">
                                        <option value="">Select Year</option>
                                        @for($year = now()->year; $year >= 2000; $year--)
                                            <option value="{{ $year }}" {{ $year == now()->year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                    <x-input-error :messages="$errors->get('research_year')" class="mt-2" />
                                </div>

                                <!-- Research Adviser -->
                                <div>
                                    <x-input-label for="adviser_id" :value="__('Teacher Adviser')" />
                                    <select id="adviser_id" name="adviser_id" required
                                            class="block mt-2 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition duration-200">
                                        <option value="">Select Your Teacher Adviser</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" {{ old('adviser_id') == $teacher->id ? 'selected' : '' }}> 
                                                {{ $teacher->name }}
                                                @if($teacher->email)
                                                    - {{ $teacher->email }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('adviser_id')" class="mt-2" />
                                </div>

                                <!-- RESEARCH CHAPTERS -->
                                <div class="space-y-8 pt-6 border-t border-gray-200">
                                    <h3 class="text-xl font-semibold text-gray-900">Research Chapters</h3>
                                    
                                    <!-- Chapter 1: Introduction -->
                                    <div class="section-group">
                                        <x-input-label for="chapter1" :value="__('CHAPTER 1: INTRODUCTION')" />
                                        <div class="editor-container mt-2">
                                            <div id="chapter1-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="chapter1" name="chapter1" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('chapter1')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            Provide background information, research problem, objectives, and significance of the study.
                                        </p>
                                    </div>

                                    <!-- Chapter 2: Methodology -->
                                    <div class="section-group">
                                        <x-input-label for="chapter2" :value="__('CHAPTER 2: METHODOLOGY')" />
                                        <div class="editor-container mt-2">
                                            <div id="chapter2-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="chapter2" name="chapter2" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('chapter2')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            Describe research design, participants, instruments, data collection, and analysis procedures.
                                        </p>
                                    </div>

                                    <!-- Chapter 3: Results -->
                                    <div class="section-group">
                                        <x-input-label for="chapter3" :value="__('CHAPTER 3: RESULTS')" />
                                        <div class="editor-container mt-2">
                                            <div id="chapter3-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="chapter3" name="chapter3" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('chapter3')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            Present your research findings with tables, charts, and statistical analysis.
                                        </p>
                                    </div>

                                    <!-- Chapter 4: Discussion -->
                                    <div class="section-group">
                                        <x-input-label for="chapter4" :value="__('CHAPTER 4: DISCUSSION')" />
                                        <div class="editor-container mt-2">
                                            <div id="chapter4-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="chapter4" name="chapter4" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('chapter4')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            Interpret results, compare with existing literature, and explain implications.
                                        </p>
                                    </div>

                                    <!-- Chapter 5: Conclusion -->
                                    <div class="section-group">
                                        <x-input-label for="chapter5" :value="__('CHAPTER 5: CONCLUSION')" />
                                        <div class="editor-container mt-2">
                                            <div id="chapter5-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="chapter5" name="chapter5" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('chapter5')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            Summarize main findings, limitations, and recommendations for future research.
                                        </p>
                                    </div>

                                    <!-- References -->
                                    <div class="section-group">
                                        <x-input-label for="references" :value="__('REFERENCES')" />
                                        <div class="editor-container mt-2">
                                            <div id="references-editor" class="border border-gray-300 rounded-md min-h-48"></div>
                                            <textarea id="references" name="references" style="display: none;"></textarea>
                                        </div>
                                        <x-input-error :messages="$errors->get('references')" class="mt-2" />
                                        <p class="text-sm text-gray-500 mt-2">
                                            List all sources cited in your research using proper citation format (APA, MLA, etc.).
                                        </p>
                                    </div>
                                </div>

                                <!-- Overall Word Counter -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Total Word Count: <span id="totalWordCount">0</span></span>
                                        <span class="text-sm text-gray-600">Total Character Count: <span id="totalCharCount">0</span></span>
                                    </div>
                                    <div class="mt-2 grid grid-cols-2 md:grid-cols-6 gap-2 text-xs">
                                        <div>Ch1: <span id="chapter1WordCount">0</span></div>
                                        <div>Ch2: <span id="chapter2WordCount">0</span></div>
                                        <div>Ch3: <span id="chapter3WordCount">0</span></div>
                                        <div>Ch4: <span id="chapter4WordCount">0</span></div>
                                        <div>Ch5: <span id="chapter5WordCount">0</span></div>
                                        <div>Ref: <span id="referencesWordCount">0</span></div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex items-center justify-end pt-6">
                                    <a href="{{ route('dashboard') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200 font-medium mr-4">
                                        Cancel
                                    </a>
                                    <x-primary-button class="bg-blue-600 hover:bg-blue-700 px-6 py-3" id="submitBtn">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        {{ __('Generate Research Paper') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            Structured Research Guidelines
                        </h3>
                        <ul class="text-blue-800 space-y-2 text-sm">
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Each section has its own rich text editor with formatting tools
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Follow the standard research paper structure for better organization
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Use tables, images, and lists appropriately in each section
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                A professional PDF with all sections will be automatically generated
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="lg:hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden" id="sidebar-overlay"></div>

    <!-- Quill.js CDN -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0/image-resize.min.js"></script>

    <style>
        .ql-editor [style*="text-align: center"] {
        text-align: center !important;
        }
        .ql-editor [style*="text-align: center"] img {
            display: block;
            margin: 0 auto;
        }

        .editor-container {
            position: relative;
        }
        .ql-editor {
            min-height: 200px;
            font-size: 14px;
            line-height: 1.6;
        }
        .ql-toolbar.ql-snow {
            border-top: 1px solid #ccc;
            border-left: 1px solid #ccc;
            border-right: 1px solid #ccc;
            border-bottom: none;
        }
        .ql-container.ql-snow {
            border: 1px solid #ccc;
            border-top: none;
            border-radius: 0 0 0.375rem 0.375rem;
        }
        .section-group {
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            background: #f9fafb;
        }
        .section-group:hover {
            background: #f3f4f6;
        }
    </style>

    <!-- Add these CDN links BEFORE your script -->
<script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0/image-resize.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sections = [
            { id: 'chapter1', editor: null, wordCount: 0, charCount: 0 },
            { id: 'chapter2', editor: null, wordCount: 0, charCount: 0 },
            { id: 'chapter3', editor: null, wordCount: 0, charCount: 0 },
            { id: 'chapter4', editor: null, wordCount: 0, charCount: 0 },
            { id: 'chapter5', editor: null, wordCount: 0, charCount: 0 },
            { id: 'references', editor: null, wordCount: 0, charCount: 0 }
        ];

        // SIMPLE image handler
        function setupImageHandler(quill) {
            const toolbar = quill.getModule('toolbar');
            toolbar.addHandler('image', function() {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.click();
                
                input.onchange = function() {
                    const file = input.files[0];
                    if (!file) return;
                    
                    // REDUCED to 2MB for resize safety
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Image size too large. Please use images smaller than 2MB for better editing.');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const range = quill.getSelection();
                        quill.insertEmbed(range.index, 'image', e.target.result);
                    };
                    reader.readAsDataURL(file);
                };
            });
        }

        // Initialize editors WITH resize but SMALLER images
        sections.forEach(section => {
            const editorElement = document.getElementById(`${section.id}-editor`);
            const textareaElement = document.getElementById(section.id);

            section.editor = new Quill(editorElement, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image'],
                        [{ 'align': [] }],
                        ['clean']
                    ],
                    // ADD THIS BACK but with smaller images
                    imageResize: {
                        displaySize: true
                    }
                },
                placeholder: `Write your ${section.id} section here...`
            });

            setupImageHandler(section.editor);

            section.editor.on('text-change', function() {
                const content = section.editor.root.innerHTML;
                textareaElement.value = content;
                
                const text = section.editor.getText().trim();
                section.wordCount = text ? text.split(/\s+/).length : 0;
                section.charCount = text.length;
                
                updateSectionWordCount(section.id, section.wordCount, section.charCount);
                updateTotalCounts();
            });

            const text = section.editor.getText().trim();
            section.wordCount = text ? text.split(/\s+/).length : 0;
            section.charCount = text.length;
            updateSectionWordCount(section.id, section.wordCount, section.charCount);
        });

        // Update section-specific word count display
        function updateSectionWordCount(sectionId, wordCount, charCount) {
            const element = document.getElementById(`${sectionId}WordCount`);
            if (element) {
                element.textContent = wordCount;
            }
        }

        // Update total counts
        function updateTotalCounts() {
            const totalWords = sections.reduce((sum, section) => sum + section.wordCount, 0);
            const totalChars = sections.reduce((sum, section) => sum + section.charCount, 0);
            
            document.getElementById('totalWordCount').textContent = totalWords;
            document.getElementById('totalCharCount').textContent = totalChars;
        }

        // Form validation
        document.getElementById('researchForm').addEventListener('submit', function(e) {
            let hasErrors = false;
            const minWords = 50;

            sections.forEach(section => {
                if (section.wordCount < minWords) {
                    hasErrors = true;
                    const sectionName = section.id.charAt(0).toUpperCase() + section.id.slice(1);
                    alert(`Please write at least ${minWords} words in the ${sectionName} section. Current: ${section.wordCount} words.`);
                }
            });

            const title = document.getElementById('title').value.trim();
            if (!title) {
                hasErrors = true;
                alert('Please provide a research title.');
            }

            if (hasErrors) {
                e.preventDefault();
                return false;
            }

            sections.forEach(section => {
                document.getElementById(section.id).value = section.editor.root.innerHTML;
            });

            return true;
        });

        updateTotalCounts();

        // Mobile menu code remains same
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.style.overflow = !sidebar.classList.contains('-translate-x-full') ? 'hidden' : '';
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
    });
</script>
</x-app-layout>