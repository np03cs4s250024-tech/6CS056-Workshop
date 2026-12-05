
<x-layouts.app title="Register">

    <h1>Create an Account</h1>

    <p>Register to access the Training Institute system.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <x-form-input
            name="name"
            label="Full Name"
            type="text"
            required
        />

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

        <x-form-input
            name="password_confirmation"
            label="Confirm Password"
            type="password"
            required
        />

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</x-layouts.app>
