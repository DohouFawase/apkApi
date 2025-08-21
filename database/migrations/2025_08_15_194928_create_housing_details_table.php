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
        Schema::create('housing_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('property_id');
            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade')->unique();
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->boolean('furnished')->default(false);
            $table->json('amenities')->nullable();
            $table->decimal('security_deposit', 15, 2)->nullable();
            $table->decimal('agency_fees', 15, 2)->nullable();
            $table->boolean('utilities_included')->nullable();
            $table->integer('min_lease_months')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_details');
    }
};
