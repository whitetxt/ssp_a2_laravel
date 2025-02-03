@props(['label', 'checked' => false])

<label class="fieldset-label">
    <input {{ $attributes->merge(['class' => 'checkbox', 'type' => 'checkbox']) }} />
    {{ $label }}
</label>