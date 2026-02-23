<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'user_id',
        'type',
        'subject',
        'description',
        'activity_date',
    ];

    protected $casts = [
        'activity_date' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get icon based on activity type
     */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'note' => 'ri-sticky-note-line',
            'call' => 'ri-phone-line',
            'email' => 'ri-mail-line',
            'meeting' => 'ri-calendar-event-line',
            'sms' => 'ri-message-2-line',
            'status_change' => 'ri-refresh-line',
            default => 'ri-information-line',
        };
    }

    /**
     * Get color based on activity type
     */
    public function getColorAttribute(): string
    {
        return match ($this->type) {
            'note' => 'primary',
            'call' => 'success',
            'email' => 'info',
            'meeting' => 'warning',
            'sms' => 'secondary',
            'status_change' => 'danger',
            default => 'dark',
        };
    }
}
