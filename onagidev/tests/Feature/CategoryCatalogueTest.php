<?php

namespace Tests\Feature;

use App\Services\Marketplace\CategoryCatalogue;
use Tests\TestCase;

class CategoryCatalogueTest extends TestCase
{
    public function test_validate_command_passes(): void
    {
        $this->artisan('marketplace:validate-category-catalogue')
            ->assertSuccessful();
    }

    public function test_catalogue_indexes_vehicle_sedan_leaf(): void
    {
        $catalogue = app(CategoryCatalogue::class);
        $form = $catalogue->formForCategory('vehicles.cars.sedans');

        $this->assertNotNull($form);
        $this->assertSame('product', $form['listing_type']);
        $this->assertArrayHasKey('mileage', $form['category_fields']);
    }

    public function test_browse_leaf_ids_include_descendants(): void
    {
        $catalogue = app(CategoryCatalogue::class);
        $leaves = $catalogue->browseLeafIds('vehicles');

        $this->assertContains('vehicles.cars.sedans', $leaves);
    }

    public function test_catalogue_meta_version_is_present(): void
    {
        $catalogue = app(CategoryCatalogue::class);

        $this->assertNotEmpty($catalogue->catalogueVersion());
        $this->assertNotEmpty($catalogue->index()['roots']);
    }
}