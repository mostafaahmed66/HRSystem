<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvReview extends Model
{
    protected $table = "cv_reviews";

    protected $fillable = [
        'applicant_id',
        'status',
        'notes',
    ];

    /**
     * Get the applicant this review belongs to.
     */
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    /**
     * Get the interviews for this CV review.
     */
    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }
}
