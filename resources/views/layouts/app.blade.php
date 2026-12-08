<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    <tallstackui:script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="w-full min-h-screen">
    <main class="lg:w-6xl w-[95%] mx-auto">
        {{ $slot }}
    </main>

    @livewireScripts
</body>

</html>
