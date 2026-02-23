<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'salutation',
        'job_title',
        'city',
        'state',
        'postal_code',
        'country',
        'organization_name',
        'no_of_employees',
        'market_segment',
        'industry',
        'territory',
        'status',
        'priority',
        'owner_id',
        'notes',
        'lead_score',
        'follow_up_date',
        'tags',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function activities()
    {
        return $this->hasMany(CustomerActivity::class)->latest('activity_date');
    }

    public function attachments()
    {
        return $this->hasMany(CustomerAttachment::class)->latest();
    }

    public function tasks()
    {
        return $this->hasMany(CustomerTask::class)->latest();
    }
}
