<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'steps',
        'duration_minutes',
        'audio_guide',
        'recommended_for',
        'is_active'
    ];

    protected $casts = [
        'recommended_for' => 'array',
        'is_active' => 'boolean'
    ];

    public function completions()
    {
        return $this->hasMany(ExerciseCompletion::class);
    }
}