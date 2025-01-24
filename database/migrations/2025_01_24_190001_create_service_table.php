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
        Schema::create('services', function (Blueprint $table) {
            $table->id('service_id'); // You can use this if you prefer auto-incrementing primary key
            $table->unsignedBigInteger('service_provider_id');
            $table->unsignedBigInteger('consumer_id');
            $table->integer('rating')->nullable(); 
            $table->enum('status', ['pending', 'accepted', 'completed', 'rejected'])->default('pending');
            $table->text('review')->nullable();
            $table->timestamps();

            $table->foreign('service_provider_id')->references('id')->on('users');
            $table->foreign('consumer_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};