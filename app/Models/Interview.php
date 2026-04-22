<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Interview extends Model
{
    use HasFactory;

    protected $table = "interviews";

    protected $fillable = [
        'cv_review_id',
        'status',
        'interview_date',
    ];

    /**
     * Get the CV review that this interview belongs to.
     */
    public function cvReview()
    {
        return $this->belongsTo(CvReview::class, 'cv_review_id');
    }
}
