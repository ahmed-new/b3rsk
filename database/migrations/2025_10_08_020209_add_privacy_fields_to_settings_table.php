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
    Schema::table('settings', function (Blueprint $table) {
        $table->boolean('show_phone_number')->default(true);
        $table->boolean('show_city')->default(true);
        $table->boolean('show_profile_photo')->default(true);
    });
}

public function down()
{
    Schema::table('settings', function (Blueprint $table) {
        $table->dropColumn(['show_phone_number', 'show_city', 'show_profile_photo']);
    });
}

};
