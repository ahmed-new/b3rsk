<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireLogic extends Model
{
    use HasFactory;

    protected $table = 'questionnaire_logic';

    protected $fillable = [
        'question_id',
        'answer_value',
        'next_question_id',
    ];
}
