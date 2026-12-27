@props(['name', 'label'])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    {{ $slot }}
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
