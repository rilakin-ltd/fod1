@php
    $inputId = $id ?? 'file';
    $inputName = $name ?? $inputId;
    $labelText = $label ?? 'Upload image';
    $hint = $hint ?? 'Drag and drop an image here, or click to browse.';
    $variant = $variant ?? 'default';
    $accept = $accept ?? 'image/jpeg,image/png,image/webp';
    $previewId = $previewId ?? $inputId . '-dropzone-preview';
@endphp
<div class="mp-field mp-dropzone-field" data-dropzone-for="{{ $inputId }}">
    <label for="{{ $inputId }}">{{ $labelText }}</label>
    @if (!empty($slot))
        {{ $slot }}
    @endif
    <div
        class="mp-dropzone mp-dropzone--{{ $variant }}"
        id="{{ $inputId }}-dropzone"
        tabindex="0"
        role="button"
        aria-label="{{ $labelText }}: {{ $hint }}"
    >
        <input
            id="{{ $inputId }}"
            name="{{ $inputName }}"
            type="file"
            accept="{{ $accept }}"
            class="mp-dropzone-input"
        >
        <p class="mp-dropzone-title">Drag &amp; drop image here</p>
        <p class="mp-dropzone-hint">{{ $hint }}</p>
        <p class="mp-dropzone-filename" data-dropzone-filename hidden></p>
    </div>
    @error($inputName)<p class="mp-field-error">{{ $message }}</p>@enderror
    <div id="{{ $previewId }}" class="mp-account-photo-preview @if($variant === 'cover') mp-account-photo-preview--cover @endif mp-dropzone-preview" hidden></div>
</div>