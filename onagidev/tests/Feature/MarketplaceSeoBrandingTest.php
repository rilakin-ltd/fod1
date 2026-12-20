<?php

namespace Tests\Feature;

use App\Support\Marketplace\MarketplaceSeo;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class MarketplaceSeoBrandingTest extends TestCase
{
    public function test_public_asset_accepts_null_config_and_uses_fallback(): void
    {
        Config::set('domains.routing_enabled', true);
        Config::set('domains.marketplace_url', 'https://lunamart.onagidev.net');

        $url = MarketplaceSeo::publicAsset(null, 'images/lunamart-favicon-32.png');

        $this->assertSame('https://lunamart.onagidev.net/images/lunamart-favicon-32.png', $url);
    }

    public function test_absolute_image_urls_use_configured_marketplace_origin(): void
    {
        Config::set('domains.routing_enabled', true);
        Config::set('domains.marketplace_url', 'https://lunamart.onagidev.net');

        $url = MarketplaceSeo::absoluteUrl('images/lunamart-og.jpg');

        $this->assertSame('https://lunamart.onagidev.net/images/lunamart-og.jpg', $url);
    }

    public function test_organization_schema_uses_marketplace_host_and_logo(): void
    {
        Config::set('domains.routing_enabled', true);
        Config::set('domains.marketplace_url', 'https://lunamart.onagidev.net');

        $org = MarketplaceSeo::organizationSchema();
        $logo = MarketplaceSeo::logoImageObject();

        $this->assertSame('Organization', $org['@type']);
        $this->assertSame('LunaMart', $org['name']);
        $this->assertSame('https://lunamart.onagidev.net', $org['url']);
        $this->assertStringContainsString('lunamart-logo-512.png', $logo['url']);
        $this->assertSame(512, $logo['width']);
        $this->assertStringContainsString('lunamart.onagidev.net/images/lunamart-og.jpg', MarketplaceSeo::defaultImage());
    }

    public function test_marketplace_sitemap_is_available(): void
    {
        $response = $this->get(route('marketplace.sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(MarketplaceSeo::marketplaceRoute('marketplace.home'), false);
    }

    public function test_og_image_asset_is_served(): void
    {
        $response = $this->get('/images/lunamart-og.jpg');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
    }
}