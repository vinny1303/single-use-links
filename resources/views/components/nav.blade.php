<nav class="w-full bg-white border-b border-gray-200">
    <div class="mx-auto max-w-5xl px-4">
        <div class="flex h-12 items-center justify-between">

            <div class="hidden md:flex items-center gap-1 text-sm">
                <a href="/" class="rounded px-2 py-1 text-gray-600 hover:bg-gray-100 hover:text-gray-900">Home</a>
                <a href="/links" class="rounded px-2 py-1 text-gray-600 hover:bg-gray-100 hover:text-gray-900">Links</a>
            </div>

            <div class="hidden md:flex items-center gap-2 text-sm">
                @guest
                    <a href="/login" class="rounded px-3 py-1 text-gray-700 hover:bg-gray-100">Login</a>
                    <a href="/register" class="rounded bg-violet-600 px-3 py-1 text-white hover:bg-violet-700">Register</a>
                @endguest
                @auth
                    <form method="POST" action="/logout">
                        @csrf
                        @method('DELETE')
                        <button class="rounded px-3 py-1 text-gray-700 hover:bg-gray-100">Logout</button>
                    </form>
                @endauth
            </div>

            <details class="relative md:hidden">
                <summary class="list-none cursor-pointer rounded p-1 text-gray-600 hover:bg-gray-100 [&::-webkit-details-marker]:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </summary>
                <div class="absolute right-0 z-20 mt-2 w-44 rounded-md border border-gray-200 bg-white p-1 text-sm shadow">
                    <a href="/" class="block rounded px-2 py-1.5 text-gray-700 hover:bg-gray-100">Home</a>
                    <a href="/links">Links</a>
                    <hr class="my-1 border-gray-200">
                    @guest
                        <a href="/login" class="block rounded px-2 py-1.5 text-gray-700 hover:bg-gray-100">Login</a>
                        <a href="/register" class="block rounded px-2 py-1.5 text-violet-700 hover:bg-violet-50">Register</a>
                    @endguest
                    @auth
                        <form method="POST" action="/logout">
                            @csrf
                            @method('DELETE')
                            <button class="w-full text-left rounded px-2 py-1.5 text-gray-700 hover:bg-gray-100">Logout</button>
                        </form>
                    @endauth
                </div>
            </details>

        </div>
    </div>
</nav>