<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('counties', function (Blueprint $table) {
            $table->char('iebc_code', 3)->nullable()->unique()->after('id');
        });

        Schema::create('constituencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('county_id')->constrained()->cascadeOnDelete();
            $table->char('iebc_code', 3)->unique();
            $table->string('name');
            $table->string('slug');
            $table->timestamps();

            $table->unique(['county_id', 'slug']);
        });

        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->foreignId('constituency_id')
                ->nullable()
                ->after('county_id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('constituency_id');
        });

        Schema::dropIfExists('constituencies');

        Schema::table('counties', function (Blueprint $table) {
            $table->dropColumn('iebc_code');
        });
    }
};