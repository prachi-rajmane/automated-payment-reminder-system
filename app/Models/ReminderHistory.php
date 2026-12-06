<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderHistory extends Model
{
    protected $fillable = [
        'invoice_id',
        'reminder_setting_id',
        'sent_at',
        'recipient_email',
        'status',
        'error_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function reminderSetting(): BelongsTo
    {
        return $this->belongsTo(ReminderSetting::class);
    }
}