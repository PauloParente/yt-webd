<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDownloadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'url', 'regex:/^https?:\/\/(www\.)?(youtube\.com|youtu\.be)\//i'],
            'format' => ['required', Rule::in(['mp4', 'mp3'])],
            'quality' => ['required', Rule::in(['best', '1080', '720', '480'])],
            'title' => ['nullable', 'string', 'max:255'],
            'thumbnail_url' => ['nullable', 'url'],
            'video_id' => ['nullable', 'string', 'max:64'],
        ];
    }
}
