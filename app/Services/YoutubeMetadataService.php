<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use RuntimeException;

class YoutubeMetadataService
{
    public function fetch(string $url): array
    {
        $result = Process::timeout(config('youtube.metadata_timeout'))
            ->run([
                config('youtube.yt_dlp_path'),
                '--dump-json',
                '--no-warnings',
                '--no-playlist',
                $url,
            ]);

        if (! $result->successful()) {
            throw new RuntimeException(trim($result->errorOutput() ?: $result->output()) ?: 'Failed to fetch video metadata.');
        }

        /** @var array<string, mixed> $data */
        $data = json_decode($result->output(), true, flags: JSON_THROW_ON_ERROR);

        $formats = collect($data['formats'] ?? [])
            ->filter(fn (array $f) => isset($f['format_id']))
            ->map(fn (array $f) => [
                'id' => (string) $f['format_id'],
                'ext' => $f['ext'] ?? null,
                'resolution' => $f['resolution'] ?? ($f['format_note'] ?? null),
                'filesize' => $f['filesize'] ?? $f['filesize_approx'] ?? null,
                'vcodec' => $f['vcodec'] ?? null,
                'acodec' => $f['acodec'] ?? null,
            ])
            ->values()
            ->take(30)
            ->all();

        return [
            'video_id' => $data['id'] ?? null,
            'title' => $data['title'] ?? 'Unknown',
            'thumbnail_url' => $data['thumbnail'] ?? null,
            'duration' => $data['duration'] ?? null,
            'uploader' => $data['uploader'] ?? null,
            'formats' => $formats,
        ];
    }
}
