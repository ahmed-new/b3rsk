<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInputTypeEnumInQuestionnaireQuestions extends Migration
{
    public function up()
    {
        Schema::table('questionnaire_questions', function (Blueprint $table) {
            $table->enum('input_type', ['text', 'number', 'select', 'radio', 'checkbox', 'date', 'password'])
                  ->default('text')
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('questionnaire_questions', function (Blueprint $table) {
            $table->enum('input_type', ['text', 'number', 'select', 'radio', 'checkbox'])
                  ->default('text')
                  ->change();
        });
    }
}
