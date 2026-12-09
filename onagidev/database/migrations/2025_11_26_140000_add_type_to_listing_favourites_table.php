<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('listing_favourites', 'type')) {
            Schema::table('listing_favourites', function (Blueprint $table) {
                $table->string('type', 20)->default('bookmark')->after('listing_id');
            });
        }

        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['listing_id']);
        });

        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'listing_id']);
            $table->unique(['user_id', 'listing_id', 'type']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('listing_id')->references('id')->on('listings')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['listing_id']);
        });

        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'listing_id', 'type']);
            $table->unique(['user_id', 'listing_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('listing_id')->references('id')->on('listings')->cascadeOnDelete();
        });

        Schema::table('listing_favourites', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};