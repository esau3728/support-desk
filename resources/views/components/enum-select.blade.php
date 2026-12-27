@props(['name', 'options', 'selected' => null, 'any' => null])

<select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
    @if ($any) <option value="">{{ $any }}</option> @endif
    @foreach ($options as $option)
        <option value="{{ $option->value }}" @selected(old($name, $selected?->value) === $option->value)>{{ $option->label() }}</option>
    @endforeach
</select>
