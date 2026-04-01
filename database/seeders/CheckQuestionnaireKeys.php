<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckQuestionnaireKeys extends Command
{
    protected $signature = 'check:questionnaire_keys';
    protected $description = 'Check missing or inactive questionnaire questions keys for each user type';

    public function handle()
    {
        $requiredKeys = [
            'male' => ['q_marital_status', 'q_city', 'q_children_count', 'q_age', 'q_education_level', 'q_job_nature', 'q_religion', 'q_health_status', 'q_skin_color', 'q_height', 'q_weight'],
            'female' => ['q_marital_status', 'q_city', 'q_children_count', 'q_residence', 'q_ready_to_move', 'q_age', 'q_education_level', 'q_job_nature', 'q_religion', 'q_health_status', 'q_skin_color', 'q_height', 'q_weight', 'q_veil'],
            'mediator' => ['q_full_name', 'q_phone', 'q_nationality', 'q_gender', 'q_birthdate', 'q_email', 'q_password'],
        ];

        $result = [];

        foreach ($requiredKeys as $type => $keys) {
            $existingQuestions = DB::table('questionnaire_questions')
                ->where('type', $type)
                ->pluck('question_key', 'is_active')
                ->toArray();

            foreach ($keys as $key) {
                $exists = DB::table('questionnaire_questions')
                    ->where('type', $type)
                    ->where('question_key', $key)
                    ->first();

                if (!$exists) {
                    $result[$type]['missing'][] = $key;
                } elseif ($exists->is_active == 0) {
                    $result[$type]['inactive'][] = $key;
                }
            }
        }

        if (empty($result)) {
            $this->info('All necessary questionnaire questions are present and active.');
        } else {
            foreach ($result as $type => $issues) {
                $this->info("Type: $type");
                if (!empty($issues['missing'])) {
                    $this->error('  Missing Keys: ' . implode(', ', $issues['missing']));
                }
                if (!empty($issues['inactive'])) {
                    $this->warn('  Inactive Keys: ' . implode(', ', $issues['inactive']));
                }
            }
        }
    }
}
