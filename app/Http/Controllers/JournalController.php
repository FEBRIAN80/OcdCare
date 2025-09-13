<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JournalController extends Controller
{
    public function index()
    {
        $entries = auth()->user()->journalEntries()
            ->orderBy('entry_date', 'desc')
            ->paginate(10);
            
        return view('journal.index', compact('entries'));
    }

    public function create()
    {
        return view('journal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'gratitude_entries' => 'required|array|min:3',
            'gratitude_entries.*' => 'required|string|max:255',
            'positive_experiences' => 'required|array|min:1',
            'positive_experiences.*' => 'required|string|max:500',
            'achievements' => 'required|array|min:1',
            'achievements.*' => 'required|string|max:500'
        ]);

        // Check if entry already exists for this date
        $existingEntry = JournalEntry::where('user_id', auth()->id())
            ->where('entry_date', $validated['entry_date'])
            ->first();
            
        if ($existingEntry) {
            return redirect()->back()
                ->with('error', 'Anda sudah membuat jurnal untuk tanggal ini.')
                ->withInput();
        }

        JournalEntry::create([
            'user_id' => auth()->id(),
            'entry_date' => $validated['entry_date'],
            'gratitude_entries' => $validated['gratitude_entries'],
            'positive_experiences' => $validated['positive_experiences'],
            'achievements' => $validated['achievements']
        ]);

        return redirect()->route('journal.index')
            ->with('success', 'Jurnal berhasil disimpan.');
    }

    public function show(JournalEntry $journalEntry)
    {
        $this->authorize('view', $journalEntry);
        
        return view('journal.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry);
        
        return view('journal.edit', compact('journalEntry'));
    }

    public function update(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry);
        
        $validated = $request->validate([
            'gratitude_entries' => 'required|array|min:3',
            'gratitude_entries.*' => 'required|string|max:255',
            'positive_experiences' => 'required|array|min:1',
            'positive_experiences.*' => 'required|string|max:500',
            'achievements' => 'required|array|min:1',
            'achievements.*' => 'required|string|max:500'
        ]);

        $journalEntry->update($validated);

        return redirect()->route('journal.index')
            ->with('success', 'Jurnal berhasil diperbarui.');
    }

    public function destroy(JournalEntry $journalEntry)
    {
        $this->authorize('delete', $journalEntry);
        
        $journalEntry->delete();

        return redirect()->route('journal.index')
            ->with('success', 'Jurnal berhasil dihapus.');
    }
}