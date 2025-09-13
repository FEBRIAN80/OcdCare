<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\User;
use Carbon\Carbon;

class JournalService
{
    public function createEntry(User $user, array $data)
    {
        return JournalEntry::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'content' => $data['content'],
            'mood' => $data['mood'],
            'anxiety_level' => $data['anxiety_level'],
            'triggers' => $data['triggers'] ?? [],
            'coping_strategies' => $data['coping_strategies'] ?? [],
            'created_at' => $data['date'] ?? Carbon::now(),
        ]);
    }

    public function getCalendarEntries(User $user, $year, $month)
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        return JournalEntry::where('user_id', $user->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function($entry) {
                return $entry->created_at->format('Y-m-d');
            });
    }

    public function getMoodTrends(User $user)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $entries = JournalEntry::where('user_id', $user->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->get();

        $moodData = [];
        $anxietyData = [];
        $triggerFrequency = [];

        foreach ($entries as $entry) {
            $date = $entry->created_at->format('Y-m-d');
            $moodData[$date] = $entry->mood;
            $anxietyData[$date] = $entry->anxiety_level;

            foreach ($entry->triggers as $trigger) {
                if (!isset($triggerFrequency[$trigger])) {
                    $triggerFrequency[$trigger] = 0;
                }
                $triggerFrequency[$trigger]++;
            }
        }

        arsort($triggerFrequency);

        return [
            'mood_trends' => $moodData,
            'anxiety_trends' => $anxietyData,
            'common_triggers' => array_slice($triggerFrequency, 0, 5, true),
            'entries_this_month' => $entries->count(),
            'average_anxiety' => round($entries->avg('anxiety_level'), 1),
            'most_common_mood' => $this->getMostCommonMood($entries),
        ];
    }

    public function getPrompts()
    {
        return [
            'How are you feeling today?',
            'What triggered your anxiety today?',
            'What coping strategies did you use today?',
            'What are you grateful for today?',
            'What challenges did you overcome today?',
            'What are your goals for tomorrow?',
            'What positive things happened today?',
            'How did you practice self-care today?',
            'What made you smile today?',
            'What would you like to improve tomorrow?',
        ];
    }

    private function getMostCommonMood($entries)
    {
        $moods = $entries->pluck('mood')->toArray();
        $moodCounts = array_count_values($moods);
        arsort($moodCounts);
        return key($moodCounts);
    }
}