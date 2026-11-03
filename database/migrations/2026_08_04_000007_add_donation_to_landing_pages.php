<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->string('type')->default('product')->after('id'); // product | donation
            $table->foreignId('product_id')->nullable()->change();
            $table->decimal('goal_amount', 14, 2)->nullable()->after('offer_price');
            $table->decimal('raised_amount', 14, 2)->default(0)->after('goal_amount');
            $table->string('preset_amounts')->nullable()->after('raised_amount'); // csv: 100,500,1000
            $table->unsignedInteger('donor_count')->default(0)->after('preset_amounts');
        });
    }

    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn(['type', 'goal_amount', 'raised_amount', 'preset_amounts', 'donor_count']);
        });
    }
};
