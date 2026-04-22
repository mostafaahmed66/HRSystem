<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $table = "applicants";

    protected $fillable = [
        'position',
        'exp_years',
        'cv',
        'address',
        'phone',
        'education',
        'linkedIn',
        'user_id',
    ];

    /**
     * Get the user that owns the applicant profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the CV review for this applicant.
     */
    public function cvReview()
    {
        return $this->hasOne(CvReview::class);
    }
}
