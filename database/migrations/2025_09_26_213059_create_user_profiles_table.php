<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserProfilesTable extends Migration
{
    public function up()
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            
            // الحقول الإضافية للأنثى
            $table->string('veil')->nullable();
            $table->string('ready_to_move')->nullable();
            $table->string('residence')->nullable();
            // يمكنك إضافة حقول أخرى حسب الحاجة

            // حقول إضافية عامة
            $table->text('notes')->nullable();

            $table->timestamps();

            // مفتاح أجنبي يربط بجدول المستخدمين
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_profiles');
    }
}

