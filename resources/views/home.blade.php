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
        <x-slot:title>laravel</x-slot:title>
        <x-slot:articleLink>Start Work with Laravel</x-slot:articleLink>
        <x-slot:cardParagraph>Learn how to install Laravel and start building your first web application.</x-slot:cardParagraph>
         <x-slot:readMore>Read More →</x-slot:readMore>
    </x-card>
    <!-- Article 2 -->
    <x-card>
        <x-slot:title>Blade</x-slot:title>
        <x-slot:articleLink>Blade Template Engine</x-slot:articleLink>
        <x-slot:cardParagraph>Learn how to install Laravel and start building your first web application.</x-slot:cardParagraph>
         <x-slot:readMore>Read More →</x-slot:readMore>
    </x-card>

@endsection



 