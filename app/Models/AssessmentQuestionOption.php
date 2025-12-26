<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentQuestionOption extends Model
{
    protected $fillable = [
        'assessment_question_id','label','value','order','is_correct','weight',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(\App\Models\AssessmentQuestion::class, 'assessment_question_id');
    }
}
