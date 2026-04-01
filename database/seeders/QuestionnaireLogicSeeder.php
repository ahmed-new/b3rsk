<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireLogicSeeder extends Seeder
{
public function run()
{
// تفريغ جدول المنطق
DB::table('questionnaire_logic')->truncate();

// دالة مساعدة للحصول على ID السؤال
$getId = function($type, $key) {
return DB::table('questionnaire_questions')
->where('type', $type)
->where('question_key', $key)
->where('is_active', 1)
->value('id');
};

// مصفوفة لتخزين بيانات المنطق
$logic = [];

// دالة لإضافة قواعد المنطق بسهولة
$tryAddLogic = function($questionKey, $answerValue, $nextQuestionKey, $type) use ($getId, &$logic) {
$questionId = $getId($type, $questionKey);
$nextQuestionId = $nextQuestionKey ? $getId($type, $nextQuestionKey) : null;

if (!$questionId) {
printf("تخطى بسبب عدم وجود السؤال: نوع=%s، سؤال=%s\n", $type, $questionKey);
return;
}
if ($nextQuestionKey && !$nextQuestionId) {
printf("تخطى بسبب عدم وجود السؤال التالي: نوع=%s، من=%s إلى=%s\n", $type, $questionKey, $nextQuestionKey);
return;
}

$logic[] = [
'question_id' => $questionId,
'answer_value' => $answerValue,
'next_question_id' => $nextQuestionId,
'created_at' => now(),
'updated_at' => now(),
];
};

// بناء منطق أسئلة الذكر
$tryAddLogic('q_marital_status', 'أعزب', 'q_city', 'male'); // أعزب يذهب للمدينة مباشرة، لا يوجد سؤال عدد الأطفال
$tryAddLogic('q_marital_status', 'متزوج', 'q_children_count', 'male');
$tryAddLogic('q_marital_status', 'مطلق', 'q_children_count', 'male');
$tryAddLogic('q_marital_status', 'أرمل', 'q_children_count', 'male');
$tryAddLogic('q_children_count', 'ANY', 'q_age', 'male');
$tryAddLogic('q_age', 'ANY', 'q_education_level', 'male');
$tryAddLogic('q_education_level', 'ANY', 'q_job_nature', 'male');
$tryAddLogic('q_job_nature', 'ANY', 'q_religion', 'male');
$tryAddLogic('q_religion', 'ANY', 'q_health_status', 'male');
$tryAddLogic('q_health_status', 'ANY', 'q_skin_color', 'male');
$tryAddLogic('q_skin_color', 'ANY', 'q_height', 'male');
$tryAddLogic('q_height', 'ANY', 'q_weight', 'male');
$tryAddLogic('q_weight', 'ANY', null, 'male');

// بناء منطق أسئلة الأنثى بعد حذف q_veil و q_ready_to_move
$tryAddLogic('q_marital_status', 'عزباء', 'q_city', 'female'); // العزباء تذهب لسؤال المدينة مباشرة، لا يوجد سؤال عدد الأطفال

// للحالات الأخرى يظهر سؤال عدد الأطفال
$tryAddLogic('q_marital_status', 'مطلقة', 'q_children_count', 'female');
$tryAddLogic('q_marital_status', 'أرملة', 'q_children_count', 'female');

$tryAddLogic('q_children_count', 'ANY', 'q_city', 'female');
$tryAddLogic('q_city', 'ANY', 'q_age', 'female');
$tryAddLogic('q_age', 'ANY', 'q_education_level', 'female');
$tryAddLogic('q_education_level', 'ANY', 'q_job_nature', 'female');
$tryAddLogic('q_job_nature', 'ANY', 'q_religion', 'female');
$tryAddLogic('q_religion', 'ANY', 'q_health_status', 'female');
$tryAddLogic('q_health_status', 'ANY', 'q_skin_color', 'female');
$tryAddLogic('q_skin_color', 'ANY', 'q_height', 'female');
$tryAddLogic('q_height', 'ANY', 'q_weight', 'female');
$tryAddLogic('q_weight', 'ANY', null, 'female'); // نهاية التسلسل

// بناء منطق أسئلة الوسيط
$tryAddLogic('q_full_name', 'ANY', 'q_phone', 'mediator');
$tryAddLogic('q_phone', 'ANY', 'q_nationality', 'mediator');
$tryAddLogic('q_nationality', 'ANY', 'q_gender', 'mediator');
$tryAddLogic('q_gender', 'ANY', 'q_birthdate', 'mediator');
$tryAddLogic('q_birthdate', 'ANY', 'q_email', 'mediator');
$tryAddLogic('q_email', 'ANY', 'q_password', 'mediator');
$tryAddLogic('q_password', 'ANY', null, 'mediator');

// إدخال بيانات المنطق في قاعدة البيانات
DB::table('questionnaire_logic')->insert($logic);

echo "Seeder executed successfully: Rebuilt questionnaire logic.\n";
}
}

