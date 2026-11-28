@php
    /** @var list<array{id: string, name: string, has_children?: bool, children?: list}> $children */
@endphp
<div class="mp-products-category-flyout" role="group">
    @foreach ($children as $child)
        @php
            $childParams = array_merge($preserve, ['category_id' => $child['id']]);
            $childActive = ! empty($activeCategoryId)
                && \App\Support\Marketplace\CategoryCatalog::isAncestorOrSelf($child['id'], (string) $activeCategoryId);
            $nested = $child['children'] ?? [];
            if ($nested === [] && ($child['has_children'] ?? false)) {
                $nested = \App\Support\Marketplace\CategoryCatalog::directChildrenForBrowse($child['id']);
            }
            $hasNested = $nested !== [];
        @endphp
        <div class="mp-products-category-flyout-item {{ $hasNested ? 'has-children' : '' }}">
            <a
                href="{{ route('marketplace.products.index', $childParams) }}"
                class="mp-products-category-flyout-link {{ $childActive ? 'is-active' : '' }}"
            >
                <span>{{ $child['name'] }}</span>
                @if ($hasNested)
                    <span class="mp-products-category-chevron" aria-hidden="true">&rsaquo;</span>
                @endif
            </a>
            @if ($hasNested)
                @include('marketplace.browse.partials.products-category-flyout', [
                    'children' => $nested,
                    'preserve' => $preserve,
                    'activeCategoryId' => $activeCategoryId,
                ])
            @endif
        </div>
    @endforeach
</div>