<div id="sidebar"
         class="fixed left-0 top-0 z-50 h-screen w-64 -translate-x-full bg-slate-900 text-white shadow-xl transition-transform duration-300 md:translate-x-0">

        <div class="flex items-center justify-between border-b border-slate-700 px-6 py-5">
            <div class="flex items-center gap-2">
                <i data-lucide="hexagon" class="h-6 w-6 fill-blue-400 text-blue-400"></i>
                <span class="text-xl font-bold">Admin Pro</span>
            </div>

            <button id="closeSidebarBtn"
                    class="p-0 text-white md:hidden">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
        </div>

        <div class="mt-4 space-y-1 px-3">

            <a href="{{ route('panel.index') }}"
            class="flex items-center gap-3 rounded-lg px-4 py-3 transition
            {{ request()->routeIs('panel.index') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                Dashboard
            </a>

            <a href="users.html"
               class="flex items-center gap-3 rounded-lg px-4 py-3 
               {{request()->routeIs('panel.users.index') ? 'bg-blue-600 text-white': 'text-slate-300  hover:bg-slate-800 hover:text-white'}}  
               transition">
                <i data-lucide="users" class="h-5 w-5"></i>
                Users
            </a>

            <a href="products.html"
               class="flex items-center gap-3 rounded-lg px-4 py-3  transition
               {{request()->routeIs('panel.users.index') ? 'bg-blue-600 text-white': 'text-slate-300  hover:bg-slate-800 hover:text-white'}}
               ">
                <i data-lucide="package" class="h-5 w-5"></i>
                Articles
            </a>

            <a href="{{route('article.create')}}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 transition
               {{request()->routeIs('article.create') ? 'bg-blue-600 text-white': 'text-slate-300  hover:bg-slate-800 hover:text-white'}}
               ">
                <i data-lucide="list-checks" class="h-5 w-5"></i>
                Forms
            </a>

            <a href="alerts.html"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                Alerts
            </a>

            <a href="settings.html"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="settings" class="h-5 w-5"></i>
                Settings
            </a>

            <a href="profile.html"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="user-circle" class="h-5 w-5"></i>
                Profile
            </a>

        </div>
    </div>