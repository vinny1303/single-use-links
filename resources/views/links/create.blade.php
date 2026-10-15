<x-layout>
    <div class="mx-auto max-w-xl px-4 py-12">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Create a link</h1>

        <form method="POST" action="{{ route('links.store') }}"
              class="space-y-5 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="label" class="mb-1 block text-sm font-medium text-gray-700">
                    Label <span class="text-gray-400">(optional, only you see this)</span>
                </label>
                <input type="text" name="label" id="label" value="{{ old('label') }}"
                       placeholder="e.g. WiFi password for Tom"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @error('label')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="expires_in" class="mb-1 block text-sm font-medium text-gray-700">
                    Expires in
                </label>
                <select name="expires_in" id="expires_in" required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="1">1h</option>
                    <option value="24" selected>24h</option>
                    <option value="168">168h</option>
                </select>
                @error('expires_in')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="mb-1 block text-sm font-medium text-gray-700">Secret</label>
                <textarea name="content" id="content" rows="6" required autocomplete="off"
                          class="w-full rounded-md border border-gray-300 px-3 py-2 font-mono text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                    Password <span class="text-gray-400">(optional, later required to reveal secret)</span>
                </label>
                <input type="password" name="password" id="password" value="{{ old('password') }}"
                       placeholder="*********"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('links.index') }}" class="text-sm text-gray-600 hover:underline">← Back to links</a>
                <button type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Create link
                </button>
            </div>
        </form>
    </div>
</x-layout>