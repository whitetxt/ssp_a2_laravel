@props(['value', 'label'])

<fieldset class="fieldset w-full">
    <legend class="fieldset-legend">{{ $label }}</legend>
    <input {{ $attributes->merge(['class' => 'input w-full', 'value' => $value ?? '']) }} />
</fieldset>