
@props(['name', 'label', 'type' => 'text', 'value' => ''])

{{-- Form group container --}}
<div class="mb-5">

    {{-- Input label --}}
    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-medium text-gray-700"
    >
        {{ $label }}
    </label>

    {{-- Form input field --}}
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}
        class="w-full rounded-md border border-gray-300 bg-white px-4 py-2
               text-gray-800 outline-none transition
               focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    >

    {{-- Display validation error --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
