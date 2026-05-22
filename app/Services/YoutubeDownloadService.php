<?php

namespace App\Services;

use App\Models\Download;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;

class YoutubeDownloadService
{
    public function download(Download $download): string
    {
        $directory = storage_path('app/'.config('youtube.storage_subdirectory').'/'.$download->id);
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Could not create download directory.');
        }

        $outputTemplate = $directory.'/%(title).80s.%(ext)s';
        $command = $this->buildCommand($download, $outputTemplate);

        $result = Process::timeout(config('youtube.download_timeout'))
            ->run($command);

        if (! $result->successful()) {
            throw new RuntimeException(trim($result->errorOutput() ?: $result->output()) ?: 'Download failed.');
        }

        $files = glob($directory.'/*');
        if ($files === false || $files === []) {
            throw new RuntimeException('Download finished but no file was found.');
        }

        usort($files, fn (string $a, string $b) => filemtime($b) <=> filemtime($a));

        return $files[0];
    }

    /**
     * @return list<string>
     */
    private function buildCommand(Download $download, string $outputTemplate): array
    {
        $base = [
            config('youtube.yt_dlp_path'),
            '--no-warnings',
            '--no-playlist',
            '--ffmpeg-location',
            config('youtube.ffmpeg_path'),
            '-o',
            $outputTemplate,
            $download->url,
        ];

        if ($download->format === 'mp3') {
            return array_merge($base, [
                '-x',
                '--audio-format',
                'mp3',
                '--audio-quality',
                '0',
            ]);
        }

        $formatSelector = match ($download->quality) {
            '1080' => 'bestvideo[height<=1080]+bestaudio/best[height<=1080]',
            '720' => 'bestvideo[height<=720]+bestaudio/best[height<=720]',
            '480' => 'bestvideo[height<=480]+bestaudio/best[height<=480]',
            default => 'bestvideo+bestaudio/best',
        };

        return array_merge($base, [
            '-f',
            $formatSelector,
            '--merge-output-format',
            'mp4',
        ]);
    }

    public function relativeStoragePath(string $absolutePath): string
    {
        $appStorage = storage_path('app');
        if (str_starts_with($absolutePath, $appStorage)) {
            return ltrim(str_replace('\\', '/', substr($absolutePath, strlen($appStorage))), '/');
        }

        return config('youtube.storage_subdirectory').'/'.basename(dirname($absolutePath)).'/'.basename($absolutePath);
    }

    public static function sanitizeFilename(string $title): string
    {
        return Str::slug(Str::limit($title, 80, '')) ?: 'download';
    }
}
