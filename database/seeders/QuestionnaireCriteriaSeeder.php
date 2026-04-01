<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireCriteriaSeeder extends Seeder
{
    public function run()
    {
         $criteria = [
            [
                'question_key' => 'q_nationality',
                'criterion_name' => 'الجنسية',
                'criterion_type' => 'text',
                'matching_rules' => null,
                'weight' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_marital_status',
                'criterion_name' => 'الحالة الاجتماعية',
                'criterion_type' => 'enum',
                'matching_rules' => json_encode([
                    'single' => ['single', 'divorced'],
                    'divorced' => ['single', 'divorced'],
                    'widowed' => ['widowed']
                ]),
                'weight' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_children_count',
                'criterion_name' => 'عدد الأطفال',
                'criterion_type' => 'range',
                'matching_rules' => null,
                'weight' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_religion',
                'criterion_name' => 'الدين',
                'criterion_type' => 'enum',
                'matching_rules' => json_encode([
                    'muslim' => ['muslim'],
                    'christian' => ['christian'],
                    'other' => ['other']
                ]),
                'weight' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_health_status',
                'criterion_name' => 'الحالة الصحية',
                'criterion_type' => 'enum',
                'matching_rules' => json_encode([
                    'healthy' => ['healthy', 'minor_issues'],
                    'minor_issues' => ['healthy', 'minor_issues'],
                    'major_issues' => ['major_issues']
                ]),
                'weight' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_skin_color',
                'criterion_name' => 'لون البشرة',
                'criterion_type' => 'enum',
                'matching_rules' => null,
                'weight' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_height',
                'criterion_name' => 'الطول (سم)',
                'criterion_type' => 'range',
                'matching_rules' => null,
                'weight' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_weight',
                'criterion_name' => 'الوزن (كجم)',
                'criterion_type' => 'range',
                'matching_rules' => null,
                'weight' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_age',
                'criterion_name' => 'العمر',
                'criterion_type' => 'range',
                'matching_rules' => null,
                'weight' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_accept_relocation',
                'criterion_name' => 'الموافقة على الانتقال',
                'criterion_type' => 'enum',
                'matching_rules' => json_encode([
                    'yes' => ['yes'],
                    'no' => ['no']
                ]),
                'weight' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_key' => 'q_city',
                'criterion_name' => 'المدينة',
                'criterion_type' => 'text',
                'matching_rules' => null,
                'weight' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('questionnaire_criteria')->insert($criteria);
    }
}
