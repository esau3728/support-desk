@props(['name'])

<span {{ $attributes->class('avatar') }} aria-hidden="true">{{ Str::of($name)->explode(' ')->take(2)->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))->implode('') }}</span>
