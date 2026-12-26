<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'school_id',
        'teacher_id',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'message',
        'cv_path',
        'cv_original_name',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    /**
     * Opening a CV is not an edit by the teacher, so the row's update time,
     * which says which CV they sent last, stays as it is.
     */
    public function markViewed(): void
    {
        if (! $this->viewed_at) {
            static::withoutTimestamps(fn () => $this->update(['viewed_at' => now()]));
        }
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
