<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'YouTube Downloader') }}</title>
        @vite(['resources/js/app.ts', 'resources/css/app.css'])
        @inertiaHead
    </head>
    <body class="bg-surface-container-lowest font-sans text-text-main antialiased h-screen overflow-hidden selection:bg-primary selection:text-white">
        @inertia
    </body>
</html>
