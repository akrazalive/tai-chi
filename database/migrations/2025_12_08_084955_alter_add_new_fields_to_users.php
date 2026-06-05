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
            //
            $table->string("year_of_establishment")->nullable();
            $table->text("trade_licence")->nullable();
            $table->string("user_image")->nullable();
            $table->integer("company_id")->default(0);
            $table->string("user_code")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn("year_of_establishment");
            $table->dropColumn("trade_licence");
            $table->dropColumn("user_image");
            $table->dropColumn("company_id");
            $table->dropColumn("user_code");
        });
    }
};
