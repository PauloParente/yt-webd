<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class YoutubeUrlTest extends TestCase
{
    /**
     * @dataProvider validUrls
     */
    public function test_valid_youtube_urls(string $url): void
    {
        $this->assertMatchesRegularExpression(
            '/^https?:\/\/(www\.)?(youtube\.com|youtu\.be)\//i',
            $url,
        );
    }

    public static function validUrls(): array
    {
        return [
            ['https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            ['https://youtu.be/dQw4w9WgXcQ'],
            ['https://youtube.com/watch?v=abc123'],
        ];
    }
}
