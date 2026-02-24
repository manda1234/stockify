<nav class="bg-white border-b px-6 py-3 flex justify-between">
    <div class="font-semibold">
        @yield('title')
    </div>

    <div class="flex items-center gap-4">
        <span>{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-600">Logout</button>
        </form>
    </div>
</nav>
