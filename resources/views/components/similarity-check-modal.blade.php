<!-- Similarity Check Modal -->
<div id="similarityModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-lg max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-blue-800 text-white px-6 py-6 border-b">
            <div class="flex items-center gap-3">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h2 class="text-2xl font-bold">Similarity Check Results</h2>
                    <p class="text-blue-100 text-sm mt-1">Analyzing your proposal for duplication</p>
                </div>
            </div>
        </div>

        <!-- Modal Content -->
        <div class="p-6 space-y-6">
            <!-- Loading State -->
            <div id="similarityLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                <p class="mt-4 text-gray-600">Analyzing your research proposal...</p>
            </div>

            <!-- Results State (hidden by default) -->
            <div id="similarityResults" class="hidden space-y-6">
                
                <!-- Title Section (Reference Only) -->
                <div class="bg-blue-50 border-l-4 border-blue-600 rounded-lg p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Research Title</h3>
                    <p id="titleValue" class="text-gray-800 italic text-base"></p>
                </div>

                <!-- Abstract Section (Reference Only) -->
                <div class="bg-white border border-gray-200 rounded-lg p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Abstract</h3>
                    <p id="abstractValue" class="text-gray-700 leading-relaxed text-sm"></p>
                </div>

                <!-- Tag Combination Analysis -->
                <div class="bg-white border border-gray-200 rounded-lg p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Tag Combination Check</h3>
                    <div id="combinationWarning" class="p-4 rounded-lg border-l-4 bg-yellow-100 border-yellow-500 hidden">
                        <div class="flex items-start">
                            <div class="text-2xl mr-3 flex-shrink-0">
                                <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="flex-1">
                                <p id="combinationMessage" class="font-semibold text-yellow-800"></p>
                                <div id="tagStatsInline" class="mt-3 space-y-2"></div>
                                <button type="button" id="viewSimilarPapersBtn" class="mt-3 text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center gap-1 hidden cursor-pointer" style="pointer-events: auto;">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                    View Similar Papers
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Similar Papers List (shown inline after button clicked) -->
                    <div id="similarPapersListInline" class="mt-4 hidden bg-gray-50 rounded-lg p-4 border border-gray-300 space-y-3">
                        <!-- Papers will be inserted here -->
                    </div>
                </div>

                <!-- Overall Risk Assessment -->
                <div id="overallRiskCard" class="bg-white border border-gray-200 rounded-lg p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Risk Assessment</h3>
                    <div class="flex flex-col items-center text-center gap-3">
                        <span id="riskBadge" class="px-6 py-3 rounded-full font-bold text-white text-lg inline-block"></span>
                        <p id="riskMessage" class="text-gray-600 text-sm"></p>
                    </div>
                </div>

            </div>

            <!-- Error State -->
            <div id="similarityError" class="hidden text-center py-8">
                <svg class="w-12 h-12 text-red-500 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p id="errorMessage" class="text-red-600 font-semibold"></p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="sticky bottom-0 bg-gray-50 border-t px-6 py-4 flex items-center justify-end gap-3">
            <button type="button" id="cancelBtn" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
                Cancel
            </button>
            <button type="button" id="changeTagsBtn" class="px-6 py-2 bg-yellow-500 text-white rounded-lg font-semibold hover:bg-yellow-600 transition hidden">
                Change Tags
            </button>
            <button type="button" id="submitAnywayBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition hidden">
                Submit Anyway
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('similarityModal');
    const loading = document.getElementById('similarityLoading');
    const results = document.getElementById('similarityResults');
    const error = document.getElementById('similarityError');
    const cancelBtn = document.getElementById('cancelBtn');
    const changeTagsBtn = document.getElementById('changeTagsBtn');
    const submitAnywayBtn = document.getElementById('submitAnywayBtn');
    const form = document.getElementById('proposalForm');
    
    // Flag to track if we should bypass the similarity check
    let bypassSimilarityCheck = false;

    // Prevent form submission and show modal instead
    if (form) {
        form.addEventListener('submit', function(e) {
            // If bypass flag is set, allow submission
            if (bypassSimilarityCheck) {
                bypassSimilarityCheck = false;
                return;
            }
            
            e.preventDefault();
            
            // Get form data
            const title = document.getElementById('title').value;
            const abstract = document.getElementById('abstract').value;
            const tagIdsInput = document.getElementById('selectedTagIds').value;
            
            if (!tagIdsInput) {
                alert('Please select at least 2 tags');
                return;
            }

            const tagIds = JSON.parse(tagIdsInput);

            // Show modal with loading state
            modal.style.display = 'flex';
            loading.classList.remove('hidden');
            results.classList.add('hidden');
            error.classList.add('hidden');

            // Call similarity check API
            fetch('/api/research/check-similarity', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title: title,
                    abstract: abstract,
                    tag_ids: tagIds
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displaySimilarityResults(data.data);
                } else {
                    displayError(data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                displayError('Failed to check similarity');
            });
        });
    }

    function displaySimilarityResults(data) {
        loading.classList.add('hidden');
        results.classList.remove('hidden');
        error.classList.add('hidden');

        console.log('=== FULL DATA RECEIVED ===', JSON.stringify(data, null, 2));
        console.log('data.tags type:', typeof data.tags);
        console.log('data.tags value:', data.tags);
        console.log('data.tags is array?', Array.isArray(data.tags));
        console.log('data.tags_obj:', data.tags_obj);

        // Title Section (Reference Only)
        document.getElementById('titleValue').textContent = `"${data.title.value}"`;

        // Abstract Section (Reference Only)
        document.getElementById('abstractValue').textContent = data.abstract || 'No abstract provided';

        // Tags Section - Try multiple ways to get tags
        let tagArray = [];
        
        // Try direct array first
        if (Array.isArray(data.tags)) {
            console.log('✓ Tags found as direct array:', data.tags);
            tagArray = data.tags;
        } 
        // Try nested object with tags_obj
        else if (data.tags_obj && data.tags_obj.selected_tags && Array.isArray(data.tags_obj.selected_tags)) {
            console.log('✓ Tags found in tags_obj.selected_tags:', data.tags_obj.selected_tags);
            tagArray = data.tags_obj.selected_tags;
        }
        // Fallback to tags.selected_tags
        else if (data.tags && typeof data.tags === 'object' && data.tags.selected_tags) {
            console.log('✓ Tags found in tags.selected_tags:', data.tags.selected_tags);
            tagArray = data.tags.selected_tags;
        }
        else {
            console.log('✗ NO TAGS FOUND - Checked all paths');
            console.log('  - Is data.tags an array?', Array.isArray(data.tags));
            console.log('  - Data.tags_obj exists?', !!data.tags_obj);
            console.log('  - Data.tags_obj.selected_tags exists?', !!(data.tags_obj && data.tags_obj.selected_tags));
        }
        
        console.log('Final tagArray:', tagArray, 'Length:', tagArray.length);

        // Tag Combination Analysis
        const combinationCount = data.combination_papers || 0;
        const combinationPercentage = data.combination_percentage || 0;
        const tagStats = data.tag_stats || {};

        console.log('Tag Stats:', tagStats);
        console.log('Tag Stats Type:', typeof tagStats);
        console.log('Is Array?', Array.isArray(tagStats));

        // Show warning about tag combination (like smart-tag-selector)
        const combinationWarning = document.getElementById('combinationWarning');
        const combinationMessage = document.getElementById('combinationMessage');
        if (combinationCount > 0) {
            combinationWarning.classList.remove('hidden');
            combinationMessage.textContent = `Note: ${combinationCount} paper${combinationCount !== 1 ? 's' : ''} already use this exact tag combination. View similar papers to check if your research offers new insights.`;
        } else {
            combinationWarning.classList.add('hidden');
        }

        // Show tag stats inline (like smart-tag-selector)
        const tagStatsInline = document.getElementById('tagStatsInline');
        if (combinationCount > 0) {
            let statsHtml = '';
            
            // Handle both array and object formats
            if (Array.isArray(tagStats)) {
                console.log('Tag stats is an array');
                tagStats.forEach((item, index) => {
                    if (typeof item === 'object' && item !== null) {
                        const tagName = item.tag || item.name || `Tag ${index}`;
                        const count = item.count || item.uses || 0;
                        statsHtml += `<div class="flex items-center justify-between text-sm">
                            <span class="font-medium">${tagName}:</span>
                            <span class="text-gray-600">${count} use${count !== 1 ? 's' : ''}</span>
                        </div>`;
                    }
                });
            } else if (typeof tagStats === 'object') {
                console.log('Tag stats is an object');
                for (const [tagName, count] of Object.entries(tagStats)) {
                    statsHtml += `<div class="flex items-center justify-between text-sm">
                        <span class="font-medium">${tagName}:</span>
                        <span class="text-gray-600">${count} use${count !== 1 ? 's' : ''}</span>
                    </div>`;
                }
            }
            
            tagStatsInline.innerHTML = statsHtml;
        }

        // Show View Similar Papers button only if there are similar papers
        const viewSimilarPapersBtn = document.getElementById('viewSimilarPapersBtn');
        if (combinationCount > 0) {
            viewSimilarPapersBtn.classList.remove('hidden');
            // Store tag IDs for later use
            viewSimilarPapersBtn.dataset.tagIds = JSON.stringify(form.querySelector('#selectedTagIds').value ? JSON.parse(form.querySelector('#selectedTagIds').value) : []);
            
            console.log('Button found:', !!viewSimilarPapersBtn);
            console.log('Button classes before:', viewSimilarPapersBtn.className);
            console.log('Setting up click handler for button');
            
            // Attach click event listener to the button using addEventListener instead of onclick
            viewSimilarPapersBtn.removeEventListener('click', handleViewSimilarPapersClick);
            viewSimilarPapersBtn.addEventListener('click', handleViewSimilarPapersClick);
            
            console.log('Click handler attached');
        } else {
            viewSimilarPapersBtn.classList.add('hidden');
        }

        // Overall Risk Assessment
        const riskLevel = (data.overall_risk && data.overall_risk.level ? data.overall_risk.level : 'LOW').toUpperCase();
        const riskColors = {
            'HIGH': 'bg-red-600',
            'MEDIUM': 'bg-yellow-600',
            'LOW': 'bg-green-600'
        };
        
        document.getElementById('riskBadge').className = `px-6 py-3 rounded-full font-bold text-white text-lg inline-block ${riskColors[riskLevel] || 'bg-green-600'}`;
        document.getElementById('riskBadge').textContent = riskLevel + ' RISK';
        document.getElementById('riskMessage').textContent = (data.overall_risk && data.overall_risk.message) || 'Proceed with review';

        // Show buttons
        submitAnywayBtn.classList.remove('hidden');
        if (riskLevel !== 'LOW') {
            changeTagsBtn.classList.remove('hidden');
        } else {
            changeTagsBtn.classList.add('hidden');
        }
    }

    function displayError(message) {
        loading.classList.add('hidden');
        results.classList.add('hidden');
        error.classList.remove('hidden');
        document.getElementById('errorMessage').textContent = message;
    }

    // Cancel button - close modal, allow user to edit form
    cancelBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        // Reset modal for next check
        loading.classList.remove('hidden');
        results.classList.add('hidden');
        error.classList.add('hidden');
    });

    // Change Tags button - close modal, allow user to edit tags
    changeTagsBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        // Reset modal for next check
        loading.classList.remove('hidden');
        results.classList.add('hidden');
        error.classList.add('hidden');
    });

    // Submit Anyway button - set flag and submit the form
    submitAnywayBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        bypassSimilarityCheck = true;
        form.submit();
    });

    // View Similar Papers button event listener is attached in displaySimilarityResults when button is shown
    
    // Handler function for View Similar Papers button
    function handleViewSimilarPapersClick(e) {
        console.log('View Similar Papers clicked!');
        e.preventDefault();
        e.stopPropagation();
        const viewSimilarPapersBtn = document.getElementById('viewSimilarPapersBtn');
        const tagIds = viewSimilarPapersBtn.dataset.tagIds ? JSON.parse(viewSimilarPapersBtn.dataset.tagIds) : [];
        console.log('Tag IDs:', tagIds);
        if (tagIds.length > 0) {
            fetchSimilarPapers(tagIds);
        } else {
            console.log('No tag IDs found');
        }
    }

    // Fetch similar papers by tag combination
    function fetchSimilarPapers(tagIds) {
        console.log('Fetching similar papers for tags:', tagIds);
        const papersList = document.getElementById('similarPapersListInline');
        papersList.innerHTML = '<p class="text-gray-600">Loading similar papers...</p>';
        papersList.classList.remove('hidden');
        
        fetch('/api/research/similar-papers-by-tags', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                tag_ids: tagIds
            })
        })
        .then(response => {
            console.log('Response received, status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                console.log('Success! Papers count:', data.data.length);
                displaySimilarPapersInline(data.data);
            } else {
                console.log('API returned error:', data.message);
                document.getElementById('similarPapersListInline').innerHTML = '<p class="text-gray-600">No papers found with this tag combination</p>';
            }
        })
        .catch(err => {
            console.error('Error fetching similar papers:', err);
            document.getElementById('similarPapersListInline').innerHTML = '<p class="text-red-600">Error loading papers: ' + err.message + '</p>';
        });
    }

    // Display similar papers inline in the modal
    function displaySimilarPapersInline(papers) {
        const papersList = document.getElementById('similarPapersListInline');
        if (papers.length === 0) {
            papersList.innerHTML = '<p class="text-gray-600 text-sm">No papers found with this tag combination</p>';
            papersList.classList.remove('hidden');
            return;
        }

        let papersHtml = '';
        papers.forEach(paper => {
            const author = paper.author ? paper.author.name : 'Unknown Author';
            const year = paper.created_at ? new Date(paper.created_at).getFullYear() : '';
            const tags = paper.tags || [];
            
            let tagsHtml = '';
            if (Array.isArray(tags) && tags.length > 0) {
                tagsHtml = `<div class="flex flex-wrap gap-1 mt-2">
                    ${tags.map(tag => {
                        const tagName = typeof tag === 'string' ? tag : (tag.name || tag);
                        return `<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">#${tagName}</span>`;
                    }).join('')}
                </div>`;
            }

            papersHtml += `
                <div class="bg-white p-3 rounded-lg border border-gray-200">
                    <h5 class="font-semibold text-gray-900">${paper.title || 'Untitled Paper'}</h5>
                    <p class="text-sm text-gray-600">by ${author} ${year ? '(' + year + ')' : ''}</p>
                    ${tagsHtml}
                </div>
            `;
        });

        papersList.innerHTML = papersHtml;
        papersList.classList.remove('hidden');
    }

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>
