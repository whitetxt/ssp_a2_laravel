@props(['label'])

<fieldset class="fieldset">
    <legend class="fieldset-legend">{{ $label }}</legend>
    <textarea {{ $attributes->merge(['class' => 'textarea textarea-bordered', 'placeholder' => $label]) }}></textarea>
</fieldset>