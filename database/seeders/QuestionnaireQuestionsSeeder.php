<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireQuestionsSeeder extends Seeder
{
    public function run()
    {
        // حذف الأسئلة القديمة (إذا وُجدت)
      // تعطيل التحقق من المفتاح الخارجي مؤقتًا
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    // حذف كل الإجابات أولاً لتجنب التقييد
    DB::table('questionnaire_answers')->delete();

    // حذف كل الأسئلة
    DB::table('questionnaire_questions')->delete();

    // إعادة تفعيل التحقق من المفتاح الخارجي
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

       $questions = [
    // أسئلة الرجل (male)
    [
        'type' => 'male',
        'question_key' => 'q_nationality',
        'text' => 'الجنسية',
        'input_type' => 'select',
        'options' => json_encode(['سعودي', 'غير سعودي']),
        'order_index' => 1,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'male',
        'question_key' => 'q_marital_status',
        'text' => 'الحالة الاجتماعية',
        'input_type' => 'select',
        'options' => json_encode(['أعزب', 'متزوج', 'مطلق', 'أرمل']),
        'order_index' => 2,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'male',
        'question_key' => 'q_children_count',
        'text' => 'عدد الأطفال',
        'input_type' => 'number',
        'options' => null,
        'order_index' => 3,
        'is_required' => false,
        'is_active' => true
    ],
    [
        'type' => 'male',
        'question_key' => 'q_city',
        'text' => 'المدينة',
        'input_type' => 'select',
        'options' => json_encode(['الرياض', 'جدة', 'مكة', 'الدمام']),
        'order_index' => 4,
        'is_required' => true,
        'is_active' => true
    ],

    // أسئلة الأنثى (female)
    [
        'type' => 'female',
        'question_key' => 'q_nationality',
        'text' => 'الجنسية',
        'input_type' => 'select',
        'options' => json_encode(['سعودي', 'غير سعودي']),
        'order_index' => 1,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'female',
        'question_key' => 'q_marital_status',
        'text' => 'الحالة الاجتماعية',
        'input_type' => 'select',
        'options' => json_encode(['عزباء', 'متزوجة', 'مطلقة', 'أرملة']),
        'order_index' => 2,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'female',
        'question_key' => 'q_children_count',
        'text' => 'عدد الأطفال',
        'input_type' => 'number',
        'options' => null,
        'order_index' => 3,
        'is_required' => false,
        'is_active' => true
    ],
    [
        'type' => 'female',
        'question_key' => 'q_city',
        'text' => 'المدينة',
        'input_type' => 'select',
        'options' => json_encode(['الرياض', 'جدة', 'مكة', 'الدمام']),
        'order_index' => 4,
        'is_required' => true,
        'is_active' => true
    ],

    // أسئلة الوسيطة (mediator)
    [
        'type' => 'mediator',
        'question_key' => 'q_full_name',
        'text' => 'الاسم الكامل',
        'input_type' => 'text',
        'options' => null,
        'order_index' => 1,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'mediator',
        'question_key' => 'q_phone',
        'text' => 'رقم الجوال',
        'input_type' => 'text',
        'options' => null,
        'order_index' => 2,
        'is_required' => true,
        'is_active' => true
    ],
    [
        'type' => 'mediator',
        'question_key' => 'q_nationality',
        'text' => 'الجنسية',
        'input_type' => 'select',
        'options' => json_encode(['سعودي', 'غير سعودي']),
        'order_index' => 3,
        'is_required' => true,
        'is_active' => true
    ],
];


    DB::table('questionnaire_questions')->insert($questions);
    }
}
