@props(['label'])

<label class="select">
    <span class="label">{{ $label }}</span>
    <select {{ $attributes->merge(['class' => 'select']) }}>
        {{ $slot }}
    </select>
</label>