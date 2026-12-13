<!DOCTYPE html>
<html lang="en">
    <!-- Head -->
    @include('partials.head')
<body>
<div class="min-h-screen bg-slate-100 font-sans text-slate-800">

    <!-- Header -->
    @include('partials.header')

    <!-- Main -->
    <main class="mx-auto max-w-3xl px-5 py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')
</div>
 <!-- Javascript -->
@yield('js')
</body>
</html>