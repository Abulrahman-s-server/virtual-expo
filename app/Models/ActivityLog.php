<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'school_id',
        'action',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * Both columns are VARCHAR(255) but hold text we do not control: in-app
     * browsers send longer user agents, and descriptions embed account names.
     * Trim them so logging can never fail the request being logged.
     */
    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['description'] = self::fit($value);
    }

    public function setUserAgentAttribute(?string $value): void
    {
        $this->attributes['user_agent'] = self::fit($value);
    }

    private static function fit(?string $value): ?string
    {
        return $value === null ? null : mb_substr(mb_scrub($value, 'UTF-8'), 0, 255, 'UTF-8');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
