<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
</head>
<body>
<div class="min-h-screen bg-slate-100 font-sans text-slate-800">

    <!-- Header -->
    <header class="bg-gradient-to-r from-indigo-600 to-blue-500 px-6 py-8 text-center text-white shadow-lg">
        <h1 class="text-3xl font-extrabold tracking-wide">
            My Learning Blog
        </h1>
        <p class="mt-2 text-sm text-blue-100">
            Learn Laravel, Blade and Web Development
        </p>
    </header>

    <!-- Main -->
    <main class="mx-auto max-w-3xl px-5 py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 px-5 py-7 text-center text-slate-300">
        <p class="font-medium">My Learning Blog</p>
        <p class="mt-2 text-sm text-slate-500">
            © 2026 All Rights Reserved.
        </p>
    </footer>

</div>
</body>
</html>