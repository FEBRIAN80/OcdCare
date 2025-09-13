<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExerciseCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'completed_at',
        'duration_minutes',
        'reflection',
        'mood_before',
        'mood_after'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}