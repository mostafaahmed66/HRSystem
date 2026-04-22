<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobPostController extends Controller
{
    /**
     * Display a listing of all job posts (HR view).
     */
    public function index()
    {
        $jobPosts = JobPost::with('postedBy')
            ->withCount('applications')
            ->latest()
            ->get();

        return view('admin.pages.job_posts.index', compact('jobPosts'));
    }

    /**
     * Show the form for creating a new job post.
     */
    public function create()
    {
        return view('admin.pages.job_posts.create');
    }

    /**
     * Store a newly created job post.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string|min:20',
            'requirements' => 'required|string|min:10',
            'location'     => 'required|string|max:255',
            'type'         => 'required|in:full-time,part-time,remote,contract',
            'salary_range' => 'nullable|string|max:100',
            'department'   => 'nullable|string|max:100',
            'deadline'     => 'nullable|date|after_or_equal:today',
        ]);

        JobPost::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'requirements' => $request->requirements,
            'location'     => $request->location,
            'type'         => $request->type,
            'salary_range' => $request->salary_range,
            'department'   => $request->department,
            'deadline'     => $request->deadline,
            'status'       => 'open',
            'posted_by'    => Auth::id(),
        ]);

        return redirect()->route('job_post.index')->with('done', 'Job position posted successfully!');
    }

    /**
     * Display the specified job post with its applications.
     */
    public function show($id)
    {
        $jobPost = JobPost::with('postedBy', 'applications.user')->findOrFail($id);
        return view('admin.pages.job_posts.show', compact('jobPost'));
    }

    /**
     * Show the form for editing the specified job post.
     */
    public function edit($id)
    {
        $jobPost = JobPost::findOrFail($id);
        return view('admin.pages.job_posts.edit', compact('jobPost'));
    }

    /**
     * Update the specified job post.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string|min:20',
            'requirements' => 'required|string|min:10',
            'location'     => 'required|string|max:255',
            'type'         => 'required|in:full-time,part-time,remote,contract',
            'salary_range' => 'nullable|string|max:100',
            'department'   => 'nullable|string|max:100',
            'status'       => 'required|in:open,closed',
            'deadline'     => 'nullable|date',
        ]);

        $jobPost = JobPost::findOrFail($id);
        $jobPost->update($request->only([
            'title', 'description', 'requirements', 'location',
            'type', 'salary_range', 'department', 'status', 'deadline',
        ]));

        return redirect()->route('job_post.index')->with('done', 'Job post updated successfully!');
    }

    /**
     * Remove the specified job post.
     */
    public function destroy($id)
    {
        $jobPost = JobPost::findOrFail($id);
        $jobPost->delete();
        return redirect()->route('job_post.index')->with('done', 'Job post deleted successfully.');
    }

    /**
     * Update the status of a job application (HR action).
     */
    public function updateApplicationStatus(Request $request, $applicationId)
    {
        $request->validate([
            'status'   => 'required|in:pending,reviewed,shortlisted,rejected,accepted',
            'hr_notes' => 'nullable|string|max:1000',
        ]);

        $application = \App\Models\JobApplication::findOrFail($applicationId);
        $application->update([
            'status'   => $request->status,
            'hr_notes' => $request->hr_notes,
        ]);

        return redirect()->back()->with('done', 'Application status updated.');
    }

    /**
     * Download an applicant's CV from a job application.
     */
    public function downloadCv($applicationId)
    {
        $application = \App\Models\JobApplication::findOrFail($applicationId);
        $file_path = public_path("upload/job_cvs/{$application->cv}");

        if (!file_exists($file_path)) {
            return redirect()->back()->with('error', 'CV file not found.');
        }

        return response()->download($file_path);
    }
}
