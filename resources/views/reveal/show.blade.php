<x-layout>
    <div class="mx-auto max-w-xl px-4 py-16">
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-center shadow-sm">
            <div class="text-4xl">🔒</div>

            <h1 class="mt-4 text-2xl font-semibold text-gray-900">Haha Oh Junge</h1>
            <p class="mt-2 text-sm text-gray-600">
                Someone sent you a secret. You can only view it <strong>once</strong>,
                so make sure you're ready before you open it.
            </p>

            <form method="POST" action="{{ route('reveal.open', $link->token) }}" class="mt-6">
                @csrf

                @if($link->requiresPassword())
                    <input type="password" name="password" id="password" value="{{ old('password') }}"
                       placeholder="*********"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                @endif
                <button type="submit"
                        class="mt-6 rounded-md bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Open secret
                </button>
            </form>
        </div>
    </div>
</x-layout>