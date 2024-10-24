<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{--    favicon     --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon"/>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    @vite('resources/js/app.js')
    {{--    TODO: replace env with db value     --}}
    <title>{{ env('APP_NAME') }} {{ $title }}</title>
</head>
<body class="h-full bg-redshift-500">
@auth
    <x-sidebar></x-sidebar>
@endauth
<main class="p-4 {{ Auth::check() ? 'md:ml-64 ' : 'md:mx-64 ' }}h-auto pt-20 bg-redshift-200">
    <div class="p-4 dark:border-gray-700">
        {{ $slot }}
    </div>
</main>
</body>
</html>
