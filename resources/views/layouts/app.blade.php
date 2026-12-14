<!DOCTYPE html>
<html lang="en">
    {{-- HEAD --}}
    @include("partials.head")
<body>
    {{-- HEADER --}}
    @include("partials.header")
    
    {{-- MAIN --}}
    @yield('container')

     {{-- FOOTER --}}
    @include("partials.footer")

     {{-- MAIN --}}
    @yield('js')
</body>
</html>