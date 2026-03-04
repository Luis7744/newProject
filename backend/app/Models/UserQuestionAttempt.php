<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserQuestionAttempt extends Model
{
    protected $table = 'user_question_attempts';

    protected $fillable = [
        'user_id', 'question_id', 'is_correct', 'given_answer', 'time_seconds',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
