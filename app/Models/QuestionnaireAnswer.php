<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class QuestionnaireAnswer extends Model
{
    use HasFactory;

    protected $table = 'questionnaire_answers';

    protected $fillable = [
        'questionnaire_id',
        'question_id',
        'question_key',
        'answer',
        'step_index',
        'is_locked',
        'user_id',
        'open_answer',
        'health_disease',
        'origin_region',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
    ];

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function question()
    {
        return $this->belongsTo(QuestionnaireQuestion::class, 'question_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }


    public function getResolvedAnswerAttribute()
    {
        foreach (['answer', 'open_answer', 'origin_region', 'health_disease'] as $field) {
            $value = $this->{$field} ?? null;
            if (is_array($value)) {
                $value = array_values(array_filter($value, fn ($item) => $item !== null && trim((string) $item) !== ''));
                if (!empty($value)) {
                    return $value;
                }
                continue;
            }

            if ($value === null) {
                continue;
            }

            $stringValue = trim((string) $value);
            if ($stringValue === '' || $stringValue === '[]' || $stringValue === 'null') {
                continue;
            }

            $decoded = json_decode($stringValue, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $decoded = array_values(array_filter($decoded, fn ($item) => $item !== null && trim((string) $item) !== ''));
                if (!empty($decoded)) {
                    return $decoded;
                }
                continue;
            }

            return $stringValue;
        }

        return null;
    }

}

