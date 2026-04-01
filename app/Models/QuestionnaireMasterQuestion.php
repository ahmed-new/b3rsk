<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionnaireMasterQuestion extends Model
{
    protected $table = 'questionnaire_master_questions';

    protected $fillable = [
        'question_key',
        'question_text',
        'answer_type',
        'options',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
    ];
}
