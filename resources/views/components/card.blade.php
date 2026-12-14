
@props([
    'title',
    'url',
    'category',
    'caption',
    'isNew' => false
])

<div class="card">

    @if($isNew)
        <span class="badge new">New</span>
    @else
        <span class="badge">{{ $category }}</span>
    @endif

    <h2>
        <a href="{{ $url }}">{{ $title }}</a>
    </h2>

    <p>{{ $caption }}</p>

    <a href="{{ $url }}">More →</a>

</div>
