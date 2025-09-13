<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo',
        'reminder_enabled',
        'reminder_time',
        'notification_preferences'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'notification_preferences' => 'array',
        'reminder_enabled' => 'boolean',
    ];

    protected $attributes = [
        'role' => 'user',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function symptoms()
    {
        return $this->hasMany(Symptom::class);
    }

    public function exerciseCompletions()
    {
        return $this->hasMany(ExerciseCompletion::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function forumReplies()
    {
        return $this->hasMany(ForumReply::class);
    }

    public function todaysSymptoms()
    {
        return $this->symptoms()->whereDate('recorded_at', today());
    }

    public function getTodaysMoodAttribute()
    {
        $todaysSymptoms = $this->todaysSymptoms();
        
        if ($todaysSymptoms->count() > 0) {
            return round($todaysSymptoms->avg('anxiety_level'), 1);
        }
        
        return null;
    }
}