
<x-layouts.app title="Register">

    {{-- Register card container --}}
    <div class="mx-auto my-10 w-full max-w-md rounded-xl border border-gray-200 bg-white p-8 shadow-md">

        {{-- Page heading --}}
        <h1 class="mb-2 text-2xl font-bold text-gray-800">
            Create an Account
        </h1>

        {{-- Page description --}}
        <p class="mb-6 text-sm text-gray-600">
            Register to access the Training Institute system.
        </p>

        {{-- Registration form --}}
        <form action="{{ route('register') }}" method="POST" class="space-y-5">

            @csrf

            {{-- Full name field --}}
            <x-form-input
                name="name"
                label="Full Name"
                type="text"
                required
            />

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

            {{-- Confirm password field --}}
            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                required
            />

            {{-- Register button --}}
            <button
                type="submit"
                class="w-full rounded-md bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300"
            >
                Register
            </button>

        </form>

        {{-- Login page link --}}
        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a
                href="{{ route('login') }}"
                class="font-medium text-blue-600 hover:text-blue-800"
            >
                Login here
            </a>
        </p>

    </div>

</x-layouts.app>
