<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* =========================
     | Organization relationships
     ========================= */

    public function organizationMemberships()
    {
        return $this->hasMany(\App\Models\OrganizationUser::class);
    }

    public function organizations()
    {
        return $this->belongsToMany(
            \App\Models\Organization::class,
            'organization_users'
        )
        ->withPivot('role')
        ->withTimestamps();
    }

    public function currentOrganization(): ?\App\Models\Organization
    {
        return $this->organizations()->first();
    }
}
