<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'completed',
        'current_question_id',
    ];

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'questionnaire_id');
    }

    public function questionnaireAnswers()
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'questionnaire_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function question()
    {
        return $this->belongsTo(QuestionnaireQuestion::class, 'current_question_id');
    }
}
