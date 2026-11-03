<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// The client's dealer list has shops with an address but no mobile number on file.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dealers', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('dealers')->whereNull('phone')->update(['phone' => '']);

        Schema::table('dealers', function (Blueprint $table) {
            $table->string('phone', 20)->nullable(false)->change();
        });
    }
};
