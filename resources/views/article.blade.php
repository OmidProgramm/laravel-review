
@extends('layouts.app')

@section('container')
    <div class="container">

        <h2>{{$article["title"]}}</h2>
            <x-card
                :is-new="$article['is_new']"
                :title="$article['title']"
                :caption="$article['caption']"
                :category="$article['category']"
                :url="route('article.show', $article['id'])"
            />

    </div>

@endsection
