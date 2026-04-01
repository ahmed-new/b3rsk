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
    Schema::create('questionnaire_questions', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['male', 'female', 'mediator']);
        $table->string('question_key')->unique();
        $table->string('text');
        $table->enum('input_type', ['text', 'number', 'select', 'radio', 'checkbox', 'date']);
        $table->json('options')->nullable();
        $table->integer('order_index')->default(0);
        $table->boolean('is_required')->default(true);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_questions');
    }
};
