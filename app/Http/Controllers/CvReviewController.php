<?php

namespace App\Http\Controllers;

use App\Models\CvReview;
use Illuminate\Http\Request;

class CvReviewController extends Controller
{
    /**
     * Display a listing of all CV reviews.
     */
    public function index()
    {
        $reviews = CvReview::with('applicant.user')->latest()->get();
        return view('admin.pages.cv_reviews.index', compact('reviews'));
    }

    /**
     * Store a newly created CV review for an applicant.
     */
    public function store(Request $request, $applicant_id)
    {
        $request->validate([
            'status' => 'required|in:waiting,accepted,rejected',
            'notes'  => 'nullable|string|max:1000',
        ]);

        // Check if a review already exists for this applicant
        $exists = CvReview::where('applicant_id', $applicant_id)->exists();

        if ($exists) {
            return redirect()->back()->with("error", "This applicant already has a CV review.");
        }

        CvReview::create([
            'applicant_id' => $applicant_id,
            'status'       => $request->status,
            'notes'        => $request->notes ?? 'Empty Notes',
        ]);

        return redirect()->back()->with("done", "CV Review submitted successfully.");
    }

    /**
     * Display the specified CV review with applicant details.
     */
    public function show($id)
    {
        $review = CvReview::with('applicant.user', 'interviews')->findOrFail($id);
        return view('admin.pages.cv_reviews.show', compact('review'));
    }
}
