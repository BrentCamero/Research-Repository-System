<!-- Achievement Badges Component -->
<!-- Display achievements with badges -->
@if(isset($achievements) && $achievements && $achievements->count() > 0)
    <div class="mt-3 flex flex-wrap gap-2">
        @foreach($achievements as $achievement)
            <div class="group relative inline-block" title="{{ $achievement->title }}">
                <span class="inline-block text-xl cursor-pointer hover:scale-110 transition transform duration-200">
                    {{ App\Models\ResearchAchievement::getIconEmoji($achievement->icon) }}
                </span>
                <!-- Tooltip on hover -->
                <div class="hidden group-hover:block absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-900 text-white text-xs rounded shadow-lg whitespace-nowrap z-10">
                    <div class="font-semibold">{{ $achievement->title }}</div>
                    @if($achievement->organization)
                        <div class="text-gray-300">{{ $achievement->organization }}</div>
                    @endif
                    @if($achievement->awarded_date)
                        <div class="text-gray-400">{{ $achievement->awarded_date->format('M d, Y') }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- Manage Achievements Button (for authorized users) -->
@auth
    @if(
        auth()->user()->role === 'superadmin' || 
        auth()->user()->role === 'admin' ||
        (auth()->user()->role === 'teacher' && $research->user->school_id === auth()->user()->school_id)
    )
        <button onclick="openAchievementModal({{ $research->id }})" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-medium transition inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            Manage Achievements
        </button>
    @endif
@endauth

