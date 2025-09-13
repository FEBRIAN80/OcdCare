<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\ExerciseCompletion;
use App\Models\JournalEntry;
use App\Models\MotivationalQuote;
use App\Models\Article;
use App\Models\Symptom;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();

        $data = [
            'daily_progress' => [
                'exercises_completed' => ExerciseCompletion::where('user_id', $user->id)
                    ->whereDate('created_at', $today)
                    ->count(),
                'total_daily_exercises' => 3, // Target number of daily exercises
                'journal_entry_done' => JournalEntry::where('user_id', $user->id)
                    ->whereDate('created_at', $today)
                    ->exists(),
                'mood_today' => Symptom::where('user_id', $user->id)
                    ->whereDate('created_at', $today)
                    ->first()?->anxiety_level ?? 0,
            ],
            'motivation_quote' => MotivationalQuote::inRandomOrder()->first(),
            'recommended_exercises' => Exercise::where('is_active', true)
                ->inRandomOrder()
                ->take(3)
                ->get(),
            'latest_articles' => Article::where('is_published', true)
                ->latest()
                ->take(3)
                ->get(),
            'weekly_progress' => $this->getWeeklyProgress($user->id),
            'streak' => $this->getCurrentStreak($user->id),
        ];

        return view('user.dashboard', compact('data'));
    }

    private function getWeeklyProgress($userId)
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $dates = [];
        $exercisesCompleted = [];
        $anxietyLevels = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $dates[] = $date->format('D');

            // Get exercises completed for each day
            $exercisesCompleted[] = ExerciseCompletion::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->count();

            // Get average anxiety level for each day
            $anxietyLevel = Symptom::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->avg('anxiety_level') ?? 0;
            $anxietyLevels[] = round($anxietyLevel, 1);
        }

        return [
            'dates' => $dates,
            'exercises' => $exercisesCompleted,
            'anxiety_levels' => $anxietyLevels,
        ];
    }

    private function getCurrentStreak($userId)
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