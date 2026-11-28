<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->string('building_name', 200)->nullable()->after('town');
            $table->string('building_address', 500)->nullable()->after('building_name');
            $table->decimal('latitude', 10, 7)->nullable()->after('building_address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('floor', 30)->nullable()->after('longitude');
            $table->string('shop_number', 40)->nullable()->after('floor');
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'building_name',
                'building_address',
                'latitude',
                'longitude',
                'floor',
                'shop_number',
            ]);
        });
    }
};