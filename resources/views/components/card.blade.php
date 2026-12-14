<article class="mb-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
        {{ $title }}
    </span>
    <h2 class="mt-4 text-xl font-bold text-slate-800">
        <a href="{{ route('article') }}">{{$articleLink}}</a>
    </h2>
    <p class="mt-3 leading-7 text-slate-500">{{$cardParagraph}}</p>

   <a href="" class="mt-5 inline-block font-semibold text-indigo-600">{{$readMore}}</a>
    {{ $slot }}

</article>