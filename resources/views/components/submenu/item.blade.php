@props(['label', 'route'])

<a href="{{ $route ?? '' }}" class="btn btn-outline join-item">{{ $label }}</a>