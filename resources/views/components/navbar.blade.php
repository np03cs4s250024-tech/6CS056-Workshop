
<nav class="bg-gray-900 text-white px-4 py-4 shadow-md">

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row
                items-center justify-between gap-4">

        {{-- Application brand --}}
        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-wide hover:text-blue-300 transition">
            Training Institute
        </a>

        {{-- Navigation links and authentication options --}}
        <div class="flex flex-col md:flex-row items-center gap-3 md:gap-5">

            @auth

                {{-- Students navigation link --}}
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('students.*')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Students
                </a>

                {{-- Courses navigation link --}}
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('courses.*')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Courses
                </a>

                {{-- Logged-in user information --}}
                <span class="text-sm text-gray-300">
                    Welcome, {{ Auth::user()->name }}
                </span>

                {{-- Logout form --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2
                                   rounded-md hover:bg-red-700
                                   transition cursor-pointer">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                {{-- Login link --}}
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-gray-300
                          hover:bg-gray-700 hover:text-white transition">
                    Login
                </a>

                {{-- Register link --}}
                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-4 py-2
                          rounded-md hover:bg-blue-700 transition">
                    Register
                </a>

            @endguest

        </div>

    </div>

</nav>
