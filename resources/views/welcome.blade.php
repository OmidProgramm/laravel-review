<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>Laravel Review</title>
       
    </head>
    <body class="bg-blue-400 text-amber-50">
       <h1>Laravel</h1>
       @yield('content')

     
    </body>
</html>
