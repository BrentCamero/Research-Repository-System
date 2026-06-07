<!-- Topic Heat Map Component -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h3 class="text-2xl font-bold text-gray-900 mb-6">🔥 Topic Heat Map</h3>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Strand Heat Map -->
        <div>
            <h4 class="font-semibold text-gray-900 mb-4">Academic Strands Activity</h4>
            <div id="strandHeatmap" class="space-y-3">
                <div class="animate-pulse space-y-2">
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                </div>
            </div>
        </div>

        <!-- Topic Heat Map -->
        <div>
            <h4 class="font-semibold text-gray-900 mb-4">Research Topics Activity</h4>
            <div id="topicHeatmap" class="space-y-3">
                <div class="animate-pulse space-y-2">
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <p class="text-sm font-semibold text-gray-900 mb-3">Heat Map Legend:</p>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="flex items-center">
                <div class="w-6 h-6 bg-green-400 rounded mr-2"></div>
                <span class="text-sm text-gray-700"><strong>Under-researched:</strong> 0-2 papers</span>
            </div>
            <div class="flex items-center">
                <div class="w-6 h-6 bg-yellow-400 rounded mr-2"></div>
                <span class="text-sm text-gray-700"><strong>Balanced:</strong> 3-5 papers</span>
            </div>
            <div class="flex items-center">
                <div class="w-6 h-6 bg-orange-500 rounded mr-2"></div>
                <span class="text-sm text-gray-700"><strong>Popular:</strong> 6-10 papers</span>
            </div>
            <div class="flex items-center">
                <div class="w-6 h-6 bg-red-600 rounded mr-2"></div>
                <span class="text-sm text-gray-700"><strong>Over-researched:</strong> 10+ papers</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    async function loadHeatmap() {
        try {
            const response = await fetch('/api/tags/heatmap', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            displayHeatmap(data);
        } catch (error) {
            console.error('Error loading heatmap:', error);
        }
    }

    function getHeatColor(count) {
        if (count <= 2) return 'bg-green-400'; // Green - under-researched
        if (count <= 5) return 'bg-yellow-400'; // Yellow - balanced
        if (count <= 10) return 'bg-orange-500'; // Orange - popular
        return 'bg-red-600'; // Red - over-researched
    }

    function displayHeatmap(data) {
        // Display strand heatmap
        const strandHeatmap = document.getElementById('strandHeatmap');
        strandHeatmap.innerHTML = (data.strands || []).map(strand => {
            const color = getHeatColor(strand.count);
            return `
                <div class="flex items-center">
                    <div class="w-32 text-sm font-medium text-gray-700">${strand.name}</div>
                    <div class="flex-1 bg-gray-200 rounded-full h-6 mr-3 overflow-hidden">
                        <div class="${color} h-full" style="width: ${Math.min((strand.count / 15) * 100, 100)}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-900 w-8 text-right">${strand.count}</span>
                </div>
            `;
        }).join('');

        // Display topic heatmap
        const topicHeatmap = document.getElementById('topicHeatmap');
        topicHeatmap.innerHTML = (data.topics || []).map(topic => {
            const color = getHeatColor(topic.count);
            return `
                <div class="flex items-center">
                    <div class="w-32 text-sm font-medium text-gray-700">${topic.name}</div>
                    <div class="flex-1 bg-gray-200 rounded-full h-6 mr-3 overflow-hidden">
                        <div class="${color} h-full" style="width: ${Math.min((topic.count / 15) * 100, 100)}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-900 w-8 text-right">${topic.count}</span>
                </div>
            `;
        }).join('');
    }

    loadHeatmap();
});
</script>
