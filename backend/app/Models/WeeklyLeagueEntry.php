<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyLeagueEntry extends Model
{
    protected $table = 'weekly_league_entries';

    protected $fillable = ['user_id', 'week_key', 'xp_weekly'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
