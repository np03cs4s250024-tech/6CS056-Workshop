
<x-layouts.app title="Login">

    {{-- Login card container --}}
    <div class="mx-auto my-10 w-full max-w-md rounded-xl border border-gray-200 bg-white p-8 shadow-md">

        {{-- Page heading --}}
        <h1 class="mb-2 text-2xl font-bold text-gray-800">
            Login
        </h1>

        {{-- Page description --}}
        <p class="mb-6 text-sm text-gray-600">
            Please log in to access the Training Institute system.
        </p>

        {{-- Login form --}}
        <form action="{{ route('login') }}" method="POST" class="space-y-5">

            @csrf

            {{-- Email field --}}
            <x-form-input
                name="email"
                label="Email Address"
                type="email"
                required
            />

            {{-- Password field --}}
            <x-form-input
                name="password"
                label="Password"
                type="password"
                required
            />

            {{-- Login button --}}
            <button
                type="submit"
                class="w-full rounded-md bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300"
            >
                Login
            </button>

        </form>

        {{-- Register page link --}}
        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a
                href="{{ route('register') }}"
                class="font-medium text-blue-600 hover:text-blue-800"
            >
                Register here
            </a>
        </p>

    </div>

</x-layouts.app>
