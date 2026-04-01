<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone')->unique()->nullable()->after('email');
        $table->string('role')->default('male')->after('password');
        $table->string('source')->default('self')->after('role');
        $table->string('otp_code')->nullable()->after('source');
        $table->dateTime('otp_expires_at')->nullable()->after('otp_code');
        $table->dateTime('otp_verified_at')->nullable()->after('otp_expires_at');
        $table->boolean('restricted')->default(false)->after('otp_verified_at');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['phone','role','source','otp_code','otp_expires_at','otp_verified_at','restricted']);
    });
}

};
