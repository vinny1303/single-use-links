<x-layout>
    <div class="mx-auto max-w-3xl px-4 py-12">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">Your links</h1>
            <a href="{{ route('links.create') }}"
               class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                + New single-use link
            </a>
        </div>

        <table class="w-full overflow-hidden rounded-lg border border-gray-200 bg-white text-left text-sm shadow-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Label</th>
                    <th class="px-4 py-3 font-medium">Created</th>
                    <th class="px-4 py-3 font-medium">Expires in</th>
                    <th class="px-4 py-3 font-medium">Viewed at</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($links as $link)
                    <tr>
                        <td class="px-4 py-3">{{ $link->label ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $link->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $link->expires_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $link->viewed_at?->diffForHumans() ?? " - " }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $link->status() }}</td>
                        <td class="px4 py-3">
                            <form method="POST" action="/links/{{ $link->id }}">
                                @csrf
                                @method("DELETE")

                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-8 text-center text-gray-500">
                            No links yet. Create your first one!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>