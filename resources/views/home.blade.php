
@extends('layouts.app')

@section('container')

    <div class="container">

        <h2>Last Article</h2>

        @foreach ($articles as $article)

            <x-card
                :is-new="$article['is_new']"
                :title="$article['title']"
                :caption="$article['caption']"
                :category="$article['category']"
                :url="route('article.show', $article['id'])"
            />

        @endforeach

    </div>

@endsection
