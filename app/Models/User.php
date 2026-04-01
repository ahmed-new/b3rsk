<?php
namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password',
        'role', 'source', 'restricted', 'mediator_id', 'account_manager_id', 'is_blocked'
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
    ];

    protected $dates = ['deleted_at'];

    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'otp_expires_at',
    ];

    // Relationships
    public function deletionRequests()
    {
        return $this->hasMany(AccountDeletionRequest::class);
    }

    public function hasPendingDeletionRequest()
    {
        return $this->deletionRequests()
            ->where('status', 'pending')
            ->exists();
    }

    public function mediator()
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }

    public function mediatedWomen()
    {
        return $this->hasMany(User::class, 'mediator_id')->where('role', 'female');
    }

    public function questionnaires()
    {
        return $this->hasMany(Questionnaire::class);
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    public function supervisedWomen()
    {
        return $this->hasMany(User::class, 'mediator_id', 'id')
            ->where('role', 'female');
    }

    public function mediatedRequests()
    {
        return $this->hasMany(ContactRequest::class, 'mediator_id');
    }

    public function paymentRequest()
    {
        return $this->hasOne(\App\Models\PaymentRequest::class, 'user_id');
    }

    public function questionnaireAnswers()
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'user_id', 'id');
    }

    public function getAnswer($key)
    {
        $answer = $this->questionnaireAnswers->firstWhere('question_key', $key);
        return $answer ? $answer->answer : null;
    }

    public function femaleProfiles()
    {
        return $this->hasMany(User::class, 'mediator_id')->where('role', 'female');
    }

    public function contactRequests()
    {
        return $this->hasMany(ContactRequest::class, 'id');
    }

    public function sentRequests()
    {
        return $this->hasMany(ContactRequest::class, 'male_user_id');
    }

    public function accountManager()
    {
        return $this->belongsTo(Admin::class, 'account_manager_id');
    }

    public function notes()
    {
        return $this->hasMany(UserNote::class);
    }

    // Normalization mappings
    private $normalizationMap = [
        'q_nationality' => [
            'سعودي' => 'saudi',
            'سعودية' => 'saudi',
            'غير سعودي' => 'non_saudi',
            'غير سعودية' => 'non_saudi',
        ],
        'q_marital_status' => [
            'أعزب' => 'single',
            'عزباء' => 'single',
            'متزوج' => 'married',
            'متزوجة' => 'married',
            'مطلق' => 'divorced',
            'مطلقة' => 'divorced',
            'أرمل' => 'widowed',
            'أرملة' => 'widowed',
        ],
        'q_children_count' => [
            '0' => '0',
            '1' => '1',
            '2:4' => '2_4',
            '5' => '5',
            'أكثر من 5' => 'more_than_5',
        ],
        'q_city' => [
            'الرياض' => 'riyadh',
            'جدة' => 'jeddah',
            'مكة' => 'mekka',
            'الدمام' => 'dammam',
            'غير ذلك' => 'other',
        ],
        'q_age' => [
            'أقل من 20' => 'under_20',
            '20:30' => '20_30',
            '30:40' => '30_40',
            '40:50' => '40_50',
            '50:60' => '50_60',
            'أكبر من 60' => 'above_60',
        ],
        'q_education_level' => [
            'ثانوي' => 'secondary',
            'جامعي' => 'university',
            'دراسات عليا' => 'postgraduate',
            'آخر' => 'other',
        ],
        'q_job_nature' => [
            'عمل خاص' => 'private_job',
            'عمل حكومي' => 'government_job',
            'عمل حر' => 'freelance',
            'لا اعمل' => 'not_working',
            'غير ذلك' => 'other',
        ],
        'q_religion' => [
            'محافظ على الصلوات في وقتها' => 'religious',
            'محافظة على الصلوات في وقتها' => 'religious',
            'غير ذلك' => 'other',
        ],
        'q_health_status' => [
            'سليم' => 'healthy',
            'سليمة' => 'healthy',
            'غير سليم تماما' => 'unhealthy',
            'غير سليمة تماما' => 'unhealthy',
        ],
        'q_skin_color' => [
            'أبيض' => 'white',
            'قمحي' => 'wheat',
            'أسمر' => 'brown',
        ],
        'q_veil' => [
            'محجبة' => 'veiled',
            'غير محجبة' => 'unveiled',
        ],
        'q_accept_relocation' => [
            'نعم' => 'yes',
            'لا' => 'no',
        ],
        'q_ready_to_move' => [
            'نعم' => 'yes',
            'لا' => 'no',
        ],
    ];

    /**
     * Normalize answer to standard format
     */
    private function normalizeAnswer($questionKey, $answer)
    {
        if (!$answer) {
            return null;
        }

        // Trim and lowercase for comparison
        $answer = trim($answer);
        
        if (isset($this->normalizationMap[$questionKey])) {
            foreach ($this->normalizationMap[$questionKey] as $key => $value) {
                if (mb_strtolower($answer) === mb_strtolower($key)) {
                    return $value;
                }
            }
        }
        
        return $answer;
    }

    /**
     * Get question data for comparison
     */
    public function getQuestionDataForCompare(string $questionKey): array
    {
        $answerModel = $this->questionnaireAnswers
            ->firstWhere('question_key', $questionKey);

        if (!$answerModel || !$answerModel->answer) {
            return [
                'raw' => null,
                'normalized' => null,
            ];
        }

        $raw = $answerModel->answer;
        $normalized = $this->normalizeAnswer($questionKey, $raw);

        return [
            'raw' => $raw,
            'normalized' => $normalized,
        ];
    }

    /**
     * Calculate compatibility percentage with another user
     */
    public function calculateCompatibilityWith(User $otherUser)
    {
        $criteria = \App\Models\QuestionnaireCriterion::all();
        $matchedWeight = 0;
        $validWeightsSum = 0;

        $myAnswers = $this->questionnaireAnswers->keyBy('question_key');
        $otherAnswers = $otherUser->questionnaireAnswers->keyBy('question_key');

        foreach ($criteria as $criterion) {
            // Skip if either user hasn't answered
            if (!isset($myAnswers[$criterion->question_key]) || 
                !isset($otherAnswers[$criterion->question_key])) {
                continue;
            }

            $myRaw = $myAnswers[$criterion->question_key]->answer;
            $otherRaw = $otherAnswers[$criterion->question_key]->answer;

            // Skip if either answer is empty
            if (!$myRaw || !$otherRaw) {
                continue;
            }

            // Only count criteria where both have answered
            $validWeightsSum += $criterion->weight;

            $myNormalized = $this->normalizeAnswer($criterion->question_key, $myRaw);
            $otherNormalized = $this->normalizeAnswer($criterion->question_key, $otherRaw);

            $weightAdded = 0;

            switch ($criterion->criterion_type) {
                case 'enum':
                    $rules = $criterion->matching_rules;
                    if ($rules && isset($rules[$myNormalized])) {
                        if (in_array($otherNormalized, (array)$rules[$myNormalized])) {
                            $weightAdded = $criterion->weight;
                        }
                    } elseif ($myNormalized === $otherNormalized) {
                        // Fallback to exact match if no rules defined
                        $weightAdded = $criterion->weight;
                    }
                    break;

                case 'range':
                    // Extract numeric values
                    $myNum = $this->extractNumericValue($myNormalized);
                    $otherNum = $this->extractNumericValue($otherNormalized);
                    
                    if ($myNum !== null && $otherNum !== null) {
                        $diff = abs($myNum - $otherNum);
                        
                        if ($criterion->question_key === 'q_age') {
                            // Age matching logic
                            if ($diff <= 3) {
                                $weightAdded = $criterion->weight;
                            } elseif ($diff <= 10) {
                                $weightAdded = $criterion->weight * 0.7;
                            } elseif ($diff <= 15) {
                                $weightAdded = $criterion->weight * 0.4;
                            }
                        } else {
                            // Other numeric fields
                            if ($diff === 0) {
                                $weightAdded = $criterion->weight;
                            } elseif ($diff <= 1) {
                                $weightAdded = $criterion->weight * 0.8;
                            } elseif ($diff <= 3) {
                                $weightAdded = $criterion->weight * 0.5;
                            }
                        }
                    }
                    break;

                case 'text':
                    if ($criterion->question_key === 'q_accept_relocation' || 
                        $criterion->question_key === 'q_ready_to_move') {
                        // Relocation logic
                        if ($myNormalized === 'yes' && $otherNormalized === 'yes') {
                            $weightAdded = $criterion->weight;
                        } elseif ($myNormalized === 'no' && $otherNormalized === 'no') {
                            // Both don't want to move - check if same city
                            $myCity = $this->getAnswer('q_city');
                            $otherCity = $otherUser->getAnswer('q_city');
                            
                            $myCityNormalized = $this->normalizeAnswer('q_city', $myCity);
                            $otherCityNormalized = $this->normalizeAnswer('q_city', $otherCity);
                            
                            if ($myCityNormalized === $otherCityNormalized) {
                                $weightAdded = $criterion->weight;
                            }
                        }
                    } else {
                        // Simple text comparison
                        if ($myNormalized === $otherNormalized) {
                            $weightAdded = $criterion->weight;
                        }
                    }
                    break;
            }

            if ($weightAdded > 0) {
                $matchedWeight += $weightAdded;
            }
        }

        $percentage = $validWeightsSum > 0 
            ? round(($matchedWeight / $validWeightsSum) * 100, 2) 
            : 0;

        return $percentage;
    }

    /**
     * Extract numeric value from string (handles ranges like "20:30")
     */
    private function extractNumericValue($value)
    {
        if (is_numeric($value)) {
            return (int)$value;
        }

        // Handle ranges like "20:30" - return midpoint
        if (preg_match('/(\d+):(\d+)/', $value, $matches)) {
            return (int)(($matches[1] + $matches[2]) / 2);
        }

        // Handle "under_20" type values
        if (strpos($value, 'under') !== false) {
            preg_match('/\d+/', $value, $matches);
            return isset($matches[0]) ? (int)$matches[0] - 5 : null;
        }

        // Handle "above_60" type values
        if (strpos($value, 'above') !== false) {
            preg_match('/\d+/', $value, $matches);
            return isset($matches[0]) ? (int)$matches[0] + 5 : null;
        }

        return null;
    }

    /**
     * Get detailed compatibility breakdown
     */
    public function getCompatibilityDetails(User $otherUser)
    {
        $criteria = \App\Models\QuestionnaireCriterion::all();
        $myAnswers = $this->questionnaireAnswers->keyBy('question_key');
        $otherAnswers = $otherUser->questionnaireAnswers->keyBy('question_key');

        $matchedCriteria = [];
        $unmatchedCriteria = [];

        foreach ($criteria as $criterion) {
            $myAnswer = $myAnswers[$criterion->question_key]->answer ?? null;
            $otherAnswer = $otherAnswers[$criterion->question_key]->answer ?? null;

            if ($myAnswer === null || $otherAnswer === null) {
                continue;
            }

            $myNormalized = $this->normalizeAnswer($criterion->question_key, $myAnswer);
            $otherNormalized = $this->normalizeAnswer($criterion->question_key, $otherAnswer);

            $isMatch = false;

            switch ($criterion->criterion_type) {
                case 'enum':
                    $rules = $criterion->matching_rules;
                    if ($rules && isset($rules[$myNormalized])) {
                        if (in_array($otherNormalized, (array)$rules[$myNormalized])) {
                            $isMatch = true;
                        }
                    } elseif ($myNormalized === $otherNormalized) {
                        $isMatch = true;
                    }
                    break;

                case 'range':
                    $myNum = $this->extractNumericValue($myNormalized);
                    $otherNum = $this->extractNumericValue($otherNormalized);
                    
                    if ($myNum !== null && $otherNum !== null) {
                        $diff = abs($myNum - $otherNum);
                        if ($criterion->question_key === 'q_age') {
                            $isMatch = ($diff <= 10);
                        } else {
                            $isMatch = ($diff <= 3);
                        }
                    }
                    break;

                case 'text':
                    if ($criterion->question_key === 'q_accept_relocation') {
                        if ($myNormalized === 'yes' && $otherNormalized === 'yes') {
                            $isMatch = true;
                        } elseif ($myNormalized === 'no' && $otherNormalized === 'no') {
                            $myCity = $this->normalizeAnswer('q_city', $this->getAnswer('q_city'));
                            $otherCity = $this->normalizeAnswer('q_city', $otherUser->getAnswer('q_city'));
                            $isMatch = ($myCity === $otherCity);
                        }
                    } else {
                        $isMatch = ($myNormalized === $otherNormalized);
                    }
                    break;
            }

            $row = "{$criterion->criterion_name}: {$myAnswer} / {$otherAnswer}";
            
            if ($isMatch) {
                $matchedCriteria[] = $row;
            } else {
                $unmatchedCriteria[] = $row;
            }
        }

        return [
            'matched' => $matchedCriteria,
            'unmatched' => $unmatchedCriteria,
        ];
    }
}