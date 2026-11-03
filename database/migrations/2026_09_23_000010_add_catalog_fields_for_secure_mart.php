<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Databases cloned from sister shops may already carry parent_id.
        $hasParent = Schema::hasColumn('categories', 'parent_id');

        Schema::table('categories', function (Blueprint $table) use ($hasParent) {
            if (! $hasParent) {
                $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->cascadeOnDelete();
            }
            $table->string('icon', 40)->nullable()->after('image');
            $table->string('banner')->nullable()->after('icon');
            $table->boolean('is_featured')->default(false)->after('sort_order');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('name');
            $table->string('badge', 30)->nullable()->after('image');
            $table->json('colors')->nullable()->after('badge');
            $table->json('sizes')->nullable()->after('colors');
            $table->boolean('is_featured')->default(false)->after('is_hot_deal');
            $table->boolean('is_flash_sale')->default(false)->after('is_featured');
            $table->boolean('is_new_arrival')->default(false)->after('is_flash_sale');
            $table->boolean('is_best_seller')->default(false)->after('is_new_arrival');
            $table->boolean('is_premium')->default(false)->after('is_best_seller');
            $table->boolean('is_wholesale')->default(false)->after('is_premium');
            $table->boolean('is_imported')->default(false)->after('is_wholesale');
            $table->boolean('is_made_in_bd')->default(false)->after('is_imported');
            $table->boolean('is_gift_idea')->default(false)->after('is_made_in_bd');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle', 'badge', 'colors', 'sizes', 'is_featured', 'is_flash_sale', 'is_new_arrival',
                'is_best_seller', 'is_premium', 'is_wholesale', 'is_imported', 'is_made_in_bd', 'is_gift_idea',
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['icon', 'banner', 'is_featured']);
        });
    }
};
