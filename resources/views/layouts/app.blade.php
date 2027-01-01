<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="w-full min-h-screen bg-gray-100 antialiased">
        <x-header />
        <main class="w-6xl min-h-screen mx-auto mt-16">
            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
