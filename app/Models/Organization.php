<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
    'name','slug','billing_email','status',
    'industry','company_size','country','phone','hiring_volume',
];

public function members()
{
    return $this->hasMany(\App\Models\OrganizationUser::class);
}

public function users()
{
    return $this->belongsToMany(\App\Models\User::class, 'organization_users')
        ->withPivot('role')
        ->withTimestamps();
}

//Assessments relationship
public function assessments()
{
    return $this->hasMany(\App\Models\Assessment::class);
}

}
