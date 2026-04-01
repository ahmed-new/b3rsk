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
    Schema::create('questionnaire_master_questions', function (Blueprint $table) {
        $table->id();
        $table->string('question_key')->unique();
        $table->text('question_text');
        $table->string('answer_type');
        $table->json('options')->nullable();
        $table->integer('order')->default(0);
        $table->timestamps();
    });
}
public function down()
{
    Schema::dropIfExists('questionnaire_master_questions');
}


};
