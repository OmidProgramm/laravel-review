<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/90 px-5 backdrop-blur-md md:px-8">

            <!-- Left Side -->
            <div class="flex items-center gap-4">

                <button id="toggleSidebarBtn"
                        class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 md:hidden"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <h1 class="hidden text-xl font-extrabold text-slate-800 sm:block">
                    Dashboard
                </h1>

            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-5">

                <!-- Notifications -->
                <button class="relative rounded-xl p-2 text-slate-500 transition hover:bg-slate-100 hover:text-blue-600"
                        aria-label="Notifications">

                    <i data-lucide="bell" class="h-6 w-6"></i>

                    <span class="absolute right-1 top-1 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white bg-red-500 text-[9px] font-bold text-white">
                        3
                    </span>
                </button>

                <!-- User Profile -->
                <div class="flex items-center gap-3 border-l border-slate-200 pl-5">

                    <img src="https://ui-avatars.com/api/?name=Admin&background=eff6ff&color=1e40af"
                         class="h-10 w-10 rounded-full"
                         alt="Admin">

                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-slate-800">
                            System Admin
                        </p>

                        <p class="text-xs text-slate-500">
                            admin@example.com
                        </p>
                    </div>

                </div>

            </div>

        </header>