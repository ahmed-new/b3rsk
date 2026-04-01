<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class newQuestionnaireLogicSeeder extends Seeder
{
public function run()
{
DB::table('questionnaire_logic')->truncate();

$getId = function($type, $key) {
return DB::table('questionnaire_questions')
->where('type', $type)
->where('question_key', $key)
->where('is_active', 1)
->value('id');
};

$logic = [];

// دالة مساعدة لإضافة المنطق مع التحقق من وجود السؤال التالي
$tryAddLogic = function($questionKey, $answerValue, $nextQuestionKey, $type) use ($getId, &$logic) {
    // الكود هنا يمكنه استخدام $type بشكل صحيح

$questionId = $getId($type, $questionKey);
$nextQuestionId = $nextQuestionKey ? $getId($type, $nextQuestionKey) : null;

if (!$questionId) {
echo "تخطى بسبب عدم وجود السؤال: نوع=$type، سؤال=$questionKey\n";
return;
}
if ($nextQuestionKey && !$nextQuestionId) {
echo "تخطى بسبب عدم وجود السؤال التالي: نوع=$type، من=$questionKey إلى=$nextQuestionKey\n";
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

// منطق أسئلة الذكر
$tryAddLogic('q_marital_status', 'أعزب', 'q_city', 'male'); // إذا أعزب، انتقل للسؤال التالي "المدينة"، لا يظهر "عدد الأطفال"
$tryAddLogic('q_marital_status', 'متزوج', 'q_children_count', 'male'); // للحالات المتزوج، مظهر "عدد الأطفال"
$tryAddLogic('q_marital_status', 'مطلق', 'q_children_count', 'male'); // مطلق يظهر عدد الأطفال
$tryAddLogic('q_marital_status', 'أرمل', 'q_children_count', 'male'); // أرمل يظهر عدد الأطفال
$tryAddLogic('q_children_count', 'ANY', 'q_age', 'male');
$tryAddLogic('q_age', 'ANY', 'q_education_level', 'male');
$tryAddLogic('q_education_level', 'ANY', 'q_job_nature', 'male');
$tryAddLogic('q_job_nature', 'ANY', 'q_religion', 'male');
$tryAddLogic('q_religion', 'ANY', 'q_health_status', 'male');
$tryAddLogic('q_health_status', 'ANY', 'q_skin_color', 'male');
$tryAddLogic('q_skin_color', 'ANY', 'q_height', 'male');
$tryAddLogic('q_height', 'ANY', 'q_weight', 'male');
$tryAddLogic('q_weight', 'ANY', null, 'male');

// منطق أسئلة الأنثى
// إذا كانت الحالة الاجتماعية عزباء، لا يظهر سؤال عدد الأطفال، ويذهب مباشرة للمدينة ثم للإقامة
$tryAddLogic('q_marital_status', 'عزباء', 'q_city', 'female');
$tryAddLogic('q_city', 'ANY', 'q_residence', 'female');

// للحالات المتزوجة، المطلقة، الأرملة يظهر سؤال عدد الأطفال
$tryAddLogic('q_marital_status', 'متزوجة', 'q_children_count', 'female');
$tryAddLogic('q_marital_status', 'مطلقة', 'q_children_count', 'female');
$tryAddLogic('q_marital_status', 'أرملة', 'q_children_count', 'female');

// بعد سؤال عدد الأطفال، الانتقال للإقامة ثم باقي الأسئلة
$tryAddLogic('q_children_count', 'ANY', 'q_residence', 'female');
$tryAddLogic('q_residence', 'ANY', 'q_ready_to_move', 'female');
$tryAddLogic('q_ready_to_move', 'ANY', 'q_age', 'female');
$tryAddLogic('q_age', 'ANY', 'q_education_level', 'female');
$tryAddLogic('q_education_level', 'ANY', 'q_job_nature', 'female');
$tryAddLogic('q_job_nature', 'ANY', 'q_religion', 'female');
$tryAddLogic('q_religion', 'ANY', 'q_health_status', 'female');
$tryAddLogic('q_health_status', 'ANY', 'q_skin_color', 'female');
$tryAddLogic('q_skin_color', 'ANY', 'q_height', 'female');
$tryAddLogic('q_height', 'ANY', 'q_weight', 'female');
$tryAddLogic('q_weight', 'ANY', 'q_veil', 'female');
$tryAddLogic('q_veil', 'ANY', null, 'female');

// منطق أسئلة الوسيطة
$tryAddLogic('q_full_name', 'ANY', 'q_phone', 'mediator');
$tryAddLogic('q_phone', 'ANY', 'q_nationality', 'mediator');
$tryAddLogic('q_nationality', 'ANY', 'q_gender', 'mediator');
$tryAddLogic('q_gender', 'ANY', 'q_birthdate', 'mediator');
$tryAddLogic('q_birthdate', 'ANY', 'q_email', 'mediator');
$tryAddLogic('q_email', 'ANY', 'q_password', 'mediator');
$tryAddLogic('q_password', 'ANY', null, 'mediator');

// إضافة سجلات المنطق إلى قاعدة البيانات
DB::table('questionnaire_logic')->insert($logic);

echo "Seeder executed successfully. Questionnaire logic rebuilt without any null errors.\n";
}
}
