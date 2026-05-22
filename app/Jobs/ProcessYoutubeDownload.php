<?php

namespace App\Jobs;

use App\Models\Download;
use App\Services\YoutubeDownloadService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ProcessYoutubeDownload implements ShouldQueue
{
    use Queueable;

    public int $timeout = 900;

    public function __construct(public Download $download) {}

    public function handle(YoutubeDownloadService $downloader): void
    {
        $this->download->update([
            'status' => Download::STATUS_PROCESSING,
            'progress' => 10,
            'error_message' => null,
        ]);

        try {
            $absolutePath = $downloader->download($this->download);
            $relativePath = $downloader->relativeStoragePath($absolutePath);

            $this->download->update([
                'status' => Download::STATUS_COMPLETED,
                'file_path' => $relativePath,
                'progress' => 100,
            ]);
        } catch (Throwable $exception) {
            $this->download->update([
                'status' => Download::STATUS_FAILED,
                'error_message' => $exception->getMessage(),
                'progress' => 0,
            ]);

            throw $exception;
        }
    }
}
