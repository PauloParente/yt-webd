<?php

namespace App\Http\Controllers;

use App\Http\Requests\PreviewDownloadRequest;
use App\Http\Requests\StoreDownloadRequest;
use App\Jobs\ProcessYoutubeDownload;
use App\Models\Download;
use App\Services\YoutubeMetadataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class DownloadController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Download/Index');
    }

    public function preview(PreviewDownloadRequest $request, YoutubeMetadataService $metadata): Response
    {
        try {
            $data = $metadata->fetch($request->validated('url'));
        } catch (Throwable $exception) {
            return Inertia::render('Download/Index', [
                'flash' => [
                    'error' => $exception->getMessage(),
                ],
            ]);
        }

        return Inertia::render('Download/Index', [
            'preview' => array_merge($data, [
                'url' => $request->validated('url'),
            ]),
        ]);
    }

    public function store(StoreDownloadRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $download = Download::query()->create([
            'url' => $validated['url'],
            'video_id' => $validated['video_id'] ?? null,
            'title' => $validated['title'] ?? null,
            'thumbnail_url' => $validated['thumbnail_url'] ?? null,
            'format' => $validated['format'],
            'quality' => $validated['quality'],
            'status' => Download::STATUS_PENDING,
            'progress' => 0,
        ]);

        ProcessYoutubeDownload::dispatch($download);

        return redirect()->route('downloads.show', $download);
    }

    public function show(Download $download): Response
    {
        return Inertia::render('Download/Show', [
            'download' => [
                'id' => $download->id,
                'url' => $download->url,
                'title' => $download->title,
                'thumbnail_url' => $download->thumbnail_url,
                'format' => $download->format,
                'quality' => $download->quality,
                'status' => $download->status,
                'progress' => $download->progress,
                'error_message' => $download->error_message,
                'can_download' => $download->status === Download::STATUS_COMPLETED && $download->file_path !== null,
                'file_url' => $download->status === Download::STATUS_COMPLETED
                    ? route('downloads.file', $download)
                    : null,
            ],
        ]);
    }

    public function file(Download $download): BinaryFileResponse
    {
        abort_unless(
            $download->status === Download::STATUS_COMPLETED && $download->file_path,
            404
        );

        $path = Storage::path($download->file_path);
        abort_unless(is_file($path), 404);

        return response()->download($path, basename($path));
    }

    public function status(Download $download): Response
    {
        return $this->show($download->fresh());
    }
}
