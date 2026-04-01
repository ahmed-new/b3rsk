<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\ProfileCompletionService;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'veil', 'ready_to_move', 'residence', 'notes',
        'full_name', 'birth_date_hijri', 'birth_date_gregorian',
        'hair_type', 'hair_color', 'eye_color', 'origin',
        'education_details', 'religion_details', 'health_details',
        'sleep_problems', 'parents_status', 'self_description',
        'non_negotiables', 'negotiables', 'personal_view',
        'partner_preferences', 'birth_date', 'hajj_performed',
        'multiple_marriage_acceptance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function calculateCompletionPercent()
    {
        $user = $this->relationLoaded('user') ? $this->user : $this->user()->first();

        return app(ProfileCompletionService::class)->percentageForUser($user);
    }

public function getAgeAttribute()
{
    if ($this->birth_date_gregorian) {
        return \Carbon\Carbon::parse($this->birth_date_gregorian)->age;
    }
    return null;
}



public function calculateCompatibilityWith(User $otherUser)
{
    $criteria = \App\Models\QuestionnaireCriterion::all();
    $totalWeight = $criteria->sum('weight');
    $matchedWeight = 0;

    $myAnswers = $this->questionnaireAnswers->keyBy('question_key');
    $otherAnswers = $otherUser->questionnaireAnswers->keyBy('question_key');

    foreach ($criteria as $criterion) {
        if (!isset($myAnswers[$criterion->question_key]) || !isset($otherAnswers[$criterion->question_key])) {
            continue;
        }

        $myAnswer = $myAnswers[$criterion->question_key]->answer;
        $otherAnswer = $otherAnswers[$criterion->question_key]->answer;

        switch ($criterion->question_key) {
            case 'q_accept_relocation':
                // قبول الانتقال
                if ($myAnswer == 'yes' && $otherAnswer == 'yes') {
                    $matchedWeight += $criterion->weight;
                } elseif ($myAnswer == 'no' && $otherAnswer == 'no') {
                    $myCity = $this->profile->city ?? '';
                    $otherCity = $otherUser->profile->city ?? '';
                    if ($myCity === $otherCity) {
                        $matchedWeight += $criterion->weight;
                    }
                }
                break;

            case 'q_age':
                // اختلاف العمر لا يتجاوز 10 سنوات
                if (abs(intval($myAnswer) - intval($otherAnswer)) <= 10) {
                    $matchedWeight += $criterion->weight;
                }
                break;

            default:
                // تطابق بسيط للخيارات الأخرى
                if ($myAnswer == $otherAnswer) {
                    $matchedWeight += $criterion->weight;
                }
                break;
        }
    }

    return $totalWeight > 0 ? round(($matchedWeight / $totalWeight) * 100, 2) : 0;
}

}
