<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionnaireCriteriaTable extends Migration
{
    public function up()
    {
        Schema::create('questionnaire_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('question_key'); // المفتاح المرتبط بالسؤال
            $table->string('criterion_name'); // اسم المعيار (مثلاً: توافق الحالة الاجتماعية)
            $table->string('criterion_type'); // نوع المعيار: boolean, range, enum, text, etc.
            $table->json('matching_rules')->nullable(); // قواعد التوافق (مثلاً: قائمة بالقيم المتوافقة)
            $table->float('weight')->default(1); // وزن المعيار في حساب التوافق
            $table->timestamps();

            $table->unique('question_key');
        });
    }

    public function down()
    {
        Schema::dropIfExists('questionnaire_criteria');
    }
}
