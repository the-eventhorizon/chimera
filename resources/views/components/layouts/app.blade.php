<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/js/app.js')
    {{--    TODO: replace env with db value     --}}
    <title>{{ env('APP_NAME') }} {{ $title }}</title>
</head>
<body class="h-full">
@auth
    <x-sidebar></x-sidebar>
@endauth
<main class="p-4 {{ Auth::check() ? 'md:ml-64 ' : 'md:mx-64 ' }}h-auto pt-20">
    <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
        {{ $slot }}
    </div>
</main>
</body>
</html>
