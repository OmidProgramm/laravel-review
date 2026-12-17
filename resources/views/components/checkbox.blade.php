
@props([
    'name',
    'label',
    'value' => '1',
    'checked' => false,
    'required' => false,
])

<div class="mb-5 flex items-center gap-3">

    <input
        type="checkbox"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($checked)
        @required($required)
        class="h-5 w-5 cursor-pointer rounded border-slate-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500"
    >

    <label for="{{ $name }}"
        class="cursor-pointer text-sm font-medium text-slate-700">
        {{ $label }}
    </label>

</div>

@error($name)
    <p class="mb-5 text-sm text-red-600">{{ $message }}</p>
@enderror
