<nav class="w-full bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <a href="{{ route('home') }}"
               class="text-xl font-bold tracking-wide hover:text-blue-300">
                Student Course App
            </a>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3">

                @guest
                    <a href="{{ route('register') }}"
                       class="rounded-md px-3 py-2 hover:bg-gray-700
                       {{ request()->routeIs('register') ? 'bg-gray-700 text-blue-300' : '' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="rounded-md px-3 py-2 hover:bg-gray-700
                       {{ request()->routeIs('login') ? 'bg-gray-700 text-blue-300' : '' }}">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('students.index') }}"
                       class="rounded-md px-3 py-2 hover:bg-gray-700
                       {{ request()->routeIs('students.*') ? 'bg-gray-700 text-blue-300' : '' }}">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       class="rounded-md px-3 py-2 hover:bg-gray-700
                       {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-blue-300' : '' }}">
                        Courses
                    </a>

                    <span class="px-2 text-sm text-gray-300">
                        Welcome, {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700 cursor-pointer">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
