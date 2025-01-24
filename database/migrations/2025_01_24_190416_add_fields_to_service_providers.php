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
        Schema::table('service_providers', function (Blueprint $table) {
            $table->decimal('starting_price', 10, 2)->nullable();
            $table->decimal('per_hour_charge', 10, 2)->nullable();
            $table->boolean('is_per_hour')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn(['starting_price', 'per_hour_charge', 'is_per_hour']);
        });
    }
};