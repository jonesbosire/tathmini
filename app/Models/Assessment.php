<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'organization_id','title','description','status','time_limit_minutes','settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function organization()
    {
        return $this->belongsTo(\App\Models\Organization::class);
    }

    public function questions()
    {
        return $this->hasMany(\App\Models\AssessmentQuestion::class)->orderBy('order');
    }

    public function attempts()
    {
        return $this->hasMany(\App\Models\AssessmentAttempt::class);
    }

}
