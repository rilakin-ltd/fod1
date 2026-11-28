@props([
    'url' => '',
    'title' => '',
    'text' => '',
    'label' => 'Share',
    'class' => 'mp-save-btn',
])

<button
    type="button"
    class="{{ $class }} mp-share-trigger"
    data-mp-share-open
    data-share-url="{{ $url }}"
    data-share-title="{{ $title }}"
    data-share-text="{{ $text !== '' ? $text : $title }}"
    aria-haspopup="dialog"
    aria-controls="mp-share-sheet"
>
    <i data-lucide="share-2" style="width:17px;height:17px;" aria-hidden="true"></i>
    <span>{{ $label }}</span>
</button>