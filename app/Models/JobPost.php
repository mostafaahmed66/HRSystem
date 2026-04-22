<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobPost extends Model
{
    use HasFactory;

    protected $table = 'job_posts';

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'location',
        'type',
        'salary_range',
        'department',
        'status',
        'deadline',
        'posted_by',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    /**
     * Get the HR user who posted this job.
     */
    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    /**
     * Get all applications for this job post.
     */
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Check if this job post is still open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Check if the deadline has passed.
     */
    public function isExpired(): bool
    {
        return $this->deadline && $this->deadline->isPast();
    }
}
