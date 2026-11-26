<?php

use App\Models\Category;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('listings', 'legacy_category_id')) {
            if (Schema::hasColumn('listings', 'category_id')) {
                Schema::table('listings', function (Blueprint $table) {
                    $table->dropColumn('category_id');
                });
            }

            Schema::table('listings', function (Blueprint $table) {
                $table->string('category_id', 191)->nullable()->after('seller_profile_id');
            });
        } elseif ($this->hasIntegerCategoryId()) {
            $this->dropCategoryForeignKeyAndIndex();

            Schema::table('listings', function (Blueprint $table) {
                $table->unsignedBigInteger('legacy_category_id')->nullable()->after('seller_profile_id');
            });

            DB::table('listings')->update(['legacy_category_id' => DB::raw('category_id')]);

            Schema::table('listings', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });

            Schema::table('listings', function (Blueprint $table) {
                $table->string('category_id', 191)->nullable()->after('legacy_category_id');
            });
        } elseif (! Schema::hasColumn('listings', 'category_id')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->string('category_id', 191)->nullable()->after('seller_profile_id');
            });
        }

        $this->ensureCatalogueColumns();

        $catalogue = app(CategoryCatalogue::class);
        $version = $catalogue->catalogueVersion();

        if (Schema::hasColumn('listings', 'legacy_category_id')) {
            $slugToId = Schema::hasTable('categories')
                ? Category::query()->pluck('slug', 'id')
                : collect();

            foreach (DB::table('listings')->select(['id', 'legacy_category_id'])->cursor() as $row) {
                $slug = $slugToId[$row->legacy_category_id] ?? null;
                $categoryId = null;
                if ($slug) {
                    $categoryId = $catalogue->findNodeIdBySlug($slug)
                        ?? $catalogue->findRootBySlug($slug)['id'] ?? null;
                }

                $listingType = $categoryId ? $catalogue->listingTypeFor($categoryId) : 'product';

                DB::table('listings')->where('id', $row->id)->update([
                    'category_id' => $categoryId ?? 'electronics.computers.business-laptops',
                    'category_catalogue_version' => $version,
                    'listing_type' => $listingType ?? 'product',
                    'listing_attributes' => json_encode([]),
                    'price_mode' => null,
                    'currency' => 'KES',
                ]);
            }

            Schema::table('listings', function (Blueprint $table) {
                $table->dropColumn('legacy_category_id');
            });
        }

        DB::table('listings')->whereNull('category_id')->update([
            'category_id' => 'electronics.computers.business-laptops',
            'category_catalogue_version' => $version,
            'listing_type' => DB::raw("COALESCE(listing_type, 'product')"),
            'listing_attributes' => json_encode([]),
            'currency' => 'KES',
        ]);

        $this->ensureIndexes();
    }

    public function down(): void
    {
        // Irreversible without restoring integer category FK data.
    }

    private function hasIntegerCategoryId(): bool
    {
        if (! Schema::hasColumn('listings', 'category_id')) {
            return false;
        }

        try {
            return Schema::getColumnType('listings', 'category_id') !== 'string';
        } catch (\Throwable) {
            return true;
        }
    }

    private function dropCategoryForeignKeyAndIndex(): void
    {
        try {
            Schema::table('listings', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
            });
        } catch (\Throwable) {
            // FK may already be removed (partial migration).
        }

        try {
            Schema::table('listings', function (Blueprint $table) {
                $table->dropIndex('listings_category_id_county_id_index');
            });
        } catch (\Throwable) {
            // Index may already be removed (partial migration).
        }
    }

    private function ensureCatalogueColumns(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (! Schema::hasColumn('listings', 'category_catalogue_version')) {
                $table->string('category_catalogue_version', 40)->nullable()->after('category_id');
            }
            if (! Schema::hasColumn('listings', 'listing_type')) {
                $table->string('listing_type', 30)->nullable()->after('category_catalogue_version');
            }
            if (! Schema::hasColumn('listings', 'listing_attributes')) {
                $table->json('listing_attributes')->nullable()->after('listing_type');
            }
            if (! Schema::hasColumn('listings', 'price_mode')) {
                $table->string('price_mode', 30)->nullable()->after('listing_attributes');
            }
            if (! Schema::hasColumn('listings', 'currency')) {
                $table->string('currency', 3)->default('KES')->after('price_mode');
            }
            if (! Schema::hasColumn('listings', 'payment_basis')) {
                $table->string('payment_basis', 30)->nullable()->after('currency');
            }
        });
    }

    private function ensureIndexes(): void
    {
        foreach ([
            'listings_category_id_index' => fn (Blueprint $table) => $table->index('category_id'),
            'listings_listing_type_index' => fn (Blueprint $table) => $table->index('listing_type'),
            'listings_category_id_county_id_index' => fn (Blueprint $table) => $table->index(['category_id', 'county_id']),
        ] as $name => $callback) {
            try {
                Schema::table('listings', $callback);
            } catch (\Throwable) {
                // Index may already exist.
            }
        }
    }
};