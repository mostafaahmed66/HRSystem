<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobBoardController extends Controller
{
    /**
     * Display all open job posts (applicant-facing job board).
     */
    public function index()
    {
        $jobPosts = JobPost::where('status', 'open')
            ->where(function ($query) {
                $query->whereNull('deadline')
                      ->orWhere('deadline', '>=', now());
            })
            ->with('postedBy')
            ->latest()
            ->get();

        return view('job_board.index', compact('jobPosts'));
    }

    /**
     * Display a single job post detail.
     */
    public function show($id)
    {
        $jobPost = JobPost::where('status', 'open')->findOrFail($id);

        // Check if user already applied
        $hasApplied = false;
        if (Auth::check()) {
            $hasApplied = JobApplication::where('job_post_id', $id)
                ->where('user_id', Auth::id())
                ->exists();
        }

        return view('job_board.show', compact('jobPost', 'hasApplied'));
    }

    /**
     * Submit an application for a job post.
     */
    public function apply(Request $request, $id)
    {
        $jobPost = JobPost::where('status', 'open')->findOrFail($id);

        // Check if already applied
        $alreadyApplied = JobApplication::where('job_post_id', $id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied to this position.');
        }

        $request->validate([
            'applicant_name'   => 'required|string|max:255',
            'applicant_email'  => 'required|email|max:255',
            'phone'            => 'required|string|max:20',
            'education'        => 'required|string|max:255',
            'experience_years' => 'required|string|max:50',
            'linkedIn'         => 'nullable|url|max:500',
            'cover_letter'     => 'nullable|string|max:2000',
            'cv'               => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Store CV
        $cv_name = time() . '_' . Auth::id() . '_' . $request->file('cv')->getClientOriginalName();
        $request->file('cv')->move(public_path('upload/job_cvs'), $cv_name);

        JobApplication::create([
            'job_post_id'      => $id,
            'user_id'          => Auth::id(),
            'applicant_name'   => $request->applicant_name,
            'applicant_email'  => $request->applicant_email,
            'phone'            => $request->phone,
            'education'        => $request->education,
            'experience_years' => $request->experience_years,
            'linkedIn'         => $request->linkedIn ?? '',
            'cover_letter'     => $request->cover_letter ?? '',
            'cv'               => $cv_name,
            'status'           => 'pending',
        ]);

        return redirect()->route('job_board.show', $id)->with('done', 'Your application has been submitted successfully!');
    }

    /**
     * Display the applicant's own applications.
     */
    public function myApplications()
    {
        $applications = JobApplication::where('user_id', Auth::id())
            ->with('jobPost')
            ->latest()
            ->get();

        return view('job_board.my_applications', compact('applications'));
    }
}
