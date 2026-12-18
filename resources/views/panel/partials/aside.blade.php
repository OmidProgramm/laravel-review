<aside id="sidebar"
           class="fixed left-0 top-0 z-50 flex h-screen w-64 -translate-x-full flex-col bg-slate-900 text-white transition-transform duration-300 md:translate-x-0">

        <!-- Logo -->
        <div class="flex h-20 items-center justify-between border-b border-slate-700 px-6">

            <a href="#" class="flex items-center gap-3">
                <i data-lucide="hexagon"
                   class="h-8 w-8 fill-blue-400 text-blue-400"></i>

                <span class="text-xl font-extrabold tracking-tight">
                    Admin <span class="text-blue-400">Pro</span>
                </span>
            </a>

            <button id="closeSidebarBtn"
                    class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-800 hover:text-white md:hidden"
                    aria-label="Close menu">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-6">

            <p class="mb-4 px-3 text-xs font-semibold text-slate-500">
                MAIN MENU
            </p>

            <a href="#"
               class="flex items-center gap-3 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-900/20">
                <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                Dashboard
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="users" class="h-5 w-5"></i>
                Users
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="package" class="h-5 w-5"></i>
                Products
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="list-checks" class="h-5 w-5"></i>
                Forms
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                Alerts
            </a>

            <div class="my-5 border-t border-slate-700"></div>

            <p class="mb-4 px-3 text-xs font-semibold text-slate-500">
                SETTINGS
            </p>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="settings" class="h-5 w-5"></i>
                Settings
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white">
                <i data-lucide="user-circle" class="h-5 w-5"></i>
                Profile
            </a>

        </nav>

        <!-- Sidebar Footer -->
        <div class="border-t border-slate-700 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-slate-800 p-3">

                <img src="https://ui-avatars.com/api/?name=Admin&background=2563eb&color=ffffff"
                     class="h-10 w-10 rounded-full"
                     alt="Admin">

                <div class="min-w-0">
                    <p class="text-sm font-bold text-white">System Admin</p>
                    <p class="truncate text-xs text-slate-400">admin@example.com</p>
                </div>

            </div>
        </div>

    </aside>