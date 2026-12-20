<?php

namespace App\Support\Marketplace;

use App\Enums\ListingCondition;
use App\Enums\PriceType;
use App\Models\Listing;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Collection;

final class MarketplaceSeo
{
    public static function clip(?string $text, int $max = 158): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '');

        if ($text === '') {
            return '';
        }

        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, max(1, $max - 1))).'…';
    }

    public static function title(string $primary): string
    {
        $suffix = (string) config('marketplace.short_name', 'LunaMart');

        return $primary.' | '.$suffix;
    }

    public static function defaultDescription(): string
    {
        return (string) config('marketplace.seo.default_description');
    }

    public static function defaultImage(): string
    {
        $configured = config('marketplace.seo.default_image');
        if (is_string($configured) && $configured !== '') {
            return self::absoluteUrl($configured);
        }

        return self::absoluteUrl((string) config('marketplace.favicon', 'images/lunamart-favicon-32.png'));
    }

    public static function logoImageUrl(): string
    {
        $configured = config('marketplace.seo.logo_image');
        if (is_string($configured) && $configured !== '') {
            return self::absoluteUrl($configured);
        }

        return self::defaultImage();
    }

    /**
     * @return array<string, mixed>
     */
    public static function logoImageObject(): array
    {
        return [
            '@type' => 'ImageObject',
            'url' => self::logoImageUrl(),
            'width' => (int) config('marketplace.seo.logo_width', 512),
            'height' => (int) config('marketplace.seo.logo_height', 512),
        ];
    }

    /**
     * Public origin for marketplace assets and JSON-LD (subdomain in production).
     */
    public static function marketplaceOrigin(): string
    {
        if (filter_var(config('domains.routing_enabled'), FILTER_VALIDATE_BOOLEAN)) {
            $configured = rtrim((string) config('domains.marketplace_url', ''), '/');
            if ($configured !== '') {
                return $configured;
            }
        }

        $prefix = trim((string) config('domains.marketplace_path_prefix', 'marketplace'), '/');

        return $prefix !== ''
            ? rtrim(url($prefix), '/')
            : rtrim(url('/'), '/');
    }

    public static function absoluteUrl(string $url): string
    {
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        $path = '/'.ltrim($url, '/');

        return self::marketplaceOrigin().$path;
    }

    /** Absolute URL for a file under Laravel public/ (logo, favicon, OG image). */
    public static function publicAsset(?string $relativePath, string $default = 'images/lunamart-favicon-32.png'): string
    {
        $relativePath = trim((string) ($relativePath ?? $default));
        if ($relativePath === '') {
            $relativePath = $default;
        }

        return self::absoluteUrl($relativePath);
    }

    public static function organizationId(): string
    {
        return self::marketplaceOrigin().'/#organization';
    }

    public static function websiteId(): string
    {
        return self::marketplaceOrigin().'/#website';
    }

    public static function marketplaceRoute(string $name, array $parameters = []): string
    {
        if (filter_var(config('domains.routing_enabled'), FILTER_VALIDATE_BOOLEAN)) {
            $root = self::marketplaceOrigin();
            $path = parse_url(route($name, $parameters, absolute: false), PHP_URL_PATH) ?? '/';

            return rtrim($root, '/').($path === '/' ? '' : $path);
        }

        return route($name, $parameters, absolute: true);
    }

    /**
     * @param  array<int, string>  $queryKeys
     */
    public static function routeWithQuery(string $routeName, Request $request, array $queryKeys): string
    {
        $query = collect($queryKeys)
            ->mapWithKeys(fn (string $key) => [$key => $request->query($key)])
            ->filter(fn ($value) => $value !== null && $value !== '');

        if ($request->query('sort') === 'newest') {
            $query->forget('sort');
        }

        $page = (int) $request->query('page', 1);
        if ($page > 1) {
            $query['page'] = $page;
        }

        return route($routeName, $query->all(), absolute: true);
    }

    /**
     * @return array{title_primary: string, description: string, canonical: string, robots: string}
     */
    public static function productsIndexMeta(
        Request $request,
        string $query,
        ?string $categoryName,
        ?string $countyName,
        ?string $conditionValue,
    ): array {
        $conditionLabel = null;
        if ($conditionValue) {
            $conditionLabel = ListingCondition::tryFrom($conditionValue)?->label();
        }

        $headlineParts = array_filter([
            $query !== '' ? '“'.$query.'”' : null,
            $categoryName,
            $countyName ? $countyName.' County' : null,
        ]);

        $titlePrimary = $headlineParts !== []
            ? implode(' · ', $headlineParts).' - Kenya marketplace'
            : 'Products & services for sale in Kenya';

        $descriptionBits = ['Find deals from verified Kenyan sellers on '.config('marketplace.short_name', 'LunaMart').'.'];
        if ($query !== '') {
            $descriptionBits[] = 'Results matching '.$query.'.';
        }
        if ($categoryName) {
            $descriptionBits[] = 'Category: '.$categoryName.'.';
        }
        if ($countyName) {
            $descriptionBits[] = 'Located in '.$countyName.' County.';
        }
        if ($conditionLabel) {
            $descriptionBits[] = 'Condition: '.$conditionLabel.'.';
        }
        $descriptionBits[] = 'Filter by county, category, and price.';

        return [
            'title_primary' => $titlePrimary,
            'description' => self::clip(implode(' ', $descriptionBits), 165),
            'canonical' => self::routeWithQuery('marketplace.products.index', $request, [
                'q', 'category_id', 'category', 'county_id', 'condition', 'sort',
            ]),
            'robots' => self::robotsForProductsIndex($request),
        ];
    }

    public static function robotsForProductsIndex(Request $request): string
    {
        if ((int) $request->query('page', 1) > 1) {
            return 'noindex, follow';
        }

        return (string) config('marketplace.seo.robots', 'index, follow');
    }

    public static function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => self::websiteId(),
            'name' => (string) config('marketplace.seo.site_name', config('marketplace.name')),
            'url' => self::marketplaceOrigin(),
            'description' => self::defaultDescription(),
            'inLanguage' => str_replace('_', '-', (string) config('marketplace.seo.locale', 'en_KE')),
            'image' => self::defaultImage(),
            'publisher' => ['@id' => self::organizationId()],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => self::marketplaceRoute('marketplace.products.index').'?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function organizationSchema(): array
    {
        $siteName = (string) config('marketplace.seo.site_name', config('marketplace.name'));

        return [
            '@type' => 'Organization',
            '@id' => self::organizationId(),
            'name' => $siteName,
            'alternateName' => (string) config('marketplace.short_name', 'LunaMart'),
            'url' => self::marketplaceOrigin(),
            'description' => self::defaultDescription(),
            'logo' => self::logoImageObject(),
            'image' => self::defaultImage(),
            'parentOrganization' => [
                '@type' => 'Organization',
                'name' => (string) config('marketplace.organization.parent', 'Forum for Onagi Development'),
                'alternateName' => (string) config('marketplace.organization.parent_short', 'FOD'),
            ],
        ];
    }

    public static function organizationGraph(): array
    {
        return array_merge(['@context' => 'https://schema.org'], self::organizationSchema());
    }

    /**
     * @return array<string, mixed>
     */
    public static function webPageSchema(string $name, string $description, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $name,
            'description' => self::clip($description, 500),
            'isPartOf' => ['@id' => self::websiteId()],
            'about' => ['@id' => self::organizationId()],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => self::defaultImage(),
                'width' => (int) config('marketplace.seo.og_image_width', 1200),
                'height' => (int) config('marketplace.seo.og_image_height', 630),
            ],
            'inLanguage' => str_replace('_', '-', (string) config('marketplace.seo.locale', 'en_KE')),
        ];
    }

    /**
     * @return array<int, array{name: string, url: string}>
     */
    public static function sitemapEntries(): array
    {
        $entries = [
            ['name' => 'Home', 'url' => self::marketplaceRoute('marketplace.home')],
            ['name' => 'Products', 'url' => self::marketplaceRoute('marketplace.products.index')],
            ['name' => 'Categories', 'url' => self::marketplaceRoute('marketplace.categories.index')],
            ['name' => 'Shops', 'url' => self::marketplaceRoute('marketplace.shops.index')],
            ['name' => 'Locations', 'url' => self::marketplaceRoute('marketplace.locations.index')],
        ];

        foreach (array_keys((array) config('marketplace.static_pages', [])) as $slug) {
            $entries[] = [
                'name' => (string) $slug,
                'url' => self::marketplaceRoute('marketplace.pages.show', ['slug' => $slug]),
            ];
        }

        return $entries;
    }

    /**
     * @param  array<int, array{name: string, url?: string|null}>  $items
     */
    public static function breadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach ($items as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (! empty($item['url'])) {
                $entry['item'] = $item['url'];
            }
            $elements[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

  /**
     * @param  AbstractPaginator<int, Listing>|Collection<int, Listing>  $listings
     */
    public static function itemListFromListings(AbstractPaginator|Collection $listings, string $name): ?array
    {
        if ($listings->isEmpty()) {
            return null;
        }

        $elements = [];
        foreach ($listings as $index => $listing) {
            /** @var Listing $listing */
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('marketplace.products.show', $listing->slug, absolute: true),
                'name' => $listing->title,
            ];
        }

        $total = $listings instanceof AbstractPaginator ? $listings->total() : $listings->count();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $name,
            'numberOfItems' => $total,
            'itemListElement' => $elements,
        ];
    }

    public static function listingSchema(Listing $listing): array
    {
        $listing->loadMissing(['county', 'sellerProfile', 'images']);

        $url = route('marketplace.products.show', $listing->slug, absolute: true);
        $images = $listing->images
            ->sortBy('sort_order')
            ->map(fn ($image) => $image->url())
            ->filter()
            ->values()
            ->all();

        $cover = $listing->coverUrl();
        if ($cover && ! in_array($cover, $images, true)) {
            array_unshift($images, $cover);
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $listing->isService() ? 'Service' : 'Product',
            'name' => $listing->title,
            'description' => self::clip($listing->description, 500),
            'url' => $url,
            'image' => $images !== [] ? $images : array_filter([$cover]),
            'category' => $listing->catalogueCategoryName(),
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Kenya',
            ],
        ];

        if ($listing->county?->name) {
            $schema['contentLocation'] = [
                '@type' => 'Place',
                'name' => trim($listing->town.' '.$listing->county->name.', Kenya'),
            ];
        }

        if ($listing->sellerProfile) {
            $schema['brand'] = [
                '@type' => 'Brand',
                'name' => $listing->sellerProfile->display_name,
            ];
            $schema['seller'] = [
                '@type' => 'Organization',
                'name' => $listing->sellerProfile->display_name,
                'url' => route('marketplace.shops.show', $listing->sellerProfile->slug, absolute: true),
            ];
        }

        if (! $listing->isService() && $listing->price !== null && $listing->price_type !== PriceType::Contact) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'priceCurrency' => $listing->currency ?: (string) config('marketplace.currency', 'KES'),
                'price' => number_format((float) $listing->price, 2, '.', ''),
                'availability' => $listing->isInStock()
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
            ];
        }

        return $schema;
    }

    public static function sellerProfileSchema(SellerProfile $shop): array
    {
        $shop->loadMissing(['county', 'user']);

        $url = route('marketplace.shops.show', $shop->slug, absolute: true);
        $types = $shop->isServiceOriented()
            ? ['LocalBusiness', 'ProfessionalService']
            : ['Store', 'LocalBusiness'];

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $types,
            'name' => $shop->display_name,
            'description' => self::clip($shop->description ?: $shop->seller_type->label().' in Kenya'),
            'url' => $url,
            'image' => array_filter([$shop->publicAvatarUrl(), $shop->publicCoverUrl()]),
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Kenya',
            ],
        ];

        if ($shop->county?->name || $shop->town) {
            $schema['address'] = [
                '@type' => 'PostalAddress',
                'addressLocality' => $shop->town,
                'addressRegion' => $shop->county?->name,
                'addressCountry' => 'KE',
            ];
        }

        if ($shop->latitude && $shop->longitude) {
            $schema['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $shop->latitude,
                'longitude' => $shop->longitude,
            ];
        }

        $avg = $shop->averageRating();
        $reviewCount = (int) ($shop->reviews_count ?? 0);
        if ($avg !== null && $reviewCount > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $avg, 1),
                'reviewCount' => $reviewCount,
            ];
        }

        return $schema;
    }
}