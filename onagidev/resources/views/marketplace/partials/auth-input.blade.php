@props([
    'id',
    'name',
    'type' => 'text',
    'icon',
    'label',
    'placeholder' => null,
    'value' => '',
    'required' => true,
    'autocomplete' => null,
    'autofocus' => false,
])

@php
    $placeholder = $placeholder ?? $label;
@endphp

<div class="mp-field mp-field--auth">
    <label class="mp-auth-field-label" for="{{ $id }}">{{ $label }}</label>
    <div class="mp-input-icon-wrap">
        <span class="mp-input-icon" aria-hidden="true">
            <i data-lucide="{{ $icon }}"></i>
        </span>
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            class="mp-input mp-input--auth"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($autofocus) autofocus @endif
        >
    </div>
    @error($name)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
</div>