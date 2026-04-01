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
    // حذف المفتاح الفريد على question_key فقط
    Schema::table('questionnaire_questions', function (Blueprint $table) {
        $table->dropUnique('questionnaire_questions_question_key_unique');
    });

    // إضافة مفتاح فريد مركب على type + question_key
    Schema::table('questionnaire_questions', function (Blueprint $table) {
        $table->unique(['type', 'question_key'], 'questionnaire_questions_type_question_key_unique');
    });
}

public function down()
{
    Schema::table('questionnaire_questions', function (Blueprint $table) {
        $table->dropUnique('questionnaire_questions_type_question_key_unique');
        $table->unique('question_key');
    });
}

};
