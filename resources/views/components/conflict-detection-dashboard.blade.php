<!-- Teacher Conflict Detection Dashboard -->
@if(auth()->user()->role === 'teacher')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
            Tag Conflict Alerts
        </h3>
        <button id="refreshConflicts" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 1119.414 5.414 1 1 0 11-1.414-1.414A5.002 5.002 0 005.659 5.1H7a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm5 9a1 1 0 011 1v5a1 1 0 11-2 0v-5a1 1 0 011-1z" clip-rule="evenodd"/></svg>
            Refresh
        </button>
    </div>

    <!-- Conflict Summary -->
    <div id="conflictSummary" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-sm text-gray-600">High Priority Conflicts</p>
            <p id="highPriorityCount" class="text-3xl font-bold text-red-600">0</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <p class="text-sm text-gray-600">Medium Priority Conflicts</p>
            <p id="mediumPriorityCount" class="text-3xl font-bold text-yellow-600">0</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-sm text-gray-600">Total Pending Submissions</p>
            <p id="totalPendingCount" class="text-3xl font-bold text-green-600">0</p>
        </div>
    </div>

    <!-- Conflicts List -->
    <div id="conflictsList" class="space-y-4">
        <div class="animate-pulse">
            <div class="h-20 bg-gray-200 rounded"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const refreshBtn = document.getElementById('refreshConflicts');
    
    async function loadConflicts() {
        try {
            const response = await fetch('/api/tags/conflicts', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            displayConflicts(data);
        } catch (error) {
            console.error('Error loading conflicts:', error);
        }
    }

    function displayConflicts(data) {
        const conflictsList = document.getElementById('conflictsList');
        const highCount = data.conflicts?.filter(c => c.conflict_count >= 3).length || 0;
        const mediumCount = data.conflicts?.filter(c => c.conflict_count >= 1 && c.conflict_count < 3).length || 0;

        document.getElementById('highPriorityCount').textContent = highCount;
        document.getElementById('mediumPriorityCount').textContent = mediumCount;
        document.getElementById('totalPendingCount').textContent = data.total_conflicts || 0;

        if (!data.conflicts || data.conflicts.length === 0) {
            conflictsList.innerHTML = '<div class="p-4 bg-green-50 rounded-lg border border-green-200"><p class="text-green-800 flex items-center gap-2"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> No tag conflicts detected!</p></div>';
            return;
        }

        conflictsList.innerHTML = data.conflicts.map(conflict => {
            const tags = conflict.tags || [];
            let priorityColor = 'bg-green-50';
            let priorityIcon = '<svg class="w-5 h-5 text-green-600 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';

            if (conflict.conflict_count >= 3) {
                priorityColor = 'bg-red-50';
                priorityIcon = '<svg class="w-5 h-5 text-red-600 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';
            } else if (conflict.conflict_count >= 1) {
                priorityColor = 'bg-yellow-50';
                priorityIcon = '<svg class="w-5 h-5 text-yellow-600 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
            }

            return `
                <div class="${priorityColor} border border-gray-300 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900">${priorityIcon} ${conflict.research_title}</p>
                            <p class="text-xs text-gray-600">Submitted: ${new Date(conflict.submitted_at).toLocaleString()}</p>
                        </div>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                            ${conflict.conflict_count} conflicting
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-3">
                        ${tags.map(tagName => `<span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm">#${tagName}</span>`).join('')}
                    </div>
                </div>
            `;
        }).join('');
    }

    refreshBtn.addEventListener('click', loadConflicts);
    loadConflicts();
});
</script>
@endif
