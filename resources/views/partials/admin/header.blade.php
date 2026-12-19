 <header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6">

            <div class="flex items-center gap-3">

                <button id="toggleSidebarBtn"
                        class="text-slate-700 md:hidden">
                    <i data-lucide="menu" class="h-7 w-7"></i>
                </button>

                <h4 class="hidden text-xl font-bold text-indigo-600 sm:block">
                    @yield('pageTitle')
                </h4>

            </div>
        </header>