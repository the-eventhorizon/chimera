<!doctype html>
<html lang="en" class="bg-redshift-100 h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/js/app.js')
    <title>{{ config('app.name') }} {{ $title }}</title>
</head>
<body class="h-full flex justify-center items-center">
<main class="p-4 h-auto w-1/3">
    <div class="p-4 bg-redshift-100 mb-4 flex justify-center">
        <img src="https://cdn.redshift-cms.com/img/logo.png" alt="redshift-logo" class="w-1/2">
    </div>
    <div class="p-4 border-2 border-redshift-200 rounded-lg bg-redshift-500">
        {{ $slot }}
    </div>
</main>
</body>
</html>
