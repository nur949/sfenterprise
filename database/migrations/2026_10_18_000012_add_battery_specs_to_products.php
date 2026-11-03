<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand', 60)->nullable()->after('subtitle')->index();
            $table->string('series', 80)->nullable()->after('brand')->index();
            $table->unsignedSmallInteger('voltage')->nullable()->after('series');
            $table->unsignedSmallInteger('capacity_ah')->nullable()->after('voltage')->index();
            $table->unsignedTinyInteger('plates')->nullable()->after('capacity_ah');
            $table->string('technology', 40)->nullable()->after('plates');
            $table->boolean('dry_charged')->default(false)->after('technology');
            $table->unsignedTinyInteger('warranty_months')->nullable()->after('dry_charged');
            $table->string('terminal_layout', 30)->nullable()->after('warranty_months');
            $table->unsignedSmallInteger('cca')->nullable()->after('terminal_layout');
            $table->unsignedSmallInteger('length_mm')->nullable()->after('cca');
            $table->unsignedSmallInteger('width_mm')->nullable()->after('length_mm');
            $table->unsignedSmallInteger('height_mm')->nullable()->after('width_mm');
            $table->decimal('weight_kg', 5, 1)->nullable()->after('height_mm');
            $table->string('recommended_for')->nullable()->after('weight_kg');

            // Priced service options offered on the product page; null means not offered.
            $table->decimal('exchange_discount', 10, 2)->nullable()->after('recommended_for');
            $table->decimal('acid_fill_price', 10, 2)->nullable()->after('exchange_discount');
            $table->decimal('install_price', 10, 2)->nullable()->after('acid_fill_price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['brand']);
            $table->dropIndex(['series']);
            $table->dropIndex(['capacity_ah']);
            $table->dropColumn([
                'brand', 'series', 'voltage', 'capacity_ah', 'plates', 'technology', 'dry_charged', 'warranty_months',
                'terminal_layout', 'cca', 'length_mm', 'width_mm', 'height_mm', 'weight_kg', 'recommended_for',
                'exchange_discount', 'acid_fill_price', 'install_price',
            ]);
        });
    }
};
