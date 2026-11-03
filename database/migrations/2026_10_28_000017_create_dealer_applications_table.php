<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dealer_applications', function (Blueprint $table) {
            $table->id();
            $table->string('business_name', 150);
            $table->string('business_address');
            $table->string('owner_name', 120);
            $table->string('phone', 20);
            $table->string('other_brands')->nullable();
            $table->string('bank_name', 120);
            $table->string('bank_branch', 120);
            $table->string('account_name', 120);
            // Encrypted cast, so the column holds ciphertext.
            $table->text('account_number');
            $table->string('routing_number', 20)->nullable();
            // Private disk paths, served only to admins.
            $table->string('photo_path');
            $table->string('trade_license_path');
            $table->string('nid_path');
            $table->boolean('has_nearby_dealer');
            $table->string('nearby_dealer_location')->nullable();
            $table->string('experience', 60);
            $table->string('nominee1_name', 120);
            $table->string('nominee1_phone', 20);
            $table->string('nominee1_address');
            $table->string('nominee2_name', 120);
            $table->string('nominee2_phone', 20);
            $table->string('nominee2_address');
            $table->string('status', 20)->default('new');
            $table->timestamp('mailed_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dealer_applications');
    }
};
