<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Thana for the dealer filter, and Bangla / alternate spellings so search works in both languages.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dealers', function (Blueprint $table) {
            $table->string('thana', 60)->nullable()->after('district');
            $table->text('keywords')->nullable()->after('brands');

            $table->index(['district', 'thana']);
        });
    }

    public function down(): void
    {
        Schema::table('dealers', function (Blueprint $table) {
            $table->dropIndex(['district', 'thana']);
            $table->dropColumn(['thana', 'keywords']);
        });
    }
};
