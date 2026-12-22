@props(['value'])

<label {{ $attributes->merge(['class' => 'sp-label']) }}>
    {{ $value ?? $slot }}
</label>
