@extends('layouts.admin')

@section('title',"Dashboard")
@section('pageTitle',"Dashboard")
@section('content')

    <!-- Content Area -->
    <main class="p-4 sm:p-6">

        <h4 class="mb-6 block text-xl font-bold text-indigo-600 sm:hidden">
            Dashboard
        </h4>
       

        <div class="grid grid-cols-1">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <span class="font-bold">Recent Activities</span>

                    
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full whitespace-nowrap text-left">

                        <thead class="bg-slate-50 text-sm text-slate-600">
                            <tr>
                                <th class="px-5 py-4 font-semibold">ID</th>
                                <th class="px-5 py-4 font-semibold">Title</th>
                                <th class="px-5 py-4 font-semibold">Category</th>
                                <th class="px-5 py-4 font-semibold">Caption</th>
                                <th class="px-5 py-4 font-semibold">Is New</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-sm">

                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">#1001</td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs text-white">
                                            A
                                        </div>
                                        <span>Ali Ahmadi</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">Website Registration</td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600">
                                        Successful
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">A few minutes ago</td>
                            </tr>

                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">#1002</td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-cyan-500 text-xs text-white">
                                            S
                                        </div>
                                        <span>Sara Mohammadi</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">Monthly Subscription Purchase</td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600">
                                        Successful
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">2 hours ago</td>
                            </tr>

                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">#1003</td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-500 text-xs text-white">
                                            R
                                        </div>
                                        <span>Reza Karimi</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">Login Attempt</td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">
                                        Failed
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">5 hours ago</td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </main>

@endsection