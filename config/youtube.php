<?php

return [
    'yt_dlp_path' => env('YT_DLP_PATH', 'yt-dlp'),
    'ffmpeg_path' => env('FFMPEG_PATH', 'ffmpeg'),
    'download_timeout' => (int) env('YT_DOWNLOAD_TIMEOUT', 600),
    'metadata_timeout' => (int) env('YT_METADATA_TIMEOUT', 60),
    'storage_subdirectory' => 'downloads',
];
