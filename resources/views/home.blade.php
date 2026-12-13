@extends('layouts.app')
  
@section('title',"home")

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">
            Latest Articles
        </h2>
        <p class="mt-2 text-sm text-slate-500">
            Explore our latest tutorials and articles.
        </p>
    </div>

    <!-- Article 1 -->
    <x-card>
        <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
            Laravel
        </span>

        <h2 class="mt-4 text-xl font-bold text-slate-800">
            <a href="{{route('article')}}" class="transition hover:text-indigo-600">
                Start Work with Laravel
            </a>
        </h2>

        <p class="mt-3 leading-7 text-slate-500">
            Learn how to install Laravel and start building your first web application.
        </p>

        <a href="" class="mt-5 inline-block font-semibold text-indigo-600 hover:text-indigo-800">
            Read More →
        </a>
    </x-card>
    <!-- Article 2 -->
    <article class="mb-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
            Blade
        </span>

        <h2 class="mt-4 text-xl font-bold text-slate-800">
            <a href="{{route('article')}}" class="transition hover:text-blue-600">
                Blade Template Engine
            </a>
        </h2>

        <p class="mt-3 leading-7 text-slate-500">
            Learn how to create reusable layouts and components using Laravel Blade.
        </p>

        <a href="" class="mt-5 inline-block font-semibold text-blue-600 hover:text-blue-800">
            Read More →
        </a>
    </article>
@endsection



 