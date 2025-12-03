<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-[#4b2e1e] text-amber-100 antialiased">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div>
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-amber-300" />
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-6 
                    bg-[#6b4a32] shadow-lg sm:rounded-lg 
                    border border-amber-500/30">
            {{ $slot }}
        </div>

    </div>

</body>
</html>
