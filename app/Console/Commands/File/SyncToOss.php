<?php

declare(strict_types=1);

namespace App\Console\Commands\File;

use Illuminate\Console\Command;
use Storage;

class SyncToOss extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:sync-to-oss';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync files to OSS';

    public function handle(): int
    {
        $oss_disk   = Storage::disk('oss_uploads');
        $local_disk = Storage::disk('public');

        assert($oss_disk instanceof \Illuminate\Filesystem\FilesystemAdapter);
        assert($local_disk instanceof \Illuminate\Filesystem\FilesystemAdapter);

        $local_file_paths = $local_disk->allFiles('uploads');

        $status = self::SUCCESS;

        foreach ($local_file_paths as $local_file_path) {
            if ($oss_disk->fileExists($local_file_path)
                && $local_disk->lastModified($local_file_path) <= $oss_disk->lastModified($local_file_path)) {
                continue;
            }

            $contents = $local_disk->get($local_file_path);

            if ($contents === null || $oss_disk->put($local_file_path, $contents) === false) {
                $this->error('Could not sync file: ' . $local_file_path);
                $status = self::FAILURE;

                continue;
            }

            $this->info('Uploaded file: ' . $local_file_path);
        }

        return $status;
    }
}
