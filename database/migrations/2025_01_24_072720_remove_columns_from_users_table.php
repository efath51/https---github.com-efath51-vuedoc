<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'service_type',
                'service_description',
                'service_location',
                'address',
                'phone_number',
                'full_name',
                'last_activity'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('service_type')->nullable();
            $table->text('service_description')->nullable();
            $table->string('service_location')->nullable();
            $table->string('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('full_name')->nullable();
            $table->timestamp('last_activity')->nullable();
        });
    }
};