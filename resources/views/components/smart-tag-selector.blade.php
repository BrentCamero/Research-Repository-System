<!-- Smart Tag Selection Component -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-lg border border-blue-200 mb-6">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"/></svg> 
        Research Topic Tags
    </h3>
    
    <!-- Instructions -->
    <div class="mb-6 p-4 bg-blue-100 rounded-lg border-l-4 border-blue-500">
        <p class="text-sm text-blue-900">
            <span class="font-semibold flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                How it works:
            </span> 
            Select at least 2 topic tags for your research. You'll get helpful feedback on how popular your topic combination is!
        </p>
    </div>

    <!-- Selected Tags Display -->
    <div id="selectedTagsDisplay" class="mb-6 p-4 bg-white rounded-lg border border-gray-300 min-h-20">
        <p class="text-sm text-gray-600 mb-2"><span class="font-semibold">Your Tags:</span></p>
        <div id="selectedTags" class="flex flex-wrap gap-2">
            <span class="text-xs text-gray-500">No tags selected yet...</span>
        </div>
    </div>

    <!-- Hidden Input to Store Selected Tag IDs -->
    <input type="hidden" id="selectedTagIds" name="tag_ids" value="{{ isset($selectedTagIds) ? json_encode($selectedTagIds) : '' }}">

    <!-- Topic Tags Selection -->
    <div>
        <h4 class="font-semibold text-gray-900 mb-3 text-lg flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" clip-rule="evenodd"/></svg> 
            Select Your Topics (Minimum 2 Required)
        </h4>
        <div id="topicTags" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <div class="animate-pulse">
                <div class="h-10 bg-gray-200 rounded"></div>
            </div>
        </div>
        <p id="topicFeedback" class="text-xs text-gray-600 mt-2"></p>
    </div>

    <!-- Real-Time Feedback Section -->
    <div id="feedbackSection" class="mt-6 hidden">
        <div id="feedbackAlert" class="p-4 rounded-lg border-l-4" style="display: none;">
            <div class="flex items-start">
                <div id="feedbackIcon" class="text-2xl mr-3 flex-shrink-0"></div>
                <div class="flex-1">
                    <p id="feedbackMessage" class="font-semibold"></p>
                    <p id="feedbackDetail" class="text-sm mt-1"></p>
                    
                    <!-- Tag Usage Stats -->
                    <div id="tagStatsDisplay" class="mt-3 space-y-2"></div>
                    
                    <!-- View Similar Papers Button -->
                    <button type="button" id="viewSimilarBtn" class="mt-3 text-blue-600 hover:text-blue-800 text-sm font-medium items-center gap-1 hidden">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                        View Similar Papers
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Papers Display -->
    <div id="similarPapersSection" class="mt-6 hidden">
        <div class="flex items-center justify-between mb-3">
            <h4 class="font-semibold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd"/></svg> 
                Similar Research Papers
            </h4>
            <button type="button" id="closeSimilarPapersBtn" class="text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                Close
            </button>
        </div>
        <div id="similarPapersList" class="bg-gray-50 rounded-lg p-4 border border-gray-300">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<!-- JavaScript for Smart Tag Selection -->
<script>
document.addEventListener('DOMContentLoaded', async function() {
    const topicTagsContainer = document.getElementById('topicTags');
    const selectedTagsDisplay = document.getElementById('selectedTags');
    const selectedTagIdsInput = document.getElementById('selectedTagIds');
    const feedbackSection = document.getElementById('feedbackSection');
    const feedbackAlert = document.getElementById('feedbackAlert');
    const viewSimilarBtn = document.getElementById('viewSimilarBtn');
    const similarPapersSection = document.getElementById('similarPapersSection');

    let selectedTags = [];
    let similarPapersData = [];

    // Load topic tags on page load
    async function loadTags() {
        try {
            const schoolId = document.querySelector('meta[name="user-school-id"]')?.content;
            const endpoint = schoolId 
                ? `/api/tags/category/topic/school?school_id=${schoolId}`
                : '/api/tags/category/topic';
            
            const topics = await fetch(endpoint).then(r => r.json());
            renderTags(topics, topicTagsContainer);
            
            // If tags were pre-selected (editing), re-select them
            const preselectedTags = selectedTagIdsInput.value;
            if (preselectedTags) {
                try {
                    const tagIds = JSON.parse(preselectedTags);
                    tagIds.forEach(tagId => {
                        const checkbox = document.querySelector(`input[data-tag-id="${tagId}"]`);
                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    });
                    // Trigger feedback update
                    updateFeedback();
                } catch (e) {
                    console.error('Error parsing preselected tags:', e);
                }
            }
        } catch (error) {
            console.error('Error loading tags:', error);
            topicTagsContainer.innerHTML = '<p class="text-red-500 text-sm">Error loading tags</p>';
        }
    }

    function renderTags(tags, container) {
        container.innerHTML = '';
        tags.forEach(tag => {
            const label = document.createElement('label');
            label.className = 'flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-purple-50 transition-colors';
            
            const input = document.createElement('input');
            input.type = 'checkbox';
            input.value = tag.id;
            input.dataset.tagId = tag.id;
            input.dataset.tagName = tag.name;
            // Use school_usage_count if available (per-school), otherwise fallback to approved_usage_count (all schools)
            input.dataset.usageCount = tag.school_usage_count !== undefined ? tag.school_usage_count : (tag.approved_usage_count || tag.usage_count || 0);
            input.className = 'tag-checkbox mr-3 w-4 h-4 text-purple-600';
            input.addEventListener('change', updateFeedback);

            const tagInfo = document.createElement('span');
            tagInfo.className = 'flex-1';
            const countDisplay = tag.school_usage_count !== undefined ? tag.school_usage_count : (tag.approved_usage_count || tag.usage_count || 0);
            tagInfo.innerHTML = `
                <span class="block font-medium text-gray-900">${tag.name}</span>
                <span class="text-xs text-gray-600">${countDisplay} papers</span>
            `;

            label.appendChild(input);
            label.appendChild(tagInfo);
            container.appendChild(label);
        });
    }

    async function updateFeedback() {
        // Gather selected tags
        const checkboxes = document.querySelectorAll('.tag-checkbox:checked');
        selectedTags = [];
        const tagIds = [];
        const tagNames = [];

        checkboxes.forEach(cb => {
            selectedTags.push({
                id: cb.dataset.tagId,
                name: cb.dataset.tagName,
                usageCount: cb.dataset.usageCount
            });
            tagIds.push(parseInt(cb.dataset.tagId));
            tagNames.push(cb.dataset.tagName);
        });

        // Update selected tags display
        if (tagIds.length > 0) {
            selectedTagsDisplay.innerHTML = tagNames
                .map(name => `<span class="inline-block bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-medium">#${name}</span>`)
                .join('');
            selectedTagIdsInput.value = JSON.stringify(tagIds);

            // Get gentle warning from server
            try {
                const response = await fetch('/api/tags/student-warning', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ tag_ids: tagIds })
                });

                const warning = await response.json();
                displayGentleWarning(warning, tagNames);
            } catch (error) {
                console.error('Error getting warning:', error);
            }
        } else {
            selectedTagsDisplay.innerHTML = '<span class="text-xs text-gray-500">No tags selected yet...</span>';
            selectedTagIdsInput.value = '';
            feedbackSection.classList.add('hidden');
            similarPapersSection.classList.add('hidden');
        }
    }

    function displayGentleWarning(warning, tagNames) {
        // Handle error case (less than 2 tags)
        if (!warning.canProceed) {
            feedbackSection.classList.remove('hidden');
            feedbackAlert.style.display = 'block';
            feedbackAlert.className = 'p-4 rounded-lg border-l-4 bg-red-100 border-red-500';
            
            document.getElementById('feedbackIcon').innerHTML = '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
            document.getElementById('feedbackMessage').className = 'font-semibold text-red-800';
            document.getElementById('feedbackMessage').textContent = warning.message;
            document.getElementById('feedbackDetail').innerHTML = '';
            document.getElementById('tagStatsDisplay').innerHTML = '';
            viewSimilarBtn.classList.add('hidden');
            return;
        }

        feedbackSection.classList.remove('hidden');
        feedbackAlert.style.display = 'block';

        // Determine color based on type
        const colorMap = {
            'success': { bg: 'bg-green-100', border: 'border-green-500', text: 'text-green-800', icon: '<svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>' },
            'info': { bg: 'bg-blue-100', border: 'border-blue-500', text: 'text-blue-800', icon: '<svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>' },
            'warning': { bg: 'bg-yellow-100', border: 'border-yellow-500', text: 'text-yellow-800', icon: '<svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>' }
        };

        const style = colorMap[warning.type] || colorMap['info'];
        feedbackAlert.className = `p-4 rounded-lg border-l-4 ${style.bg} ${style.border}`;
        
        document.getElementById('feedbackIcon').innerHTML = style.icon;
        document.getElementById('feedbackMessage').className = `font-semibold ${style.text}`;
        document.getElementById('feedbackMessage').textContent = warning.message;
        
        // Display tag usage stats (only show tag names, no counts)
        if (warning.tagStats && warning.tagStats.length > 0) {
            const statsHtml = warning.tagStats.map(stat => {
                return `
                    <div class="text-sm">
                        <span class="font-medium">${stat.name}</span>
                    </div>
                `;
            }).join('');
            document.getElementById('tagStatsDisplay').innerHTML = statsHtml;
        }

        // Store similar papers data and show button if available
        similarPapersData = warning.similarPapers || [];
        if (similarPapersData.length > 0) {
            viewSimilarBtn.classList.remove('hidden');
            viewSimilarBtn.classList.add('flex');
        } else {
            viewSimilarBtn.classList.add('hidden');
            viewSimilarBtn.classList.remove('flex');
        }
    }

    // View similar papers button click
    viewSimilarBtn.addEventListener('click', function() {
        if (similarPapersData.length === 0) return;

        similarPapersSection.classList.remove('hidden');
        
        const papersHtml = similarPapersData.map(paper => {
            const tagsHtml = paper.tags && paper.tags.length > 0 ? 
                `<div class="flex flex-wrap gap-1 mt-2">
                    ${paper.tags.map(tag => `<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">#${tag}</span>`).join('')}
                </div>` : '';
            
            return `
                <div class="bg-white p-3 rounded-lg border border-gray-200 mb-2">
                    <h5 class="font-semibold text-gray-900">${paper.title}</h5>
                    <p class="text-sm text-gray-600">by ${paper.author} (${paper.year})</p>
                    ${tagsHtml}
                </div>
            `;
        }).join('');
        
        document.getElementById('similarPapersList').innerHTML = papersHtml;
    });

    // Close similar papers section
    const closeSimilarPapersBtn = document.getElementById('closeSimilarPapersBtn');
    if (closeSimilarPapersBtn) {
        closeSimilarPapersBtn.addEventListener('click', function() {
            similarPapersSection.classList.add('hidden');
        });
    }

    // Load tags on page load
    loadTags();
});
</script>
