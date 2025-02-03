@props(['label'])

<label class="select">
    <span class="label">{{ $label }}</span>
    <select>
        {{ $slot }}
    </select>
</label>