<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotivationalQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote',
        'author',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public static function getDailyQuote()
    {
        return self::where('is_active', true)->inRandomOrder()->first();
    }
}