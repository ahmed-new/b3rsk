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
        $table->unsignedBigInteger('account_manager_id')->nullable()->after('id');
        $table->foreign('account_manager_id')->references('id')->on('admins')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['account_manager_id']);
        $table->dropColumn('account_manager_id');
    });
}

};
