@props([
    "name" => "required"
])

@error("$name")
    <p class="text-sm text-red-400">{{ $message }}</p>
@enderror