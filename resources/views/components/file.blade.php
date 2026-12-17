
@props([
    'name',
    'label',
    'accept' => '*/*',
    'required' => false,
    'multiple' => false,
])

<div class="mb-5">

    <label for="{{ $name }}"
        class="mb-2 block text-sm font-bold text-slate-700">
        {{ $label }}
    </label>

    <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        accept="{{ $accept }}"
        @required($required)
        @multiple($multiple)
        class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-indigo-600 file:px-5 file:py-3 file:font-semibold file:text-white hover:file:bg-indigo-700"
    >

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
{{-- 
SELECT MULTIPLE FILES
<x-file
    name="documents"
    label="Upload Documents"
    accept=".pdf,.doc,.docx"
    multiple
/>
--}}
