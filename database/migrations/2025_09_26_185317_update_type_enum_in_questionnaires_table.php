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
    DB::statement("ALTER TABLE questionnaires MODIFY COLUMN type ENUM('male', 'female', 'mediator') NOT NULL");
}

public function down()
{
    DB::statement("ALTER TABLE questionnaires MODIFY COLUMN type ENUM('male', 'female', 'mediator_assigned') NOT NULL");
}

};
