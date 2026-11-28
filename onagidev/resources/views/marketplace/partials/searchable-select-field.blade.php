@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'placeholder' => 'Select…',
    'searchPlaceholder' => 'Search…',
    'required' => false,
    'options' => [],
    'selectedValue' => '',
    'showRequiredMark' => false,
])

@php
    $selectedValue = (string) old($name, $selectedValue);
    $optionsList = collect($options)->map(function ($row) {
        if (is_array($row)) {
            return [
                'value' => (string) ($row['value'] ?? ''),
                'label' => (string) ($row['label'] ?? ''),
            ];
        }

        return ['value' => '', 'label' => ''];
    })->filter(fn (array $row) => $row['value'] !== '')->values();
    $selectedRow = $optionsList->firstWhere('value', $selectedValue);
    $triggerText = $selectedRow['label'] ?? $placeholder;
    $inputId = $id !== '' ? $id : $name;
    $pickerId = $inputId.'-picker';
@endphp

<div class="mp-field mp-searchable-select-field">
    @if ($label !== '')
        <label for="{{ $inputId }}">
            {{ $label }}@if ($showRequiredMark) @include('marketplace.partials.required-mark') @endif
        </label>
    @endif

    <div
        id="{{ $pickerId }}"
        class="mp-searchable-select"
        data-mp-searchable-select
        data-placeholder="{{ $placeholder }}"
        data-options='@json($optionsList)'
    >
        <input
            type="hidden"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ $selectedValue }}"
            @if ($required) required @endif
        >
        <button
            type="button"
            class="mp-searchable-select-trigger"
            aria-haspopup="listbox"
            aria-expanded="false"
            aria-controls="{{ $pickerId }}-list"
        >
            <span class="mp-searchable-select-trigger-label">{{ $triggerText }}</span>
            <span class="mp-searchable-select-trigger-caret" aria-hidden="true">▾</span>
        </button>
        <div class="mp-searchable-select-panel" hidden>
            <input
                type="search"
                class="mp-input mp-searchable-select-search"
                placeholder="{{ $searchPlaceholder }}"
                autocomplete="off"
                aria-label="{{ $searchPlaceholder }}"
            >
            <ul
                id="{{ $pickerId }}-list"
                class="mp-searchable-select-list"
                role="listbox"
                aria-label="{{ $label ?: $placeholder }}"
            ></ul>
        </div>
    </div>

    @error($name)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
</div>

@once
    @push('scripts')
        @include('marketplace.partials.searchable-select-script')
    @endpush
@endonce