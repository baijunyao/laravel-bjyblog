<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminUpload
{
    public static function store(UploadedFile $file, string $directory = 'article'): string
    {
        $path  = 'uploads/' . $directory . '/' . Date::now()->format('Ymd') . '/' . $file->hashName();
        $disks = config('bjyblog.upload_disks');

        if (!is_array($disks) || $disks === []) {
            $disks = ['public'];
        }

        foreach ($disks as $disk) {
            if (!is_string($disk)) {
                throw new RuntimeException(translate('admin.invalid_upload_storage_configuration'));
            }

            $stream = fopen($file->getRealPath(), 'rb');

            if ($stream === false) {
                throw new RuntimeException(translate('admin.unable_to_read_the_uploaded_file'));
            }

            try {
                if (!Storage::disk($disk)->put($path, $stream, ['visibility' => 'public'])) {
                    throw new RuntimeException(translate('admin.upload_failed'));
                }
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }

        // Match the existing blog's /uploads paths and CDN handling.
        return '/' . $path;
    }
}
