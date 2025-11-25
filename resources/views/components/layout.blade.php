<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Tasks') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-10 h-[1024px]">
    {{ $slot }}
</body>

</html>