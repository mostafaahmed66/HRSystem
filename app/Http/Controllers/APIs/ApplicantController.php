<?php

namespace App\Http\Controllers\APIs;

use App\Models\User;
use App\Models\Applicant;
use App\Mail\AddNewUserMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ApplicantController extends Controller
{
    /**
     * Display a listing of all applicants.
     */
    public function index()
    {
        $applicants = Applicant::with("user")->latest()->get();

        return response()->json([
            "status"  => 200,
            "data"    => $applicants,
            "message" => "All applicant data",
        ], 200);
    }

    /**
     * Store a newly created applicant via API.
     */
    public function store(Request $request)
    {
        // Validate BEFORE creating anything
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'position'   => 'required|string|max:255',
            'exp_years'  => 'required|numeric|min:0',
            'address'    => 'required|string|max:500',
            'phone'      => 'required|string|max:20',
            'education'  => 'required|string|max:255',
            'linkedIn'   => 'nullable|url|max:500',
            'cv'         => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
        ]);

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

            $applicant = Applicant::create([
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

            try {
                Mail::to($user->email)->send(new AddNewUserMail($user, $password));
            } catch (\Exception $e) {
                \Log::warning('Failed to send welcome email: ' . $e->getMessage());
            }

            return response()->json([
                "status"  => 201,
                "data"    => $applicant->load('user'),
                "message" => "Applicant created successfully",
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "status"  => 500,
                "message" => "Failed to create applicant: " . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified applicant.
     */
    public function show($id)
    {
        $applicant = Applicant::with("user")->find($id);

        if (!$applicant) {
            return response()->json([
                "status"  => 404,
                "message" => "Applicant not found",
            ], 404);
        }

        return response()->json([
            "status"  => 200,
            "data"    => $applicant,
            "message" => "Applicant data retrieved",
        ], 200);
    }

    /**
     * Download the applicant's CV file.
     */
    public function download($id)
    {
        $applicant = Applicant::find($id);

        if (!$applicant) {
            return response()->json([
                "status"  => 404,
                "message" => "Applicant not found",
            ], 404);
        }

        $file_path = public_path("upload/{$applicant->cv}");

        if (!file_exists($file_path)) {
            return response()->json([
                "status"  => 404,
                "message" => "CV file not found",
            ], 404);
        }

        return response()->download($file_path);
    }
}
