<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;
use App\Mail\AddNewUserMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\models\JobApplication;

class ApplicantController extends Controller
{
    /**
     * Display a listing of all applicants.
     */
    public function index()
    {
        $applicants = JobApplication::with("user")->latest()->get();
        return view('admin.pages.applicants.index', compact("applicants"));
    }

    /**
     * Show the form for creating a new applicant.
     */  
    public function create()
    {
        return view("admin.pages.applicants.create");
    }

    /**
     * Store a newly created applicant in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string|max:500',
            'position'   => 'required|string|max:255',
            'exp_years'  => 'required|numeric|min:0|max:50',
            'education'  => 'required|string|max:255',
            'linkedIn'   => 'nullable|url|max:500',
            'cv'         => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
        ]);

        // Generate a random password for the applicant
        $password = Str::random(10);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($password),
                'type'     => 'applicant',
            ]);

            $cv_name = time() . '_' . $request->file('cv')->getClientOriginalName();
            $request->file('cv')->move(public_path('upload'), $cv_name);

            Applicant::create([
                'position'   => $request->position,
                'exp_years'  => $request->exp_years,
                'address'    => $request->address,
                'phone'      => $request->phone,
                'education'  => $request->education,
                'linkedIn'   => $request->linkedIn ?? '',
                'user_id'    => $user->id,
                'cv'         => $cv_name,
            ]);

            DB::commit();

            // Send welcome email with credentials
            try {
                Mail::to($user->email)->send(new AddNewUserMail($user, $password));
            } catch (\Exception $e) {
                // Log the error but don't fail the request
                \Log::warning('Failed to send welcome email: ' . $e->getMessage());
            }

            return redirect()->route("applicant.index")->with("done", "Applicant created successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create applicant: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified applicant.
     */
    public function show($id)
    {
        $applicant = Applicant::with("user", "cvReview")->findOrFail($id);
        return view("admin.pages.applicants.show", compact("applicant"));
    }

    /**
     * Download the applicant's CV file.
     */
    public function download($id)
    {
        $applicant = Applicant::findOrFail($id);
        $file_path = public_path("upload/{$applicant->cv}");

        if (!file_exists($file_path)) {
            return redirect()->back()->with('error', 'CV file not found.');
        }

        return response()->download($file_path);
    }
}
