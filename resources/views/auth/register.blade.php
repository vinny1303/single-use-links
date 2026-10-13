<x-layout>
    <div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-10">
        <div class="card w-full max-w-md bg-base-100 shadow-xl border border-base-300">
            <div class="card-body gap-4">

                {{-- Header --}}
                <div class="text-center">
                    <h1 class="text-3xl font-bold">Create an account</h1>
                    <p class="text-sm text-base-content/60 mt-1">
                        Sign up to get started in just a minute.
                    </p>
                </div>

                <form method="POST" action="/register" class="flex flex-col gap-4">
                    @csrf

                    {{-- Name --}}
                    <div class="flex flex-col gap-1">
                        <label for="name" class="text-sm font-medium">Name</label>
                        <label class="input input-bordered w-full">
                            <svg class="h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <input id="name" type="text" name="name" value="John"
                                   placeholder="John Doe" autocomplete="name" required />
                        </label>
                        <x-forms.error name="name" />
                    </div>

                    {{-- Email --}}
                    <div class="flex flex-col gap-1">
                        <label for="email" class="text-sm font-medium">Email</label>
                        <label class="input input-bordered w-full">
                            <svg class="h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input id="email" type="email" name="email" value="John@john.de"
                                   placeholder="you@example.com" autocomplete="email" required />
                        </label>
                        <x-forms.error name="email" />
                    </div>

                    {{-- Password --}}
                    <div class="flex flex-col gap-1">
                        <label for="password" class="text-sm font-medium">Password</label>
                        <label class="input input-bordered w-full">
                            <svg class="h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="password" type="password" name="password" value="password"
                                   placeholder="••••••••" autocomplete="new-password" required />
                        </label>
                        <x-forms.error name="password" />
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-2">
                        Register
                    </button>
                </form>

                <div class="divider text-xs my-0">OR</div>

                <p class="text-center text-sm">
                    Already have an account?
                    <a href="/login" class="link link-primary font-medium">Log in</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>