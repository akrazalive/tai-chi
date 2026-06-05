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
        Schema::create('vendor_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('business_name');
            $table->text('business_description')->nullable();
            $table->unsignedBigInteger('business_type_id')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('contact_person_role')->nullable();
            $table->text('address')->nullable();
            $table->string('website')->nullable();
            $table->json('social_media_links')->nullable();
            $table->string('food_hygiene_rating')->nullable();
            $table->text('documents')->nullable(); // JSON or comma-separated paths
            $table->tinyInteger('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            // Foreign keys can be added if strict integrity is needed, 
            // but often omitted in early dev to avoid constraints issues if underlying tables vary.
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_details');
    }
};
