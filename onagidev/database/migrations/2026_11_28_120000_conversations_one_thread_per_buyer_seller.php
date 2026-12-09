<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['listing_id']);
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_profile_id']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique(['buyer_id', 'listing_id']);
        });

        $duplicateGroups = DB::table('conversations')
            ->select('buyer_id', 'seller_profile_id', DB::raw('COUNT(*) as conversation_count'))
            ->groupBy('buyer_id', 'seller_profile_id')
            ->having('conversation_count', '>', 1)
            ->get();

        foreach ($duplicateGroups as $group) {
            $conversations = DB::table('conversations')
                ->where('buyer_id', $group->buyer_id)
                ->where('seller_profile_id', $group->seller_profile_id)
                ->orderByDesc('last_message_at')
                ->orderByDesc('id')
                ->get();

            $keeper = $conversations->first();
            $duplicates = $conversations->slice(1);

            foreach ($duplicates as $duplicate) {
                DB::table('messages')
                    ->where('conversation_id', $duplicate->id)
                    ->update(['conversation_id' => $keeper->id]);

                DB::table('conversations')->where('id', $duplicate->id)->delete();
            }
        }

        Schema::table('conversations', function (Blueprint $table) {
            $table->unique(['buyer_id', 'seller_profile_id'], 'conversations_buyer_seller_unique');
            $table->foreign('listing_id')->references('id')->on('listings')->cascadeOnDelete();
            $table->foreign('buyer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('seller_profile_id')->references('id')->on('seller_profiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['listing_id']);
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_profile_id']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conversations_buyer_seller_unique');
            $table->unique(['buyer_id', 'listing_id']);
            $table->foreign('listing_id')->references('id')->on('listings')->cascadeOnDelete();
            $table->foreign('buyer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('seller_profile_id')->references('id')->on('seller_profiles')->cascadeOnDelete();
        });
    }
};