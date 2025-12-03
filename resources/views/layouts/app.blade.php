<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name','Pedro Cafe') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900" style="background-color: #f7ebd8;">
    @include('layouts.navigation')

    <main class="py-8">
        @yield('content')
    </main>
</body>
</html>
