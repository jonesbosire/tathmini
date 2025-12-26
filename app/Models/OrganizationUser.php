<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationUser extends Model
{
    protected $fillable = ['organization_id','user_id','role'];

public function organization()
{
    return $this->belongsTo(\App\Models\Organization::class);
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

}