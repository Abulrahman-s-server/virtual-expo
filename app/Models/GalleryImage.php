<?php

namespace App\Models;

use App\Support\WebImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryImage extends Model
{
    protected $fillable = [
        'school_id',
        'path',
        'sort_order',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function url(): string
    {
        return WebImage::url($this->path);
    }

    public function thumbUrl(): string
    {
        return WebImage::thumbUrl($this->path);
    }
}
