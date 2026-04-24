<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            if (!Schema::hasColumn('likes', 'user_id')) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('likes', 'post_id')) {
                $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('likes', 'unique_user_post')) {
                $table->unique(['user_id', 'post_id']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['user_id']);
            $table->dropForeignKeyIfExists(['post_id']);
            $table->dropUniqueIfExists('likes_user_id_post_id_unique');
            $table->dropColumnIfExists('user_id');
            $table->dropColumnIfExists('post_id');
        });
    }
};
