<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAttempt extends Model
{
    protected $fillable = [
    'assessment_id','candidate_name','candidate_email',
    'started_at','expires_at','submitted_at','status',
    'last_seen_at','risk_score','risk_level',
    ];

    protected $casts = [
    'started_at' => 'datetime',
    'expires_at' => 'datetime',
    'submitted_at' => 'datetime',
    'last_seen_at' => 'datetime',
    ];


    public function assessment()
    {
        return $this->belongsTo(\App\Models\Assessment::class);
    }

    public function answers()
    {
        return $this->hasMany(\App\Models\AssessmentAnswer::class);
    }

    public function events()
    {
        return $this->hasMany(\App\Models\AssessmentAttemptEvent::class, 'assessment_attempt_id');
    }

}
