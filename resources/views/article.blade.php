@extends('layouts.app')
  @section('title',"article")
@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">
            Latest Articles
        </h2>
        <p class="mt-2 text-sm text-slate-500">
            Explore our latest tutorials and articles.
        </p>
        <p class="mt-2 text-sm text-slate-500">
            Explore our latest tutorials and articles.
        </p>
        <a href="{{route('home')}}" class="mt-5 inline-block font-semibold text-blue-600 hover:text-blue-800">
            Back to Home
        </a>
    </div>
@endsection

        