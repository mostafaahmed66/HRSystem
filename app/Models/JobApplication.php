<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $fillable = [
        'job_post_id',
        'user_id',
        'applicant_name',
        'applicant_email',
        'phone',
        'cover_letter',
        'cv',
        'education',
        'experience_years',
        'linkedIn',
        'status',
        'hr_notes',
    ];

    /**
     * Get the job post this application belongs to.
     */
    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }

    /**
     * Get the user who applied.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
