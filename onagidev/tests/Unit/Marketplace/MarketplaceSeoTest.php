<?php

namespace Tests\Unit\Marketplace;

use App\Support\Marketplace\MarketplaceSeo;
use PHPUnit\Framework\TestCase;

class MarketplaceSeoTest extends TestCase
{
    public function test_clip_shortens_long_descriptions(): void
    {
        $long = str_repeat('word ', 40);

        $clipped = MarketplaceSeo::clip($long, 80);

        $this->assertLessThanOrEqual(80, mb_strlen($clipped));
        $this->assertStringEndsWith('…', $clipped);
    }

    public function test_clip_strips_html(): void
    {
        $this->assertSame('Hello world', MarketplaceSeo::clip('<p>Hello <strong>world</strong></p>'));
    }
}