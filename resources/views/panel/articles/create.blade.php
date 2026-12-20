@extends('layouts.admin')
@section('title',"Create")
@section('pageTitle',"Create Article")
@section('content')
    <main class="p-4 sm:p-6">
        <h4 class="mb-6 block text-xl font-bold text-indigo-600 sm:hidden">Dashboard</h4>
        <div class="grid grid-cols-1">
            <div class="col-span-1 lg:col-span-1">
                <div class="h-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 py-4 font-semibold text-slate-800">
                        Add new Article
                    </div>

                    <div class="space-y-4 p-5">

                        <div class="rounded-xl bg-white p-6 shadow-sm">
                            <form action="{{route('article.store')}}" method="POST">
                                @csrf
                                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                                    Add Text Input
                                </label>

                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    placeholder="Enter some text..."
                                    class="mb-4 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                >
                                @error("title")
                                    <p class="my-2 text-md text-red-600">{{ $message }}</p>
                                @enderror

                                <input
                                    type="submit"
                                    value="Submit"
                                    class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                >
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection