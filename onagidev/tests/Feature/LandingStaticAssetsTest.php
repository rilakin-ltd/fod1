<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingStaticAssetsTest extends TestCase
{
    public function test_landing_hero_image_is_served_from_public_path(): void
    {
        $response = $this->get('/landingpage/imgs/brian-kungu-rmvuk5sWP7c-unsplash.jpg');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_landing_hero_image_rejects_invalid_filenames(): void
    {
        $this->get('/landingpage/imgs/../.env')->assertNotFound();
        $this->get('/landingpage/imgs/missing.jpg')->assertNotFound();
    }

    public function test_marketplace_logo_is_served_from_public_images(): void
    {
        $response = $this->get('/images/lunamart-logo.png');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
    }

    public function test_marketplace_favicon_png_is_served(): void
    {
        $response = $this->get('/images/lunamart-favicon-32.png');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
    }
}