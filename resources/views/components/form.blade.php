
@props([
    'action' => '',
    'crudMethod' => '',
    'buttonText' => 'Submit',
])

<div class="min-h-screen flex items-center justify-center bg-slate-100 p-5">

    <form
        action="{{ $action }}"
        method="POST"
        class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg"
    >
        @csrf
        @if($crudMethod !== '')
            @method($crudMethod)
        @endif

        <h2 class="mb-6 text-2xl font-bold text-slate-800">
            Create Slider
        </h2>

        {{ $slot }}
        <button
            type="submit"
            class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700 active:scale-95"
        >
            {{ $buttonText }}
        </button>

    </form>

</div>
