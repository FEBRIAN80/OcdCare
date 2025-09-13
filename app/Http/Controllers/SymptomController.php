<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SymptomController extends Controller
{
    public function index()
    {
        $symptoms = auth()->user()->symptoms()
            ->orderBy('recorded_at', 'desc')
            ->paginate(10);
            
        return view('symptoms.index', compact('symptoms'));
    }

    public function create()
    {
        return view('symptoms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:cleaning,indecision,collecting,checking,counting,ordering,rumination,other',
            'anxiety_level' => 'required|integer|between:1,10',
            'feelings' => 'required|string|max:1000',
            'triggers' => 'nullable|string|max:1000',
            'coping_strategies' => 'nullable|string|max:1000',
            'recorded_at' => 'nullable|date'
        ]);

        $validated['user_id'] = auth()->id();
        $validated['recorded_at'] = $validated['recorded_at'] ?? now();

        Symptom::create($validated);

        return redirect()->route('symptoms.index')
            ->with('success', 'Gejala berhasil dicatat.');
    }

    public function show(Symptom $symptom)
    {
        $this->authorize('view', $symptom);
        
        return view('symptoms.show', compact('symptom'));
    }

    public function edit(Symptom $symptom)
    {
        $this->authorize('update', $symptom);
        
        return view('symptoms.edit', compact('symptom'));
    }

    public function update(Request $request, Symptom $symptom)
    {
        $this->authorize('update', $symptom);
        
        $validated = $request->validate([
            'type' => 'required|in:cleaning,indecision,collecting,checking,counting,ordering,rumination,other',
            'anxiety_level' => 'required|integer|between:1,10',
            'feelings' => 'required|string|max:1000',
            'triggers' => 'nullable|string|max:1000',
            'coping_strategies' => 'nullable|string|max:1000',
            'recorded_at' => 'required|date'
        ]);

        $symptom->update($validated);

        return redirect()->route('symptoms.index')
            ->with('success', 'Catatan gejala berhasil diperbarui.');
    }

    public function destroy(Symptom $symptom)
    {
        $this->authorize('delete', $symptom);
        
        $symptom->delete();

        return redirect()->route('symptoms.index')
            ->with('success', 'Catatan gejala berhasil dihapus.');
    }

    public function reports()
    {
        $user = auth()->user();
        
        // Weekly data
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $weeklySymptoms = $user->symptoms()
            ->whereBetween('recorded_at', [$startOfWeek, $endOfWeek])
            ->get();
            
        $weeklyAnxiety = $weeklySymptoms->avg('anxiety_level');
        $weeklySymptomsByType = $weeklySymptoms->groupBy('type')->map->count();
        
        // Monthly data
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $monthlySymptoms = $user->symptoms()
            ->whereBetween('recorded_at', [$startOfMonth, $endOfMonth])
            ->get();
            
        $monthlyAnxiety = $monthlySymptoms->avg('anxiety_level');
        $monthlySymptomsByType = $monthlySymptoms->groupBy('type')->map->count();
        
        return view('symptoms.reports', compact(
            'weeklyAnxiety',
            'weeklySymptomsByType',
            'monthlyAnxiety',
            'monthlySymptomsByType'
        ));
    }
}