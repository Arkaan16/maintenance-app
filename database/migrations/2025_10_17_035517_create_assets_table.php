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
        if (!Schema::hasTable('assets')) {
            Schema::create('assets', function (Blueprint $table) {
                $table->id();
                $table->string('asset_tag')->unique();
                $table->string('serial_number')->nullable();
                $table->date('purchase_date')->nullable();
                $table->string('image_path')->nullable();
                $table->unsignedBigInteger('model_id');
                $table->unsignedBigInteger('category_id');
                $table->unsignedBigInteger('location_id');
                $table->unsignedBigInteger('status_id');
                $table->unsignedBigInteger('assigned_to_user_id')->nullable();
                $table->timestamps();

                $table->foreign('model_id')->references('id')->on('device_models');
                $table->foreign('category_id')->references('id')->on('categories');
                $table->foreign('location_id')->references('id')->on('locations');
                $table->foreign('status_id')->references('id')->on('asset_statuses');
                $table->foreign('assigned_to_user_id')->references('id')->on('users');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('assets')) {
            Schema::dropIfExists('assets');
        }
    }
};
