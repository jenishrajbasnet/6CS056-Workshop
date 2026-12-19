<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight">Training Institute</a>
        <div class="flex flex-wrap items-center gap-1">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">Students</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
