<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'entry_date',
        'gratitude_entries',
        'positive_experiences',
        'achievements'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'gratitude_entries' => 'array',
        'positive_experiences' => 'array',
        'achievements' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}