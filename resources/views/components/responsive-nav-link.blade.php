@props(['active'])

@php
$classes = ($active ?? false)
            ? 'kid-nav-link kid-nav-link-active block w-full'
            : 'kid-nav-link block w-full';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
