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
    Schema::create('questionnaire_answers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('questionnaire_id');
        $table->unsignedBigInteger('question_id');
        $table->string('question_key');
        $table->text('answer');
        $table->integer('step_index');
        $table->boolean('is_locked')->default(true);
        $table->timestamps();

        $table->foreign('questionnaire_id')->references('id')->on('questionnaires')->onDelete('cascade');
        $table->foreign('question_id')->references('id')->on('questionnaire_questions')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_answers');
    }
};
