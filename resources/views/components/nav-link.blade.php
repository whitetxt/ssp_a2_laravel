@props(['active'])

@php
$classes = 'btn btn-outline btn-primary';
if ($active ?? false) {
$classes .= ' btn-active';
}
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>