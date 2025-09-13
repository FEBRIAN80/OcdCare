<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\ExerciseCompletion;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::where('is_active', true)->get();
        
        return view('exercises.index', compact('exercises'));
    }

    public function show(Exercise $exercise)
    {
        return view('exercises.show', compact('exercise'));
    }

    public function complete(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'duration_minutes' => 'nullable|integer|min:1',
            'reflection' => 'nullable|string|max:1000',
            'mood_before' => 'nullable|integer|between:1,10',
            'mood_after' => 'nullable|integer|between:1,10'
        ]);

        ExerciseCompletion::create([
            'user_id' => auth()->id(),
            'exercise_id' => $exercise->id,
            'completed_at' => now(),
            'duration_minutes' => $validated['duration_minutes'] ?? $exercise->duration_minutes,
            'reflection' => $validated['reflection'] ?? null,
            'mood_before' => $validated['mood_before'] ?? null,
            'mood_after' => $validated['mood_after'] ?? null
        ]);

        return redirect()->route('exercises.index')
            ->with('success', 'Latihan berhasil diselesaikan.');
    }

    public function history()
    {
        $completions = auth()->user()->exerciseCompletions()
            ->with('exercise')
            ->orderBy('completed_at', 'desc')
            ->paginate(10);
            
        return view('exercises.history', compact('completions'));
    }
}