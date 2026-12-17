
@props([
    'name',
    'label',
    'required' => false,
])

<div class="mb-5">

    <label for="{{ $name }}"
        class="mb-2 block text-sm font-bold text-slate-700">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-700 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100"
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
