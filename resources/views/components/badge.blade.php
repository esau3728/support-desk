@props(['value'])

<span class="badge badge-{{ $value->value }}">{{ $value->label() }}</span>
