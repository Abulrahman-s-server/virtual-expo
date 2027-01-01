<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Uploads are kept exactly as sent, but visitors are served a small WebP copy
 * stored next to the original ("logo.png" -> "logo.png.webp"). Whenever a copy
 * cannot be made, the original is served instead, so this never blocks an
 * upload or breaks a page.
 */
class WebImage
{
    /** Longest side of the web copy, in pixels, per upload directory. */
    public const DIRECTORIES = ['site' => 1920, 'logos' => 800, 'gallery' => 1600];

    private const WEB = '.webp';

    private const ICON = '.icon.png';

    private const THUMB = '.thumb.webp';

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        // Say so rather than quietly replacing a working picture with nothing.
        throw_unless($path, RuntimeException::class, 'The picture could not be saved. Is the disk full?');
        self::optimize($path);

        return $path;
    }

    public static function url(?string $path): ?string
    {
        return self::variantUrl($path, self::WEB);
    }

    /** A favicon-sized copy, so a tab icon never costs a full-size logo. */
    public static function iconUrl(?string $path): ?string
    {
        return self::variantUrl($path, self::ICON);
    }

    /** A small copy for photo grids, so opening a booth stays light. */
    public static function thumbUrl(?string $path): ?string
    {
        return self::variantUrl($path, self::THUMB);
    }

    /** Delete originals together with their copies. */
    public static function delete(string|array|null $paths): void
    {
        foreach (array_filter((array) $paths) as $path) {
            Storage::disk('public')->delete([$path, $path.self::WEB, $path.self::ICON, $path.self::THUMB]);
        }
    }

    public static function isCopy(string $path): bool
    {
        return str_ends_with($path, self::ICON)
            || str_ends_with($path, self::THUMB)
            || (str_ends_with($path, self::WEB) && Storage::disk('public')->exists(substr($path, 0, -strlen(self::WEB))));
    }

    public static function isOptimized(string $path): bool
    {
        $disk = Storage::disk('public');

        return $disk->exists($path.self::WEB)
            && (! str_starts_with($path, 'gallery/') || $disk->exists($path.self::THUMB));
    }

    public static function supported(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    /** Make the web copies. False when the original should be served as it is. */
    public static function optimize(string $path): bool
    {
        if (! self::supported()) {
            return false;
        }

        try {
            $disk = Storage::disk('public');
            $source = $disk->path($path);
            [$width, $height, $type] = getimagesize($source) ?: [0, 0, 0];

            // GIFs may be animated, which GD would flatten to one frame.
            if (! in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || ! self::fitsInMemory($width, $height)) {
                return false;
            }

            $angle = $type === IMAGETYPE_JPEG ? self::rotation($source) : 0;
            $image = $angle === null ? false : imagecreatefromstring($disk->get($path));

            if (! $image) {
                return false;
            }

            $directory = explode('/', $path)[0];

            if ($directory === 'site') {
                imagepng(self::scaled($image, 96), $source.self::ICON);
            }

            $copy = self::scaled($image, self::DIRECTORIES[$directory] ?? 1600);

            if ($angle) {
                $copy = imagerotate($copy, $angle, 0);
            }

            if ($directory === 'gallery') {
                imagewebp(self::scaled($copy, 480), $source.self::THUMB, 78);
            }

            if (! imagewebp($copy, $source.self::WEB, 82) || filesize($source.self::WEB) >= filesize($source)) {
                $disk->delete($path.self::WEB);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    private static function variantUrl(?string $path, string $suffix): ?string
    {
        if (! $path) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->url($disk->exists($path.$suffix) ? $path.$suffix : $path);
    }

    private static function scaled(GdImage $image, int $longest): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $ratio = min(1, $longest / max($width, $height));
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $copy = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $copy;
    }

    /**
     * Phone photos are stored sideways with a rotation tag that WebP drops.
     * Null means a mirrored photo, which is left as it is.
     */
    private static function rotation(string $source): ?int
    {
        if (! function_exists('exif_read_data')) {
            return 0;
        }

        return match ((int) (@exif_read_data($source)['Orientation'] ?? 1)) {
            0, 1 => 0,
            3 => 180,
            6 => -90,
            8 => 90,
            default => null,
        };
    }

    /**
     * A decoded image takes up to 5 bytes per pixel however small the file is,
     * and running out of memory is a crash PHP cannot catch. The rest covers
     * the resized copy.
     */
    private static function fitsInMemory(int $width, int $height): bool
    {
        if ($width < 1 || $height < 1) {
            return false;
        }

        $limit = ini_parse_quantity(ini_get('memory_limit') ?: '128M');

        return $limit < 0 || ($width * $height * 5 + 30_000_000) < ($limit - memory_get_usage(true));
    }
}
