<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dealers', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name', 120);
            $table->string('contact_name', 100)->nullable();
            $table->string('phone', 20);
            $table->string('phone_alt', 20)->nullable();
            $table->string('district', 60)->index();
            $table->string('area', 100)->nullable();
            $table->string('address');
            $table->string('map_url', 500)->nullable();
            $table->string('brands', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'district', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dealers');
    }
};
