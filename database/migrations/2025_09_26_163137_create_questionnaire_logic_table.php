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
    Schema::create('questionnaire_logic', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('question_id');
        $table->string('answer_value');
        $table->unsignedBigInteger('next_question_id');
        $table->timestamps();

        $table->foreign('question_id')->references('id')->on('questionnaire_questions')->onDelete('cascade');
        $table->foreign('next_question_id')->references('id')->on('questionnaire_questions')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_logic');
    }
};
