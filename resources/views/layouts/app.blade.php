<!DOCTYPE html>
<html lang="en">
    {{-- HEAD --}}
    @include("partials.app.head")
<body>
    {{-- HEADER --}}
    @include("partials.app.header")
    
    {{-- MAIN --}}
    @yield('container')

     {{-- FOOTER --}}
    @include("partials.app.footer")

     {{-- MAIN --}}
    @yield('js')
</body>
</html>