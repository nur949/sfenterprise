<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('headline');
            $table->string('sub_headline')->nullable();
            $table->string('video_url')->nullable();
            $table->longText('content')->nullable();
            $table->text('features')->nullable(); // one benefit per line
            $table->decimal('offer_price', 12, 2)->nullable(); // overrides product price when set
            $table->string('cta_text')->default('অর্ডার করতে চাই');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
