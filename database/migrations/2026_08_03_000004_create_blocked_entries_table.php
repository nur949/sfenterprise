<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocked_entries', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('ip'); // ip | device
            $table->string('value')->index();
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->unique(['type', 'value']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('device_id')->nullable()->after('ip')->index();
        });

        Schema::table('incomplete_orders', function (Blueprint $table) {
            $table->string('device_id')->nullable()->after('ip')->index();
        });
    }

    public function down(): void
    {
        Schema::table('incomplete_orders', fn (Blueprint $t) => $t->dropColumn('device_id'));
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('device_id'));
        Schema::dropIfExists('blocked_entries');
    }
};
