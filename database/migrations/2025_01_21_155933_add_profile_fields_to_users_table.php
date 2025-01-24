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
        Schema::table('users', function (Blueprint $table) {
            // Fields for service providers
            $table->string('service_type')->nullable();
            $table->text('service_description')->nullable();
            $table->string('service_location')->nullable();
        
            // Fields for consumers
            $table->string('address')->nullable();
            $table->string('phone_number')->nullable();
        
            // Full name field (shared by both roles)
            $table->string('full_name')->nullable();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
