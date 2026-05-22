#!/usr/bin/env bash
set -e
export PATH="/home/linuxbrew/.linuxbrew/bin:/home/linuxbrew/.linuxbrew/sbin:$PATH"
cd "$(dirname "$0")/.."

echo "PHP syntax check..."
find app -name '*.php' -print0 | xargs -0 -n1 php -l

echo "Tools..."
command -v yt-dlp ffmpeg php composer node npm

if [[ -f vendor/autoload.php ]]; then
  php artisan --version
  php artisan test --filter=YoutubeUrlTest
  echo "OK: Laravel bootstrapped."
else
  echo "SKIP: run 'composer install' first to bootstrap Laravel."
fi

echo "Optional yt-dlp smoke test (needs internet):"
echo "  yt-dlp --dump-json --no-playlist 'https://www.youtube.com/watch?v=jNQXAC9IVRw' | head -c 200"
