 <main class="p-5 md:p-8">

            <!-- Page Title -->
            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-slate-800 sm:hidden">
                    Dashboard
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Welcome back! Here's an overview of your system.
                </p>
            </div>


            <!-- Statistics Cards -->
            @include("panel.partials.MainWrappe.subMain.statisticsCards")


            <!-- Recent Activities -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <!-- Card Header -->
                <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Recent Activities
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            Latest events recorded in the system
                        </p>
                    </div>

                    <a href="#"
                       class="inline-flex items-center justify-center gap-2 rounded-lg border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50">

                        View Full Report
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>

                    </a>

                </div>


                <!-- Table -->
                @include("panel.partials.MainWrappe.subMain.table")
            </section>

        </main>
        