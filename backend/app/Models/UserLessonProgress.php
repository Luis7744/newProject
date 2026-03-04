<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLessonProgress extends Model
{
    protected $table = 'user_lesson_progress';

    protected $fillable = [
        'user_id', 'lesson_id', 'status',
        'best_score', 'attempts', 'xp_earned',
        'passed_at', 'last_attempted_at',
    ];

    protected function casts(): array
    {
        return [
            'passed_at'          => 'datetime',
            'last_attempted_at'  => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
