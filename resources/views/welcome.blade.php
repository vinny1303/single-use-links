<x-layout>
    {{-- Hero --}}
    <section class="hero min-h-[calc(100vh-8rem)]">
        <div class="hero-content text-center">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold">Welcome</h1>
                <p class="py-6 text-base-content/70 text-lg">
                    Here you can do stuff.
                </p>

                <div class="flex flex-wrap justify-center gap-3">
                    @guest
                        <a href="/register" class="btn btn-primary">Get started</a>
                        <a href="/login" class="btn btn-ghost">Log in</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
</x-layout>