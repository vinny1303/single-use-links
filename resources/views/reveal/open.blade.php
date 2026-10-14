<x-layout>
    <div class="mx-auto max-w-xl px-4 py-16">
        <div class="rounded-lg border border-gray-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold text-gray-900">And the secret is:</h1>

            <pre class="mt-4 whitespace-pre-wrap break-words rounded-md bg-gray-50 p-4 font-mono text-sm text-gray-800">{{ $content }}</pre>

            <p class="mt-6 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                ⚠️ This secret has now been deleted. Copy it somewhere safe if you need it, because you can't open this link again.
            </p>
        </div>
    </div>
</x-layout>