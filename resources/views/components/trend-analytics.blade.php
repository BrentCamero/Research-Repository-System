<!-- Trend Analytics Component -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h3 class="text-2xl font-bold text-gray-900 mb-6">Research Trends & Analytics</h3>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Weekly Trends -->
        <div>
            <h4 class="font-semibold text-gray-900 mb-4">📈 This Week's Top Topics</h4>
            <div id="weeklyTrends" class="space-y-3">
                <div class="animate-pulse space-y-2">
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                </div>
            </div>
        </div>

        <!-- Semester Trends -->
        <div>
            <h4 class="font-semibold text-gray-900 mb-4">📚 This Semester's Trends</h4>
            <div id="semesterTrends" class="space-y-3">
                <div class="animate-pulse space-y-2">
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                    <div class="h-8 bg-gray-200 rounded"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Opportunity Areas -->
    <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
        <h4 class="font-semibold text-green-900 mb-3">✨ Under-Researched Opportunity Areas</h4>
        <div id="opportunities" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <div class="animate-pulse space-y-2">
                <div class="h-12 bg-gray-200 rounded"></div>
            </div>
        </div>
    </div>

    <!-- Saturation Warning -->
    <div id="saturationWarning" class="mt-6 hidden p-4 bg-red-50 rounded-lg border border-red-200">
        <h4 class="font-semibold text-red-900 mb-3 flex items-center gap-2"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg> Saturated Combinations</h4>
        <p class="text-sm text-red-800 mb-3">These tag combinations have reached saturation. Consider guiding students toward alternatives:</p>
        <div id="saturatedCombos" class="space-y-2">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    async function loadTrends() {
        try {
            const response = await fetch('/api/analytics/trends', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            displayTrends(data);
        } catch (error) {
            console.error('Error loading trends:', error);
        }
    }

    function displayTrends(data) {
        // Display weekly trends
        const weeklyTrends = document.getElementById('weeklyTrends');
        weeklyTrends.innerHTML = (data.weekly_trends || []).map((trend, idx) => `
            <div class="flex items-center p-3 bg-blue-50 rounded-lg border border-blue-200">
                <span class="text-2xl font-bold text-blue-600 mr-3">${idx + 1}</span>
                <div class="flex-1">
                    <p class="font-medium text-gray-900">${trend.combination}</p>
                    <p class="text-xs text-gray-600">${trend.count} submissions this week</p>
                </div>
                <span class="text-lg font-bold text-blue-600">${trend.count}</span>
            </div>
        `).join('');

        // Display semester trends
        const semesterTrends = document.getElementById('semesterTrends');
        semesterTrends.innerHTML = (data.semester_trends || []).map((trend, idx) => `
            <div class="flex items-center p-3 bg-purple-50 rounded-lg border border-purple-200">
                <span class="text-2xl font-bold text-purple-600 mr-3">${idx + 1}</span>
                <div class="flex-1">
                    <p class="font-medium text-gray-900">${trend.combination}</p>
                    <p class="text-xs text-gray-600">${trend.count} submissions this semester</p>
                </div>
                <span class="text-lg font-bold text-purple-600">${trend.count}</span>
            </div>
        `).join('');

        // Display opportunities
        const opportunities = document.getElementById('opportunities');
        opportunities.innerHTML = (data.opportunities || []).map(opp => `
            <div class="p-3 bg-white border border-green-200 rounded-lg">
                <p class="font-medium text-green-900">${opp.combination}</p>
                <p class="text-xs text-green-700">0 papers - Encourage students!</p>
            </div>
        `).join('');

        // Display saturated combinations
        if (data.saturated_combinations && data.saturated_combinations.length > 0) {
            document.getElementById('saturationWarning').classList.remove('hidden');
            const saturatedCombos = document.getElementById('saturatedCombos');
            saturatedCombos.innerHTML = data.saturated_combinations.map(combo => `
                <div class="p-3 bg-white border border-red-300 rounded-lg">
                    <p class="font-medium text-gray-900">${combo.combination}</p>
                    <p class="text-xs text-red-700">${combo.count} papers - Consider freezing</p>
                </div>
            `).join('');
        }
    }

    loadTrends();
});
</script>
