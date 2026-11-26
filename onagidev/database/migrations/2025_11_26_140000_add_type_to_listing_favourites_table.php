<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->string('type', 20)->default('bookmark')->after('listing_id');
        });

        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'listing_id']);
            $table->unique(['user_id', 'listing_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'listing_id', 'type']);
            $table->unique(['user_id', 'listing_id']);
            $table->dropColumn('type');
        });
    }
};