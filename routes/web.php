<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ApplicantRule;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CvReviewController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\JobBoardController;

Route::get('/', function () {
    return redirect()->route('job_board.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ==========================================
// PUBLIC JOB BOARD (Applicants browse jobs)
// ==========================================
Route::prefix("jobs")->name("job_board.")->group(function () {
    Route::get("/", [JobBoardController::class, 'index'])->name('index');
    Route::get("/{id}", [JobBoardController::class, 'show'])->name('show');
});

// Applicant actions (must be logged in)
Route::middleware('auth')->group(function () {
    Route::post("/jobs/{id}/apply", [JobBoardController::class, 'apply'])->name('job_board.apply');
    Route::get("/my-applications", [JobBoardController::class, 'myApplications'])->name('job_board.my_applications');
});

// ==========================================
// AUTHENTICATED ROUTES (Admin/HR Panel)
// ==========================================
Route::middleware(['auth', 'HrAdminRule'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users Management (Admin only)
    Route::prefix("user")->name("user.")->group(function () {
        Route::get("/", [UserController::class, 'index'])->name('index');
        Route::get("/create", [UserController::class, 'create'])->name('create');
        Route::post("/store", [UserController::class, 'store'])->name('store');
        Route::get("/show/{id}", [UserController::class, 'show'])->name('show');
        Route::get("/edit/{id}", [UserController::class, 'edit'])->name('edit');
        Route::put("/update/{id}", [UserController::class, 'update'])->name('update');
        Route::delete("/destroy/{id}", [UserController::class, 'destroy'])->name('destroy');
    });

    // Applicants Management
    Route::prefix("applicant")->name("applicant.")->group(function () {
        Route::get("/", [ApplicantController::class, 'index'])->name('index');
        Route::get("/create", [ApplicantController::class, 'create'])->name('create');
        Route::post("/store", [ApplicantController::class, 'store'])->name('store');
        Route::get("/show/{id}", [ApplicantController::class, 'show'])->name('show');
        Route::get("/download/{id}", [ApplicantController::class, 'download'])->name('download');
    });

    // CV Reviews Management
    Route::prefix("cv_review")->name("cv_review.")->group(function () {
        Route::get("/", [CvReviewController::class, 'index'])->name('index');
        Route::post("/store/{id}", [CvReviewController::class, 'store'])->name('store');
        Route::get("/show/{id}", [CvReviewController::class, 'show'])->name('show');
    });

    // Interviews Management
    Route::prefix("interview")->name("interview.")->group(function () {
        Route::get("/", [InterviewController::class, 'index'])->name('index');
        Route::post("/store/{id}", [InterviewController::class, 'store'])->name('store');
        Route::get("/show/{id}", [InterviewController::class, 'show'])->name('show');
        Route::get("/edit/{id}", [InterviewController::class, 'edit'])->name('edit');
        Route::put("/update/{id}", [InterviewController::class, 'update'])->name('update');
        Route::delete("/destroy/{id}", [InterviewController::class, 'destroy'])->name('destroy');
    });

    // Job Posts Management (HR/Admin)
    Route::prefix("job-posts")->name("job_post.")->group(function () {
        Route::get("/", [JobPostController::class, 'index'])->name('index');
        Route::get("/create", [JobPostController::class, 'create'])->name('create');
        Route::post("/store", [JobPostController::class, 'store'])->name('store');
        Route::get("/show/{id}", [JobPostController::class, 'show'])->name('show');
        Route::get("/edit/{id}", [JobPostController::class, 'edit'])->name('edit');
        Route::put("/update/{id}", [JobPostController::class, 'update'])->name('update');
        Route::delete("/destroy/{id}", [JobPostController::class, 'destroy'])->name('destroy');
        Route::put("/application/{id}/status", [JobPostController::class, 'updateApplicationStatus'])->name('application.status');
        Route::get("/application/{id}/download", [JobPostController::class, 'downloadCv'])->name('application.download');
    });
});

require __DIR__ . '/auth.php';
