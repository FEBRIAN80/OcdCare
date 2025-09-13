<?php

namespace App\Services;

use App\Models\User;
use App\Models\Exercise;
use App\Models\JournalEntry;
use App\Models\ExerciseCompletion;
use App\Models\Symptom;
use Carbon\Carbon;

class DashboardService
{
    public function getAdminStats()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        return [
            'users' => [
                'total' => User::where('role', 'user')->count(),
                'active_today' => User::where('role', 'user')
                    ->whereDate('last_login', $today)
                    ->count(),
                'new_this_week' => User::where('role', 'user')
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->count(),
            ],
            'activities' => [
                'exercises_completed_today' => ExerciseCompletion::whereDate('created_at', $today)->count(),
                'journal_entries_today' => JournalEntry::whereDate('created_at', $today)->count(),
                'total_exercises' => Exercise::count(),
                'active_exercises' => Exercise::where('is_active', true)->count(),
            ],
            'engagement' => [
                'avg_daily_logins' => $this->getAverageDailyLogins(),
                'avg_exercises_per_user' => $this->getAverageExercisesPerUser(),
                'avg_journal_entries' => $this->getAverageJournalEntries(),
            ],
            'anxiety_levels' => [
                'avg_today' => Symptom::whereDate('created_at', $today)->avg('anxiety_level') ?? 0,
                'avg_week' => Symptom::whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->avg('anxiety_level') ?? 0,
            ],
        ];
    }

    public function getUserStats($userId)
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        return [
            'daily' => [
                'exercises_completed' => ExerciseCompletion::where('user_id', $userId)
                    ->whereDate('created_at', $today)
                    ->count(),
                'journal_entry' => JournalEntry::where('user_id', $userId)
                    ->whereDate('created_at', $today)
                    ->exists(),
                'anxiety_level' => Symptom::where('user_id', $userId)
                    ->whereDate('created_at', $today)
                    ->latest()
                    ->first()?->anxiety_level ?? 0,
            ],
            'weekly' => [
                'exercises_completed' => ExerciseCompletion::where('user_id', $userId)
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->count(),
                'journal_entries' => JournalEntry::where('user_id', $userId)
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->count(),
                'avg_anxiety' => Symptom::where('user_id', $userId)
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->avg('anxiety_level') ?? 0,
            ],
            'streak' => $this->calculateStreak($userId),
            'total_exercises' => ExerciseCompletion::where('user_id', $userId)->count(),
            'total_journal_entries' => JournalEntry::where('user_id', $userId)->count(),
        ];
    }

    private function getAverageDailyLogins()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $totalLogins = User::whereBetween('last_login', [$startOfWeek, $endOfWeek])->count();
        return round($totalLogins / 7, 1);
    }

    private function getAverageExercisesPerUser()
    {
        $totalUsers = User::where('role', 'user')->count();
        if ($totalUsers === 0) return 0;
        
        $totalExercises = ExerciseCompletion::count();
        return round($totalExercises / $totalUsers, 1);
    }

    private function getAverageJournalEntries()
    {
        $totalUsers = User::where('role', 'user')->count();
        if ($totalUsers === 0) return 0;
        
        $totalEntries = JournalEntry::count();
        return round($totalEntries / $totalUsers, 1);
    }

    private function calculateStreak($userId)
    {
        $streak = 0;
        $date = Carbon::today();

        while (true) {
            $hasActivity = ExerciseCompletion::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->exists() || 
                JournalEntry::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->exists();

            if (!$hasActivity) {
                break;
            }

            $streak++;
            $date = $date->subDay();
        }

        return $streak;
    }
}