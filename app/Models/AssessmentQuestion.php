<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentQuestion extends Model
{
    protected $fillable = [
        'assessment_id','type','prompt','required','order','meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'required' => 'boolean',
    ];

    public function assessment()
    {
        return $this->belongsTo(\App\Models\Assessment::class);
    }

    public function options()
    {
        return $this->hasMany(\App\Models\AssessmentQuestionOption::class)->orderBy('order');
    }
}
