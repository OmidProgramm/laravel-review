<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>Laravel Review</title>
       
    </head>
    <body>
       <h1 class="bg-blue-400 p-6 mb-3">Laravel</h1>
       @yield('content')
    </body>
</html>
