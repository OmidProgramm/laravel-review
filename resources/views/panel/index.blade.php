
<!DOCTYPE html>
<html lang="en" dir="ltr">

    {{-- HEAD --}}
  
     @include("panel.partials.head")

<body class="bg-slate-50 text-slate-800">

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay"
         class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm md:hidden">
    </div>

    <!-- Sidebar -->
    @include("panel.partials.aside")


    <!-- Main Wrapper -->
    @include("panel.partials.mainWrappe")

    <!-- JavaScript -->
   @include("panel.partials.script")

</body>
</html>
