<?php

namespace App\Console\Commands;

use App\Support\WebImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeImages extends Command
{
    protected $signature = 'app:optimize-images';

    protected $description = 'Make small web copies of images uploaded before copies were made automatically. Originals are kept.';

    public function handle(): int
    {
        if (! WebImage::supported()) {
            $this->error('The PHP "gd" extension with WebP support is not installed, so images are served at full size.');

            return self::FAILURE;
        }

        $disk = Storage::disk('public');
        $made = $kept = $before = $after = 0;

        foreach (array_keys(WebImage::DIRECTORIES) as $directory) {
            foreach ($disk->allFiles($directory) as $path) {
                if (WebImage::isCopy($path) || WebImage::isOptimized($path)) {
                    continue;
                }

                if (WebImage::optimize($path)) {
                    $made++;
                    $before += $disk->size($path);
                    $after += $disk->size($path.'.webp');
                } else {
                    $kept++;
                }
            }
        }

        $this->info(sprintf(
            '%d web copies made (%.1f MB is now served as %.1f MB). %d images are served as they are.',
            $made, $before / 1048576, $after / 1048576, $kept,
        ));

        return self::SUCCESS;
    }
}
