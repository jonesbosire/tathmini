<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    protected $fillable = [
        'assessment_attempt_id','assessment_question_id','answer',
    ];

    protected $casts = [
        'answer' => 'array',
    ];

    public function attempt()
    {
        return $this->belongsTo(\App\Models\AssessmentAttempt::class);
    }

    public function question()
    {
        return $this->belongsTo(\App\Models\AssessmentQuestion::class);
    }
}
