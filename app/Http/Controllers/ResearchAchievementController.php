<?php

namespace App\Http\Controllers;

use App\Models\ResearchAchievement;
use App\Models\ResearchPaper;
use Illuminate\Http\Request;

class ResearchAchievementController extends Controller
{
    /**
     * Store a new achievement for research
     */
    public function store(Request $request, ResearchPaper $research)
    {
        // Check if user is authenticated
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Authorize: Only teacher (of the school), admin, or superadmin can add achievements
        if ($user->role === 'student') {
            return response()->json(['error' => 'Students cannot add achievements'], 403);
        }

        // Teacher can only add achievements for research in their school
        if ($user->role === 'teacher' && $user->school_id !== $research->user->school_id) {
            return response()->json(['error' => 'You can only add achievements for your school\'s research'], 403);
        }

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:100',
                'icon' => 'nullable|string|max:50',
                'color' => 'required|in:blue,green,purple,gold,red,pink,indigo',
                'description' => 'nullable|string|max:500',
                'organization' => 'nullable|string|max:100',
                'awarded_date' => 'nullable|date',
                'award_type' => 'nullable|string|max:50',
                'notes' => 'nullable|string|max:500',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Achievement validation failed:', $e->errors());
            return response()->json(['error' => 'Validation failed', 'messages' => $e->errors()], 422);
        }

        $validated['research_paper_id'] = $research->id;
        $validated['awarded_by_user_id'] = $user->id;

        try {
            \Log::info('Creating achievement with data:', $validated);
            
            $achievement = ResearchAchievement::create($validated);
            
            \Log::info('Achievement created with ID:', ['id' => $achievement->id]);

            return response()->json([
                'success' => true,
                'achievement' => $achievement,
                'message' => 'Achievement added successfully'
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Failed to create achievement: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'error' => 'Failed to create achievement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an achievement
     */
    public function update(Request $request, ResearchAchievement $achievement)
    {
        // Check if user is authenticated
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Authorize
        if ($user->role === 'student') {
            return response()->json(['error' => 'Students cannot edit achievements'], 403);
        }

        if ($user->role === 'teacher' && $user->school_id !== $achievement->researchPaper->user->school_id) {
            return response()->json(['error' => 'You can only edit achievements for your school\'s research'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'icon' => 'nullable|string|max:50',
            'color' => 'required|in:blue,green,purple,gold,red,pink,indigo',
            'description' => 'nullable|string|max:500',
            'organization' => 'nullable|string|max:100',
            'awarded_date' => 'nullable|date',
            'award_type' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $achievement->update($validated);

        return response()->json([
            'success' => true,
            'achievement' => $achievement,
            'message' => 'Achievement updated successfully'
        ]);
    }

    /**
     * Delete an achievement
     */
    public function destroy(ResearchAchievement $achievement)
    {
        // Check if user is authenticated
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Authorize
        if ($user->role === 'student') {
            return response()->json(['error' => 'Students cannot delete achievements'], 403);
        }

        if ($user->role === 'teacher' && $user->school_id !== $achievement->researchPaper->user->school_id) {
            return response()->json(['error' => 'You can only delete achievements for your school\'s research'], 403);
        }

        $achievement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Achievement deleted successfully'
        ]);
    }

    /**
     * Get achievements for a research paper
     */
    public function getAchievements(ResearchPaper $research)
    {
        $achievements = $research->achievements()->with('awardedBy')->get();

        return response()->json([
            'achievements' => $achievements->toArray()
        ]);
    }
}
