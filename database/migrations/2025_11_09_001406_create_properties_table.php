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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->text('description')->nullable();
    
            // For Rent / For Sale
            $table->enum('purpose', ['rent', 'sale'])->default('rent');
    
            // money fields as integer (minor units) or decimal — using decimal here
            $table->decimal('price', 15, 2)->nullable();
            $table->string('address')->nullable();
    
            // specs
            $table->unsignedInteger('bedrooms')->nullable();
            $table->unsignedInteger('square_ft')->nullable();
            $table->unsignedInteger('car_parking')->nullable();
            $table->unsignedSmallInteger('year_built')->nullable();
    
            // dimensions (text to allow “12x10 ft” etc.)
            $table->string('dim_dining')->nullable();
            $table->string('dim_kitchen')->nullable();
            $table->string('dim_living')->nullable();
            $table->string('dim_master')->nullable();
            $table->string('dim_bed2')->nullable();
            $table->string('dim_other')->nullable();
    
            // amenities as JSON array of slugs
            $table->json('amenities')->nullable();
    
            // media
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
    
            // status
            $table->boolean('active')->default(true);
    
            $table->timestamps();
        });
    }
    
};
