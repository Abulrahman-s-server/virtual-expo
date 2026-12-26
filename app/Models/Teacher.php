<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * The CV this teacher sent most recently, if its file is still there, so
     * it can be sent to another school without uploading it again.
     */
    public function lastCv(): ?Application
    {
        $latest = $this->applications()->latest('updated_at')->latest('id')->first();

        return $latest && Storage::disk('local')->exists($latest->cv_path) ? $latest : null;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
