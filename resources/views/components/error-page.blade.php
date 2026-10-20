@props(['code', 'title', 'icon' => '⚠️'])

<x-layout>
    <div class="mx-auto max-w-xl px-4 py-16">
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-center shadow-sm">
            <div class="text-5xl">{{ $icon }}</div>
            <p class="mt-4 text-sm font-medium text-gray-400">Error {{ $code }}</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">{{ $title }}</h1>
            <div class="mt-3 text-sm text-gray-600">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layout>