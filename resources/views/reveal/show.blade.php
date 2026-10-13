<x-layout>

    <h1>Haha Oh Junge</h1>

    <form method="POST" action="{{ route("reveal.open", $link->token) }}">
        @csrf
        <button type="submit">Open secret</button>
    </form>
</x-layout>