<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if this user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    /**
     * Check if this user is HR.
     */
    public function isHR(): bool
    {
        return $this->type === 'HR';
    }

    /**
     * Check if this user is an applicant.
     */
    public function isApplicant(): bool
    {
        return $this->type === 'applicant';
    }

    /**
     * Get the applicant record associated with this user.
     */
    public function applicant()
    {
        return $this->hasOne(Applicant::class);
    }

    /**
     * Get job posts created by this user (HR).
     */
    public function jobPosts()
    {
        return $this->hasMany(JobPost::class, 'posted_by');
    }

    /**
     * Get job applications submitted by this user (applicant).
     */
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
