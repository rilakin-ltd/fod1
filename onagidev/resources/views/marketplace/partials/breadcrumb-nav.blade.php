@php
    /** @var array<int, array{name: string, url?: string|null}> $items */
    $items = $items ?? [];
@endphp
@if ($items !== [])
    <nav class="mp-breadcrumb-nav" aria-label="Breadcrumb">
        <ol class="mp-breadcrumb mp-breadcrumb-list">
            @foreach ($items as $item)
                <li>
                    @if (! empty($item['url']))
                        <a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
                    @else
                        <span aria-current="page">{{ $item['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif