<?php

namespace App\Services;

use App\Models\Exercise;
use App\Models\ExerciseCompletion;
use App\Models\User;
use Carbon\Carbon;

class ExerciseService
{
    public function getRecommendedExercises(User $user, $limit = 3)
    {
        // Get the user's anxiety level
        $latestAnxietyLevel = $user->symptoms()
            ->latest()
            ->first()?->anxiety_level ?? 5;

        // Get exercises that match the user's anxiety level (±2)
        return Exercise::where('is_active', true)
            ->where('difficulty_level', '>=', max(1, $latestAnxietyLevel - 2))
            ->where('difficulty_level', '<=', min(10, $latestAnxietyLevel + 2))
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    public function completeExercise(User $user, Exercise $exercise, array $data)
    {
        return ExerciseCompletion::create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'anxiety_before' => $data['anxiety_before'],
            'anxiety_after' => $data['anxiety_after'],
            'notes' => $data['notes'] ?? null,
            'completed_at' => Carbon::now(),
        ]);
    }

    public function getExerciseHistory(User $user, Exercise $exercise)
    {
        return ExerciseCompletion::where('user_id', $user->id)
            ->where('exercise_id', $exercise->id)
            ->with(['exercise'])
            ->latest()
            ->paginate(10);
    }

    public function getUserProgress(User $user)
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $dailyCompletions = ExerciseCompletion::where('user_id', $user->id)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->get()
            ->pluck('count', 'date');

        $progress = [];
        for ($day = $startOfWeek; $day <= $endOfWeek; $day->addDay()) {
            $dateStr = $day->format('Y-m-d');
            $progress[] = [
                'date' => $day->format('D'),
                'count' => $dailyCompletions[$dateStr] ?? 0,
            ];
        }

        return [
            'weekly_completions' => $progress,
            'total_completed' => ExerciseCompletion::where('user_id', $user->id)->count(),
            'unique_exercises' => ExerciseCompletion::where('user_id', $user->id)
                ->distinct('exercise_id')
                ->count(),
            'current_streak' => $this->calculateStreak($user),
            'improvement' => $this->calculateImprovement($user),
        ];
    }

    private function calculateStreak(User $user)
    {
        $streak = 0;
        $date = Carbon::today();

        while (true) {
            $hasCompletion = ExerciseCompletion::where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->exists();

            if (!$hasCompletion) {
                break;
            }

            $streak++;
            $date = $date->subDay();
        }

        return $streak;
    }

    private function calculateImprovement(User $user)
    {
        $lastMonth = Carbon::now()->subMonth();
        $now = Carbon::now();

        $previousAnxiety = ExerciseCompletion::where('user_id', $user->id)
            ->whereBetween('created_at', [$lastMonth->copy()->subMonth(), $lastMonth])
            ->avg('anxiety_before') ?? 0;

        $currentAnxiety = ExerciseCompletion::where('user_id', $user->id)
            ->whereBetween('created_at', [$lastMonth, $now])
            ->avg('anxiety_before') ?? 0;

        if ($previousAnxiety === 0) return 0;

        return round((($previousAnxiety - $currentAnxiety) / $previousAnxiety) * 100, 1);
    }
}