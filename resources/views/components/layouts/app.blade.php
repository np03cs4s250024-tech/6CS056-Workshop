
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    {{-- Load Tailwind CSS and JavaScript through Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    {{-- Navigation bar --}}
    <x-navbar />

    {{-- Main page content --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6">

        {{-- Display success or error messages --}}
        <x-alert />

        {{-- Display page-specific content --}}
        {{ $slot }}

    </main>

    {{-- Footer --}}
    <x-footer />

</body>
</html>
