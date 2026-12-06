<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReminderSetting extends Model
{
    protected $fillable = [
        'name',
        'days_offset',
        'timing',
        'is_enabled',
    ];

    protected $casts = [
        'days_offset' => 'integer',
        'is_enabled' => 'boolean',
    ];

    public function reminderHistories(): HasMany
    {
        return $this->hasMany(ReminderHistory::class);
    }
}