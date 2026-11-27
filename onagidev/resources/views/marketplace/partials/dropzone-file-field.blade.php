@php
    $inputId = $id ?? 'file';
    $inputName = $name ?? $inputId;
    $labelText = $label ?? 'Upload image';
    $hint = $hint ?? 'Drag and drop an image here, or click to browse.';
    $variant = $variant ?? 'default';
    $accept = $accept ?? 'image/jpeg,image/png,image/webp';
    $previewId = $previewId ?? $inputId . '-dropzone-preview';
    $crop = $crop ?? null;
    $aspectField = $aspectField ?? null;
@endphp
<div
    class="mp-field mp-dropzone-field"
    data-dropzone-for="{{ $inputId }}"
    @if($crop) data-crop-mode="{{ $crop }}" @endif
    @if($aspectField) data-crop-aspect-field="{{ $aspectField }}" @endif
>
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
        @if ($crop === 'avatar')
            <p class="mp-dropzone-hint">You can crop to a square (1:1) after choosing an image.</p>
        @elseif ($crop === 'cover')
            <p class="mp-dropzone-hint">Choose a banner shape and crop before uploading.</p>
        @endif
        <p class="mp-dropzone-filename" data-dropzone-filename hidden></p>
    </div>
    @error($inputName)<p class="mp-field-error">{{ $message }}</p>@enderror
    <div id="{{ $previewId }}" class="mp-account-photo-preview @if($variant === 'cover') mp-account-photo-preview--cover @endif mp-dropzone-preview" hidden></div>
</div>