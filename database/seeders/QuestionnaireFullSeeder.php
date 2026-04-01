<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireFullSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('questionnaire_logic')->truncate();
        DB::table('questionnaire_answers')->truncate();
        DB::table('questionnaire_questions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // إعداد قوائم العمر/الطول/الوزن
        $ageOptions   = range(18, 80);
        $heightOptions = range(140, 220);
        $weightOptions = range(40, 180);

        $questions = [
            // أسئلة الرجل (male)
            ['type' => 'male', 'question_key' => 'q_nationality',      'text' => 'الجنسية',               'input_type' => 'select', 'options' => json_encode(['سعودي', 'غير سعودي']), 'order_index' => 1, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_marital_status',  'text' => 'الحالة الاجتماعية',      'input_type' => 'select', 'options' => json_encode(['أعزب', 'متزوج', 'مطلق', 'أرمل']), 'order_index' => 2, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_children_count',  'text' => 'عدد الأطفال',            'input_type' => 'radio',  'options' => json_encode(['1', '2:4', '5', 'أكثر من 5', 'غير ذلك']), 'order_index' => 3, 'is_required' => false, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_city',            'text' => 'المدينة',                'input_type' => 'select', 'options' => json_encode(['الرياض', 'جدة', 'مكة', 'الدمام', 'غير ذلك']), 'order_index' => 4, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_age',             'text' => 'العمر',                  'input_type' => 'select', 'options' => json_encode($ageOptions), 'order_index' => 5, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_education_level', 'text' => 'مستوى التعليم',          'input_type' => 'select', 'options' => json_encode(['ثانوي', 'جامعي', 'دراسات عليا', 'غير ذلك']), 'order_index' => 6, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_job_nature',      'text' => 'طبيعة العمل',            'input_type' => 'radio',  'options' => json_encode(['عمل خاص', 'عمل حكومي', 'عمل حر', 'غير ذلك']), 'order_index' => 7, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_religion',        'text' => 'هل أنت محافظ على الصلوات في وقتها؟', 'input_type' => 'radio', 'options' => json_encode(['محافظ على الصلوات في وقتها', 'غير ذلك']), 'order_index' => 8, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_health_status',   'text' => 'الحالة الصحية',          'input_type' => 'radio',  'options' => json_encode(['سليم', 'غير سليم ']), 'order_index' => 9, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_skin_color',      'text' => 'لون البشرة',             'input_type' => 'select', 'options' => json_encode(['أبيض', 'قمحي', 'أسمر', 'غير ذلك']), 'order_index' => 10, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_height',          'text' => 'الطول (سم)',              'input_type' => 'select', 'options' => json_encode($heightOptions), 'order_index' => 11, 'is_required' => true, 'is_active' => true],
            ['type' => 'male', 'question_key' => 'q_weight',          'text' => 'الوزن (كجم)',             'input_type' => 'select', 'options' => json_encode($weightOptions), 'order_index' => 12, 'is_required' => true, 'is_active' => true],


            // أسئلة الأنثى (female)
            ['type' => 'female', 'question_key' => 'q_nationality',      'text' => 'الجنسية',               'input_type' => 'select', 'options' => json_encode(['سعودية', 'غير سعودية']), 'order_index' => 1, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_marital_status',  'text' => 'الحالة الاجتماعية',      'input_type' => 'select', 'options' => json_encode(['عزباء', 'مطلقة', 'أرملة']), 'order_index' => 2, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_children_count',  'text' => 'عدد الأطفال',            'input_type' => 'radio',  'options' => json_encode(['1', '2:4', '5', 'أكثر من 5', 'غير ذلك']), 'order_index' => 3, 'is_required' => false, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_city',            'text' => 'المدينة',                'input_type' => 'select', 'options' => json_encode(['الرياض', 'جدة', 'مكة', 'الدمام', 'غير ذلك']), 'order_index' => 4, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_ready_to_move',   'text' => 'الاستعداد للانتقال',      'input_type' => 'select', 'options' => json_encode(['نعم', 'لا']), 'order_index' => 5, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_age',             'text' => 'العمر',                  'input_type' => 'select', 'options' => json_encode($ageOptions), 'order_index' => 6, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_education_level', 'text' => 'مستوى التعليم',          'input_type' => 'select', 'options' => json_encode(['ثانوي', 'جامعي', 'دراسات عليا',  'غير ذلك']), 'order_index' => 7, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_job_nature',      'text' => 'طبيعة العمل',            'input_type' => 'radio',  'options' => json_encode(['عمل خاص', 'عمل حكومي', 'عمل حر','لا اعمل', 'غير ذلك']), 'order_index' => 8, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_religion',        'text' => 'هل أنتِ محافظة على الصلوات في وقتها؟', 'input_type' => 'radio', 'options' => json_encode(['محافظة على الصلوات في وقتها', 'غير ذلك']), 'order_index' => 9, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_health_status',   'text' => 'الحالة الصحية',          'input_type' => 'radio',  'options' => json_encode(['سليمة', 'غير سليمة ']), 'order_index' => 10, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_skin_color',      'text' => 'لون البشرة',             'input_type' => 'select', 'options' => json_encode(['أبيض', 'قمحي', 'أسمر', 'غير ذلك']), 'order_index' => 11, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_height',          'text' => 'الطول (سم)',              'input_type' => 'select', 'options' => json_encode($heightOptions), 'order_index' => 12, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_weight',          'text' => 'الوزن (كجم)',             'input_type' => 'select', 'options' => json_encode($weightOptions), 'order_index' => 13, 'is_required' => true, 'is_active' => true],
            ['type' => 'female', 'question_key' => 'q_veil',            'text' => 'الحجاب',                 'input_type' => 'select', 'options' => json_encode(['محجبة', 'غير محجبة']), 'order_index' => 14, 'is_required' => true, 'is_active' => true],


            // أسئلة الوسيطة (mediator)
            ['type' => 'mediator', 'question_key' => 'q_full_name',   'text' => 'الاسم الكامل',      'input_type' => 'text',  'options' => null, 'order_index' => 1, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_phone',       'text' => 'رقم الجوال',         'input_type' => 'text',  'options' => null, 'order_index' => 2, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_nationality', 'text' => 'الجنسية',            'input_type' => 'select', 'options' => json_encode(['سعودي', 'غير سعودي']), 'order_index' => 3, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_gender',      'text' => 'الجنس',              'input_type' => 'select', 'options' => json_encode(['ذكر', 'أنثى']), 'order_index' => 4, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_birthdate',   'text' => 'تاريخ الميلاد',      'input_type' => 'date',  'options' => null, 'order_index' => 5, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_email',       'text' => 'البريد الإلكتروني',  'input_type' => 'text',  'options' => null, 'order_index' => 6, 'is_required' => true, 'is_active' => true],
            ['type' => 'mediator', 'question_key' => 'q_password',    'text' => 'كلمة المرور',        'input_type' => 'password', 'options' => null, 'order_index' => 7, 'is_required' => true, 'is_active' => true],
        ];

        DB::table('questionnaire_questions')->insert($questions);

        // تعيين منطق التفرعات (مثال مبسط فقط)
        $logic = [
            // وضع منطق التفرعات حسب الحاجة...
        ];

        DB::table('questionnaire_logic')->insert($logic);
    }

    private function getQuestionId(string $type, string $question_key)
    {
        return DB::table('questionnaire_questions')->where('type', $type)->where('question_key', $question_key)->value('id');
    }
}

