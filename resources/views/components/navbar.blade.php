<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-[960px] flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight hover:text-gray-300">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-1 md:gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm whitespace-nowrap hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm whitespace-nowrap hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300' }}">
                    Courses
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm whitespace-nowrap text-gray-300 hover:bg-gray-800">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm whitespace-nowrap hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm whitespace-nowrap hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
