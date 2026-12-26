<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Carbon;

/**
 * Whether the site is offline right now. An end time that has passed simply
 * means "not any more", so the site reopens on time by itself and every page,
 * the settings page included, agrees on the answer.
 */
class Maintenance
{
    public static function isOn(): bool
    {
        return SiteSetting::get('dev_mode_enabled', false) && ! self::storedEnd()?->isPast();
    }

    /** When the site reopens by itself, if it is offline and a time was set. */
    public static function endsAt(): ?Carbon
    {
        return self::isOn() ? self::storedEnd() : null;
    }

    private static function storedEnd(): ?Carbon
    {
        $value = SiteSetting::get('dev_mode_ends_at');

        return $value ? Carbon::parse($value) : null;
    }
}
