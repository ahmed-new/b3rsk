<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class QuestionnaireQuestion extends Model
{
    use HasFactory;
    protected $table = 'questionnaire_questions';
    protected $fillable = [
        'type',
        'question_key',
        'text',
        'input_type',
        'options',
        'order_index',
        'is_required',
        'is_active',
    ];
    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
    ];
      public function user()
    {
        return $this->belongsTo(User::class);
    }
}
