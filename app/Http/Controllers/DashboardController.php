<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use App\Models\ExerciseCompletion;
use App\Models\MotivationalQuote;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->userDashboard();
    }

    private function userDashboard()
    {
        $user = auth()->user();
        
        // Get today's symptoms count
        $todaysSymptomsCount = $user->todaysSymptoms()->count();
        
        // Get today's mood (average anxiety level)
        $todaysMood = $user->todays_mood;
        
        // Get exercise completion for today
        $todaysExercises = $user->exerciseCompletions()
            ->whereDate('completed_at', today())
            ->count();
            
        // Get weekly exercise progress
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $weeklyExercises = $user->exerciseCompletions()
            ->whereBetween('completed_at', [$startOfWeek, $endOfWeek])
            ->count();
            
        // Get daily motivational quote
        $quote = MotivationalQuote::getDailyQuote();
        
        return view('dashboard.user', compact(
            'todaysSymptomsCount',
            'todaysMood',
            'todaysExercises',
            'weeklyExercises',
            'quote'
        ));
    }

    private function adminDashboard()
    {
        // User statistics
        $totalUsers = User::count();
        $activeUsers = User::whereHas('symptoms', function($query) {
            $query->whereDate('recorded_at', '>=', now()->subWeek());
        })->count();
        
        // Average anxiety level for all users this week
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $weeklyAnxiety = Symptom::whereBetween('recorded_at', [$startOfWeek, $endOfWeek])
            ->avg('anxiety_level');
            
        // Weekly symptom data summary
        $symptomTypes = Symptom::select('type', DB::raw('COUNT(*) as count'))
            ->whereBetween('recorded_at', [$startOfWeek, $endOfWeek])
            ->groupBy('type')
            ->orderBy('count', 'desc')
            ->get();
            
        // New users this week
        $newUsers = User::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        
        return view('dashboard.admin', compact(
            'totalUsers',
            'activeUsers',
            'weeklyAnxiety',
            'symptomTypes',
            'newUsers'
        ));
    }
}