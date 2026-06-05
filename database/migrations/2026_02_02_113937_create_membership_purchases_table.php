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
        Schema::create('membership_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('membership_plan_id');
            $table->string('purchase_code');
            $table->decimal('price', 15, 2);
            $table->decimal('total', 15, 2);
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->text('note')->nullable();
            $table->integer('payment_type')->comment('1=Card, 4=Apple Pay, 5=GPay');
            $table->text('payment_response')->nullable();
            $table->integer('is_paid')->default(0);
            $table->integer('status')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_purchases');
    }
};
