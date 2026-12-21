@props(['role'])

@php
    $variant = match ($role) {
        'admin' => 'sp-badge-accent',
        'staff' => 'sp-badge-warning',
        default => '',
    };
@endphp

<span {{ $attributes->merge(['class' => 'sp-badge ' . $variant]) }}>
    {{ __('sportiva.roles.' . $role) }}
</span>
