<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    /**
     * Display a listing of all interviews.
     */
    public function index()
    {
        $interviews = Interview::with('cvReview.applicant.user')->latest()->get();
        return view('admin.pages.interview.index', compact('interviews'));
    }

    /**
     * Store a newly created interview for a CV review.
     */
    public function store(Request $request, $cv_review_id)
    {
        $request->validate([
            'status'         => 'required|in:noAction,Attend,ABS,Late',
            'interview_date' => 'required|date',
        ]);

        Interview::create([
            'cv_review_id'   => $cv_review_id,
            'status'         => $request->status,
            'interview_date' => $request->interview_date,
        ]);

        return redirect()->back()->with("done", "Interview scheduled successfully.");
    }

    /**
     * Display the specified interview.
     */
    public function show($id)
    {
        $interview = Interview::with('cvReview.applicant.user')->findOrFail($id);
        return view('admin.pages.interview.show', compact('interview'));
    }

    /**
     * Show the form for editing the specified interview.
     */
    public function edit($id)
    {
        $interview = Interview::with('cvReview.applicant.user')->findOrFail($id);
        return view('admin.pages.interview.edit', compact('interview'));
    }

    /**
     * Update the specified interview in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'cv_review_id'   => 'required|exists:cv_reviews,id',
            'status'         => 'required|in:noAction,Attend,ABS,Late',
            'interview_date' => 'required|date',
        ]);

        $interview = Interview::findOrFail($id);
        $interview->update([
            'cv_review_id'   => $request->cv_review_id,
            'status'         => $request->status,
            'interview_date' => $request->interview_date,
        ]);

        return redirect()->route('interview.index')->with('done', 'Interview updated successfully.');
    }

    /**
     * Remove the specified interview from storage.
     */
    public function destroy($id)
    {
        $interview = Interview::findOrFail($id);
        $interview->delete();

        return redirect()->route('interview.index')->with('done', 'Interview deleted successfully.');
    }
}
