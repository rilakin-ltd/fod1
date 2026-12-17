@php
    $rating = max(0, min(5, (float) ($rating ?? 0)));
    $size = $size ?? 'md';
    $label = $label ?? number_format($rating, 1).' out of 5';
@endphp
<span class="mp-star-rating mp-star-rating--{{ $size }}" title="{{ $label }}" aria-label="{{ $label }}">
    @for ($i = 1; $i <= 5; $i++)
        @php
            $filled = $rating >= ($i - 0.25);
            $half = ! $filled && $rating >= ($i - 0.75);
        @endphp
        <i
            data-lucide="star"
            class="mp-star {{ $filled ? 'is-filled' : ($half ? 'is-half' : '') }}"
            aria-hidden="true"
        ></i>
    @endfor
</span>