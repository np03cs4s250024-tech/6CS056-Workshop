
<x-layouts.app title="Login">

    <h1>Login</h1>

    <p>Please log in to access the Training Institute system.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <x-form-input
            name="email"
            label="Email Address"
            type="email"
            required
        />

        <x-form-input
            name="password"
            label="Password"
            type="password"
            required
        />

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

</x-layouts.app>
