<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cover_aspect', 32)->default('banner-standard')->after('cover_path');
        });

        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->string('cover_aspect', 32)->default('banner-standard')->after('cover_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('cover_aspect');
        });

        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropColumn('cover_aspect');
        });
    }
};