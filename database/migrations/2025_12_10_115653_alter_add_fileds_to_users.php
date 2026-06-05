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
            $table->integer("two_factor_enabled")->default(0)->after('timezone')->comment('0=Disabled,1=Enabled');
            $table->string("device_type",50)->nullable()->after('two_factor_enabled')->comment('android,ios,web');
            $table->string("otp_code",10)->nullable()->after('device_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('two_factor_enabled');
            $table->dropColumn('device_type');
            $table->dropColumn('otp_code');
        });
    }
};
