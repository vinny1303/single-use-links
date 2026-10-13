<x-layout>
    <div class="mx-auto max-w-xl px-4 py-12">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-gray-900">Your link is ready yay</h1>
            @if ($link->label)
                <p class="mt-1 text-sm text-gray-500">{{ $link->label }}</p>
            @endif

            <label for="share-url" class="mt-6 mb-1 block text-sm font-medium text-gray-700">
                Share this link
            </label>
            <div class="flex gap-2">
                <input id="share-url" type="text" readonly
                       value="{{ route('reveal.show', $link->token) }}"
                       onclick="this.select()"
                       class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 font-mono text-sm text-gray-800">
                <button type="button" id="copy-btn"
                        class="shrink-0 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Copy
                </button>
            </div>

            <p class="mt-4 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                ⚠️ This link can only be opened <strong>once</strong>. After that, the secret is gone.
            </p>

            <a href="{{ route('links.index') }}" class="mt-6 inline-block text-sm text-gray-600 hover:underline">
                ← Back to all links
            </a>
        </div>
    </div>

    <script>
        document.getElementById('copy-btn').addEventListener('click', async (event) => {
            const button = event.currentTarget;
            const url = document.getElementById('share-url').value;

            await navigator.clipboard.writeText(url);

            button.textContent = 'Copied!';
            setTimeout(() => button.textContent = 'Copy', 2000);
        });
    </script>
</x-layout>