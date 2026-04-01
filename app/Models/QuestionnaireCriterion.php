<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireCriterion extends Model
{
    use HasFactory;

    protected $table = 'questionnaire_criteria';

    protected $fillable = [
        'question_key',
        'criterion_name',
        'criterion_type',
        'matching_rules',
        'weight',
    ];

    protected $casts = [
        'matching_rules' => 'array',
        'weight' => 'float',
    ];

    /**
     * احصل على السؤال المرتبط بهذا المعيار
     */
    public function question()
    {
        return $this->hasOne(QuestionnaireQuestion::class, 'question_key', 'question_key');
    }
}
