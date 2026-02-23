<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'user_id',
        'type',
        'subject',
        'description',
        'activity_date',
    ];

    protected $casts = [
        'activity_date' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'note'    => 'ri-sticky-note-line',
            'call'    => 'ri-phone-line',
            'email'   => 'ri-mail-line',
            'meeting' => 'ri-calendar-event-line',
            'sms'     => 'ri-message-2-line',
            default   => 'ri-information-line',
        };
    }

    public function getColorAttribute(): string
    {
        return match ($this->type) {
            'note'    => 'primary',
            'call'    => 'success',
            'email'   => 'info',
            'meeting' => 'warning',
            'sms'     => 'secondary',
            default   => 'dark',
        };
    }
}
