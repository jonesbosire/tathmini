<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAttemptEvent extends Model
{
    protected $fillable = ['assessment_attempt_id','type','meta','occurred_at'];

    protected $casts = [
        'meta' => 'array',
        'occurred_at' => 'datetime',
    ];

    public function attempt()
    {
        return $this->belongsTo(\App\Models\AssessmentAttempt::class, 'assessment_attempt_id');
    }
}
