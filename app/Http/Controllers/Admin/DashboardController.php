<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Exercise;
use App\Models\JournalEntry;
use App\Models\Article;
use App\Models\MotivationalQuote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_today' => User::where('role', 'user')
                ->whereDate('last_login', today())
                ->count(),
            'total_exercises' => Exercise::count(),
            'total_journal_entries' => JournalEntry::count(),
            'recent_users' => User::where('role', 'user')
                ->latest()
                ->take(5)
                ->get(),
            'recent_articles' => Article::latest()
                ->take(3)
                ->get(),
            'recent_exercises' => Exercise::latest()
                ->take(3)
                ->get(),
            'recent_quotes' => MotivationalQuote::latest()
                ->take(3)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}