<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LeadAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'user_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'description',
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
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Get file download URL
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('leads.attachments.download', $this->id);
    }

    /**
     * Get file icon based on type
     */
    public function getIconAttribute(): string
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => 'ri-file-pdf-line text-danger',
            'doc', 'docx' => 'ri-file-word-line text-primary',
            'xls', 'xlsx' => 'ri-file-excel-line text-success',
            'jpg', 'jpeg', 'png', 'gif' => 'ri-image-line text-info',
            'zip', 'rar' => 'ri-file-zip-line text-warning',
            default => 'ri-file-line text-secondary',
        };
    }
}
