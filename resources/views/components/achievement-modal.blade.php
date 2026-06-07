<!-- Achievement Management Modal -->
<div id="achievementModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center" style="display: none;">
    <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Manage Achievements</h2>
            <button onclick="closeAchievementModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>

        <!-- Content -->
        <div class="p-6">
            <!-- Add New Achievement Form -->
            <div class="mb-8 p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg border border-blue-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Achievement</h3>
                <form id="achievementForm" onsubmit="submitAchievement(event)" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                            <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., RSTF Finalist">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color *</label>
                            <select name="color" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select color</option>
                                <option value="blue">Blue</option>
                                <option value="green">Green</option>
                                <option value="purple">Purple</option>
                                <option value="gold">Gold</option>
                                <option value="red">Red</option>
                                <option value="pink">Pink</option>
                                <option value="indigo">Indigo</option>
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="icon" value="trophy">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Award Type</label>
                            <select name="award_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select type</option>
                                <option value="recognition">Recognition</option>
                                <option value="scholarship">Scholarship</option>
                                <option value="competition">Competition</option>
                                <option value="publication">Publication</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Organization</label>
                            <input type="text" name="organization" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., RSTF">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Brief description of the achievement"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Award Type</label>
                            <select name="award_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select type</option>
                                <option value="recognition">Recognition</option>
                                <option value="scholarship">Scholarship</option>
                                <option value="competition">Competition</option>
                                <option value="publication">Publication</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Awarded Date</label>
                            <input type="date" name="awarded_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Additional notes"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Add Achievement
                    </button>
                </form>
            </div>

            <!-- Achievements List -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Current Achievements</h3>
                <div id="achievementsList" class="space-y-3">
                    <p class="text-gray-500 text-center py-8">Loading achievements...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentResearchId = null;

function selectIcon(icon, button) {
    // Set the hidden input value
    document.getElementById('iconInput').value = icon;
    
    // Remove active state from all icon buttons
    document.querySelectorAll('.icon-btn').forEach(btn => {
        btn.classList.remove('border-blue-500', 'bg-blue-50');
        btn.classList.add('border-gray-300');
    });
    
    // Add active state to clicked button
    button.classList.remove('border-gray-300');
    button.classList.add('border-blue-500', 'bg-blue-50');
}

function openAchievementModal(researchId) {
    currentResearchId = researchId;
    document.getElementById('achievementModal').style.display = 'flex';
    loadAchievements();
}

function closeAchievementModal() {
    document.getElementById('achievementModal').style.display = 'none';
    document.getElementById('achievementForm').reset();
}

function submitAchievement(event) {
    event.preventDefault();

    const formData = new FormData(document.getElementById('achievementForm'));
    const data = Object.fromEntries(formData);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const url = `/api/research/${currentResearchId}/achievements`;
    
    console.log('Submitting achievement:', {
        url,
        data,
        csrfToken,
        currentResearchId
    });

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        const contentType = response.headers.get('content-type');
        console.log('Response status:', response.status, 'Content-Type:', contentType);
        
        if (contentType?.includes('application/json')) {
            return response.json().then(json => ({
                status: response.status,
                json: json,
                ok: response.ok
            }));
        } else {
            return response.text().then(text => {
                console.error('HTML Response:', text.substring(0, 200));
                return {
                    status: response.status,
                    error: 'Server returned non-JSON response',
                    ok: response.ok
                };
            });
        }
    })
    .then(result => {
        if (!result.ok) {
            let errorMsg = result.json?.error || result.error || 'Unknown error';
            if (result.json?.messages) {
                errorMsg += '\n' + Object.entries(result.json.messages)
                    .map(([field, msgs]) => `${field}: ${msgs.join(', ')}`)
                    .join('\n');
            }
            throw new Error(errorMsg);
        }
        document.getElementById('achievementForm').reset();
        loadAchievements();
        alert('Achievement added successfully!');
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding achievement: ' + error.message);
    });
}

function toggleAchievementDetails(achievementId) {
    const details = document.getElementById(`details-${achievementId}`);
    const chevron = document.getElementById(`chevron-${achievementId}`);
    
    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
        chevron.style.transform = 'rotate(180deg)';
    } else {
        details.classList.add('hidden');
        chevron.style.transform = 'rotate(0deg)';
    }
}

function loadAchievements() {
    fetch(`/api/research/${currentResearchId}/achievements`)
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('achievementsList');
            
            if (!data.achievements || data.achievements.length === 0) {
                list.innerHTML = '<p class="text-gray-500 text-center py-8">No achievements yet</p>';
                return;
            }

            list.innerHTML = data.achievements.map(achievement => `
                <div class="border border-gray-200 rounded-lg hover:shadow-md transition overflow-hidden">
                    <!-- Badge Display (Always Visible) -->
                    <div class="p-4 bg-white">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 inline-flex items-center justify-center">${getIcon(achievement.icon)}</div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">${achievement.title}</h4>
                                    ${achievement.awarded_date ? `<p class="text-xs text-gray-600">Awarded: ${new Date(achievement.awarded_date).toLocaleDateString()}</p>` : ''}
                                </div>
                            </div>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap ${getColorClass(achievement.color)}">${achievement.color.charAt(0).toUpperCase() + achievement.color.slice(1)}</span>
                        </div>
                        
                        <!-- Collapsible Details Toggle -->
                        <div class="mt-3 flex justify-between items-center">
                            <button onclick="toggleAchievementDetails(${achievement.id})" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                <span>View Details</span>
                                <svg id="chevron-${achievement.id}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                            </button>
                            <div class="flex gap-2">
                                <button onclick="editAchievement(${achievement.id})" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <button onclick="deleteAchievement(${achievement.id})" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Information (Collapsible) -->
                    <div id="details-${achievement.id}" class="hidden bg-gray-50 border-t border-gray-200 px-4 py-3">
                        <div class="space-y-2 text-sm">
                            ${achievement.organization ? `
                                <div>
                                    <span class="font-medium text-gray-700">Organization:</span>
                                    <p class="text-gray-600">${achievement.organization}</p>
                                </div>
                            ` : ''}
                            
                            ${achievement.award_type ? `
                                <div>
                                    <span class="font-medium text-gray-700">Award Type:</span>
                                    <p class="text-gray-600">${achievement.award_type.charAt(0).toUpperCase() + achievement.award_type.slice(1)}</p>
                                </div>
                            ` : ''}
                            
                            ${achievement.description ? `
                                <div>
                                    <span class="font-medium text-gray-700">Description:</span>
                                    <p class="text-gray-600">${achievement.description}</p>
                                </div>
                            ` : ''}
                            
                            ${achievement.notes ? `
                                <div>
                                    <span class="font-medium text-gray-700">Notes:</span>
                                    <p class="text-gray-600">${achievement.notes}</p>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading achievements:', error);
            document.getElementById('achievementsList').innerHTML = '<p class="text-red-500">Error loading achievements</p>';
        });
}

function editAchievement(achievementId) {
    // Implementation for editing - for now, show delete and re-add
    alert('Edit feature coming soon. You can delete and re-add this achievement.');
}

function deleteAchievement(achievementId) {
    if (!confirm('Are you sure you want to delete this achievement?')) return;

    fetch(`/api/achievements/${achievementId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Failed to delete achievement');
        loadAchievements();
        alert('Achievement deleted successfully!');
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting achievement: ' + error.message);
    });
}

function getIcon(icon) {
    const icons = {
        'star': '<svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"><\/path><\/svg>',
        'trophy': '<svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4a1 1 0 011-1h6a1 1 0 011 1v12a1 1 0 11-2 0h-1v4h-2v-4H7a1 1 0 110-2V4z"><\/path><\/svg>',
        'medal': '<svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2H5zm13 6h-1v7a2 2 0 01-2 2H4a2 2 0 01-2-2v-7H1a1 1 0 110-2h1V5a4 4 0 014-4h8a4 4 0 014 4v2h1a1 1 0 110 2z"><\/path><\/svg>',
        'ribbon': '<svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"><\/path><\/svg>',
        'award': '<svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M3 2a1 1 0 000 2h12a1 1 0 100-2H3zm0 4a1 1 0 000 2h12a1 1 0 100-2H3zm0 4a1 1 0 000 2h12a1 1 0 100-2H3zm0 4a1 1 0 000 2h12a1 1 0 100-2H3z"><\/path><\/svg>',
        'crown': '<svg class="w-6 h-6 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2h2a1 1 0 011 1v3a1 1 0 01-1 1h-1v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5H3a1 1 0 01-1-1V7a1 1 0 011-1h2V4zm13 4H4v3h12V8z"><\/path><\/svg>',
        'rocket': '<svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5.951-1.429 5.951 1.429a1 1 0 001.169-1.409l-7-14z"><\/path><\/svg>',
        'flame': '<svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"><\/path><\/svg>'
    };
    return icons[icon] || icons['star'];
}

function getColorClass(color) {
    const colors = {
        'blue': 'bg-blue-100 text-blue-800',
        'green': 'bg-green-100 text-green-800',
        'purple': 'bg-purple-100 text-purple-800',
        'gold': 'bg-yellow-100 text-yellow-800',
        'red': 'bg-red-100 text-red-800',
        'pink': 'bg-pink-100 text-pink-800',
        'indigo': 'bg-indigo-100 text-indigo-800'
    };
    return colors[color] || 'bg-gray-100 text-gray-800';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('achievementModal');
    if (event.target === modal) {
        closeAchievementModal();
    }
});
</script>
