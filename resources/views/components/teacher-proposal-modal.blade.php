<!-- Teacher Proposal Details Modal -->
<div id="proposalDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 my-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex items-center justify-between sticky top-0">
            <div>
                <h2 class="text-2xl font-bold text-white">Proposal Review</h2>
                <p id="proposalStudentName" class="text-blue-100 text-sm mt-1"></p>
            </div>
            <button onclick="closeProposalModal()" class="text-white hover:bg-blue-600 p-2 rounded-lg transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div class="px-6 py-6 space-y-6 max-h-[70vh] overflow-y-auto">
            
            <!-- Similarity Check Results Section -->
            <div id="proposalSimilarityContent"></div>

        </div>

        <!-- Footer with Action Buttons -->
        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex gap-3 justify-end sticky bottom-0">
            <button onclick="closeProposalModal()" type="button" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                </svg>
                Close
            </button>
            <button onclick="approveProposalFromModal()" type="button" id="modalApproveBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
                Approve Proposal
            </button>
            <button onclick="requestRevisionFromModal()" type="button" id="modalRevisionBtn" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                </svg>
                Request Revision
            </button>
        </div>
    </div>
    </div>
</div>

<script>
let currentProposalResearchId = null;

async function openProposalDetailsModal(researchId, studentName) {
    currentProposalResearchId = researchId;
    
    // Set student name
    document.getElementById('proposalStudentName').textContent = `by ${studentName}`;
    
    // Show loading state
    document.getElementById('proposalSimilarityContent').innerHTML = `
        <div class="flex items-center justify-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <span class="ml-4 text-gray-600">Analyzing proposal...</span>
        </div>
    `;
    
    document.getElementById('proposalDetailsModal').classList.remove('hidden');
    
    try {
        const response = await fetch(`/api/research/${researchId}/similarity-check`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        if (!response.ok) throw new Error('Failed to load proposal analysis');
        
        const data = await response.json();
        displayProposalSimilarityResults(data);
        
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('proposalSimilarityContent').innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-700">
                <p class="font-semibold">Error loading proposal analysis</p>
                <p class="text-sm">Please try again or refresh the page</p>
            </div>
        `;
    }
}

function closeProposalModal() {
    document.getElementById('proposalDetailsModal').classList.add('hidden');
    currentProposalResearchId = null;
}

function displayProposalSimilarityResults(data) {
    // Store tag IDs for the "View Papers" button
    if (data.selected_tag_ids && Array.isArray(data.selected_tag_ids)) {
        currentTagIds = data.selected_tag_ids;
    } else if (data.tags && data.tags.selected_tags && Array.isArray(data.tags.selected_tags)) {
        currentTagIds = data.tags.selected_tags.map(tag => tag.id || tag);
    } else {
        currentTagIds = [];
    }
    
    const content = `
        <!-- Essential Information Only (Tags-based assessment) -->
        <div class="space-y-6">
            <!-- Title Section -->
            <div class="bg-blue-50 border-l-4 border-blue-600 rounded-lg p-5">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Research Title</h3>
                <p class="text-gray-800 italic text-base">"${data.title}"</p>
            </div>

            <!-- Abstract Section -->
            <div class="bg-white border border-gray-200 rounded-lg p-5">
                <h3 class="text-lg font-bold text-gray-900 mb-3">Abstract</h3>
                <p class="text-gray-700 leading-relaxed text-sm">${data.abstract || 'No abstract provided'}</p>
            </div>

            <!-- Tags Section -->
            <div class="bg-white border border-gray-200 rounded-lg p-5">
                <h3 class="text-lg font-bold text-gray-900 mb-3">Research Tags</h3>
                ${data.tags && Array.isArray(data.tags) && data.tags.length > 0 ? `
                    <div class="flex flex-wrap gap-2">
                        ${data.tags.map(tag => {
                            const tagName = typeof tag === 'string' ? tag : tag.name;
                            return `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">#${tagName}</span>`;
                        }).join('')}
                    </div>
                ` : `
                    <p class="text-gray-500 text-sm italic">No tags selected</p>
                `}
            </div>

            <!-- Tag Combination Analysis -->
            <div class="bg-white border border-gray-200 rounded-lg p-5">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tag Combination Check</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 border border-gray-200">
                        <div>
                            <span class="text-gray-700 font-medium">Papers with this exact tag combination:</span>
                            <p class="text-xs text-gray-600 mt-2">${data.combination_papers && data.combination_papers > 0 
                                ? 'This combination of tags is used in ' + data.combination_papers + ' existing research paper' + (data.combination_papers !== 1 ? 's' : '')
                                : 'This is a unique combination of tags'}
                            </p>
                        </div>
                        <span class="font-bold text-lg ${data.combination_papers && data.combination_papers > 0 ? 'text-yellow-600' : 'text-green-600'}">
                            ${data.combination_papers || 0} paper${data.combination_papers !== 1 ? 's' : ''}
                        </span>
                    </div>
                    
                    <!-- View Papers Button -->
                    ${data.tag_stats && data.tag_stats.length > 0 && (data.tag_stats[0].count || 0) > 0 ? `
                    <div class="pt-2">
                        <button type="button" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-2 hover:underline" onclick="toggleTagCombinationPapers(event)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            View Papers
                        </button>
                    </div>
                    <div id="tagCombinationPapersContainer" class="hidden pt-2 border-t border-gray-300">
                        <div id="tagCombinationPapersList" class="space-y-2">
                            <p class="text-sm text-gray-600">Loading papers...</p>
                        </div>
                    </div>
                    ` : ''}
                </div>
            </div>

            <!-- Overall Risk Assessment -->
            <div class="bg-white border border-gray-200 rounded-lg p-5">
                <h3 class="text-lg font-bold text-gray-900 mb-3">Risk Assessment</h3>
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-4 py-2 rounded-full font-bold text-white ${
                        data.overall_risk === 'HIGH' ? 'bg-red-600' :
                        data.overall_risk === 'MEDIUM' ? 'bg-yellow-600' :
                        'bg-green-600'
                    }">
                        ${(data.overall_risk || 'LOW').toUpperCase()} RISK
                    </span>
                    <p class="text-gray-600">${data.overall_risk_message || 'Proceed with review'}</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('proposalSimilarityContent').innerHTML = content;
}

function approveProposalFromModal() {
    if (!currentProposalResearchId) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/teacher/research/proposal/${currentProposalResearchId}/approve`;
    form.innerHTML = `
        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function requestRevisionFromModal() {
    if (!currentProposalResearchId) return;
    const researchTitle = document.getElementById('proposalStudentName')?.textContent || 'Proposal';
    requestProposalRevision(currentProposalResearchId, researchTitle);
    closeProposalModal();
}

// Toggle and fetch papers with tag combination
let currentTagIds = [];
async function toggleTagCombinationPapers(event) {
    event.preventDefault();
    const container = document.getElementById('tagCombinationPapersContainer');
    
    if (container.classList.contains('hidden')) {
        container.classList.remove('hidden');
        
        // Fetch papers if not already loaded
        const papersList = document.getElementById('tagCombinationPapersList');
        if (papersList.textContent.includes('Loading')) {
            await fetchTagCombinationPapers();
        }
    } else {
        container.classList.add('hidden');
    }
}

async function fetchTagCombinationPapers() {
    try {
        const papersList = document.getElementById('tagCombinationPapersList');
        
        if (!currentTagIds || currentTagIds.length === 0) {
            papersList.innerHTML = '<p class="text-red-600 text-sm">No tag IDs available</p>';
            return;
        }

        const response = await fetch(`/api/research/tags/combination?tag_ids=${JSON.stringify(currentTagIds)}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (!response.ok) throw new Error('Failed to fetch papers');
        
        const data = await response.json();
        
        if (!data.papers || data.papers.length === 0) {
            papersList.innerHTML = '<p class="text-gray-600 text-sm italic">No papers found with this tag combination</p>';
            return;
        }

        const papersHtml = data.papers
            .filter(paper => paper.status === 'pending' || paper.status === 'approved')
            .map(paper => {
            const statusColors = {
                'approved': 'bg-green-100 text-green-800',
                'pending': 'bg-yellow-100 text-yellow-800',
                'rejected': 'bg-red-100 text-red-800'
            };
            const statusColor = statusColors[paper.status] || 'bg-gray-100 text-gray-800';
            
            return `
                <div class="border border-gray-200 rounded-lg p-3 bg-white hover:bg-gray-50 transition-colors">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1 pr-3">
                            <p class="font-semibold text-gray-900 text-sm">${paper.title}</p>
                            <p class="text-xs text-gray-600 mt-1">by ${paper.student}</p>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded whitespace-nowrap ${statusColor}">
                            ${paper.status.charAt(0).toUpperCase() + paper.status.slice(1)}
                        </span>
                    </div>
                    <p class="text-xs text-gray-700 italic mb-2">"${paper.abstract}"</p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>${paper.created_at}</span>
                        <div class="flex flex-wrap gap-1">
                            ${paper.tags.map(tag => `<span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded">#${tag}</span>`).join('')}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        if (papersHtml === '') {
            papersList.innerHTML = '<p class="text-gray-600 text-sm italic">No pending or approved papers found with this tag combination</p>';
            return;
        }
        
        papersList.innerHTML = papersHtml;
    } catch (error) {
        console.error('Error fetching papers:', error);
        document.getElementById('tagCombinationPapersList').innerHTML = 
            '<p class="text-red-600 text-sm">Error loading papers. Please try again.</p>';
    }
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('proposalDetailsModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeProposalModal();
        }
    });
});
</script>
