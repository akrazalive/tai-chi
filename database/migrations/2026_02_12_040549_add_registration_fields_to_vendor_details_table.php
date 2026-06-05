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
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->unsignedBigInteger('country_id')->nullable()->after('user_id');
            $table->string('company_registration_number')->nullable()->after('vat_number');
            $table->string('tax_id')->nullable()->after('company_registration_number');
            
            // File uploads
            $table->string('pricing_service_catalogue')->nullable();
            $table->string('certificate_of_incorporation')->nullable();
            $table->string('proof_of_business_address')->nullable();
            $table->string('government_photo_id')->nullable();
            $table->string('food_hygiene_certificate')->nullable();
            $table->string('public_liability_insurance')->nullable();
            $table->string('trade_license')->nullable();
            $table->string('halal_certification')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->dropColumn([
                'country_id', 
                'company_registration_number', 
                'tax_id',
                'pricing_service_catalogue',
                'certificate_of_incorporation',
                'proof_of_business_address',
                'government_photo_id',
                'food_hygiene_certificate',
                'public_liability_insurance',
                'trade_license',
                'halal_certification'
            ]);
        });
    }
};
