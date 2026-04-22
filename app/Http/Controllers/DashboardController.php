<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;
use App\Models\CvReview;
use App\Models\Interview;
use App\Models\JobPost;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the HR dashboard with real statistics.
     */
    public function index()
    {
        // Real counts from database
        $totalApplicants  = Applicant::count();
        $totalInterviews  = Interview::count();
        $totalCvReviews   = CvReview::count();
        $totalUsers        = User::count();

        // Job Board stats
        $totalJobPosts     = JobPost::count();
        $openJobPosts      = JobPost::where('status', 'open')->count();
        $totalApplications = JobApplication::count();
        $pendingApplications = JobApplication::where('status', 'pending')->count();

        // CV Review status counts
        $acceptedCount = CvReview::where('status', 'accepted')->count();
        $rejectedCount = CvReview::where('status', 'rejected')->count();
        $waitingCount  = CvReview::where('status', 'waiting')->count();

        // Interview status counts
        $attendCount   = Interview::where('status', 'Attend')->count();
        $absCount      = Interview::where('status', 'ABS')->count();
        $lateCount     = Interview::where('status', 'Late')->count();
        $noActionCount = Interview::where('status', 'noAction')->count();

        // Recent applicants (last 5)
        $recentApplicants = Applicant::with('user', 'cvReview')
            ->latest()
            ->take(5)
            ->get();

        // Upcoming interviews (latest 5)
        $upcomingInterviews = Interview::with('cvReview.applicant.user')
            ->latest()
            ->take(5)
            ->get();

        // Pending CV reviews (status = waiting)
        $pendingReviews = CvReview::with('applicant.user')
            ->where('status', 'waiting')
            ->latest()
            ->take(5)
            ->get();

        // Recent public job board applications
        $recentJobApplications = JobApplication::with('jobPost', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.pages.index', compact(
            'totalApplicants',
            'totalInterviews',
            'totalCvReviews',
            'totalUsers',
            'totalJobPosts',
            'openJobPosts',
            'totalApplications',
            'pendingApplications',
            'acceptedCount',
            'rejectedCount',
            'waitingCount',
            'attendCount',
            'absCount',
            'lateCount',
            'noActionCount',
            'recentApplicants',
            'upcomingInterviews',
            'pendingReviews',
            'recentJobApplications'
        ));
    }
}

