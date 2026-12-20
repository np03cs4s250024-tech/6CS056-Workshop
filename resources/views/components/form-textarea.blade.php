
@props(['name', 'label', 'value' => ''])

{{-- Form group container --}}
<div class="mb-5">

    {{-- Textarea label --}}
    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-medium text-gray-700"
    >
        {{ $label }}
    </label>

    {{-- Textarea input field --}}
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes }}
        class="w-full min-h-28 resize-y rounded-md border border-gray-300
               bg-white px-4 py-2 text-gray-800 outline-none transition
               focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    >{{ old($name, $value) }}</textarea>

    {{-- Display validation error --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
