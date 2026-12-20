
@props(['type' => 'success'])

{{-- Check whether a session message exists --}}
@if(session($type))
    {{-- Display the alert message using Tailwind CSS --}}
    <div class="mb-4 rounded-lg border border-green-200
                bg-green-50 px-4 py-3 text-green-800">
        {{ session($type) }}
    </div>
@endif
