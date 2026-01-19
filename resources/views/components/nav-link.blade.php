@props(['active'])

@php
$classes = ($active ?? false)
            ? 'kid-nav-link kid-nav-link-active'
            : 'kid-nav-link';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
