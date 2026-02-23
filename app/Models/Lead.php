<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'salutation',
        'first_name',
        'last_name',
        'gender',
        'job_title',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'organization_name',
        'no_of_employees',
        'market_segment',
        'industry',
        'territory',
        'lead_type',
        'request_type',
        'source',
        'status',
        'priority',
        'owner_id',
        'notes',
        'lead_score',
        'follow_up_date',
        'tags',
    ];

    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_QUALIFIED = 'qualified';
    const STATUS_LOST = 'lost';
    const STATUS_CONVERTED = 'converted';

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->latest('activity_date');
    }

    public function attachments()
    {
        return $this->hasMany(LeadAttachment::class)->latest();
    }

    public function tasks()
    {
        return $this->hasMany(LeadTask::class)->latest();
    }
}
