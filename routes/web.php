<?php

use App\Http\Controllers\Candidate;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Report;
use App\Models\Majors;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Login;
use App\Http\Controllers\User;
use App\Http\Controllers\Master\Musers;
use App\Http\Controllers\Master\Mjobs;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::fallback(function () {
    return response()->view('layout.main.404', [], 404);
});

// guest
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/job', [HomeController::class, 'list'])->name('job');
Route::post('/jobs/filter', [HomeController::class, 'filterJobs'])->name('jobs.filter');
Route::get('/jobs/category/{category}', [HomeController::class, 'jobsByCategory'])->name('jobs.by_category');
Route::get('/detail/{id}', [HomeController::class, 'detail'])->name('job.detail');
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2,RL3'])->group(function () {
    Route::post('/job-apply/{id}', [HomeController::class, 'jobApply'])->name('job.apply');
});
Route::post('/logout', [Login::class, 'logout'])->name('logout');

// login & register
Route::get('/login', [Login::class, 'index'])->name('login');
Route::post('/login', [Login::class, 'authenticate']);
Route::get('/register', [Login::class, 'create'])->name('register');
Route::post('/registerAccount', [User::class, 'register']);
Route::get('/forgot-password', [Login::class, 'forgotPassword']);
Route::post('/forgot-user-password', [User::class, 'forgotPassword']);
Route::get('/verifyEmail', [Login::class, 'verifyEmail'])->name('verifyEmail');
Route::post('/verify-user-email', [User::class, 'verifyEmail']);
Route::post('/resend-verify-email', [User::class, 'resendVerifyEmail']);

// main
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2,RL3'])->group(function () {
    Route::get('/profile', [User::class, 'profileUser'])->name('profile');
    Route::get('/account-detail', [User::class, 'accountDetail'])->name('accountDetail');
    Route::get('/job-apply', [User::class, 'listJobUser'])->name('jobApply');
    Route::get('/job-saved', [User::class, 'listJobSavedUser'])->name('jobSaved');
    Route::post('/update-profile', [User::class, 'updateProfile']);
    Route::post('/updateAccount', [User::class, 'updateAccount']);
    Route::post('/resetPass', [User::class, 'resetPassword']);
    Route::post('/uploadImageProfile', [User::class, 'imageUser']);
    Route::get('/download-cv/{id}', [User::class, 'downloadCV']);
    Route::post('/deleteCV', [User::class, 'deleteCV'])->name('deleteCV');
});
Route::get('/search-university', [User::class, 'searchUniversity']);
Route::get('/search-majors', [User::class, 'searchMajor']);

// pic
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2'])->get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');

// user pic
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2'])->prefix('user')->group(function () {
    Route::get('/profile', [User::class, 'profileUserPIC'])->name('user.profile');
    Route::get('/list', [Musers::class, 'listUser'])->name('user.list');
    Route::get('/create', [Musers::class, 'createUser'])->name('user.create');
    Route::post('/save', [Musers::class, 'saveUser'])->name('user.save');
    Route::get('/edit/{id}', [Musers::class, 'editUser'])->name('user.edit');
    Route::post('/update/{id}', [Musers::class, 'updateUser'])->name('user.update');
    Route::post('/reset-password/{id}', [Musers::class, 'resetPassword'])->name('user.resetPassword');
    Route::post('/delete/{id}', [Musers::class, 'deleteUser'])->name('user.delete');
});

// job pic
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2'])->prefix('job')->group(function () {
    Route::get('/list', [Mjobs::class, 'listJob'])->name('job.list');
    Route::get('/create', [Mjobs::class, 'createJob'])->name('job.create');
    Route::post('/save', [Mjobs::class, 'saveJob'])->name('job.save');
    Route::get('/edit/{id}', [Mjobs::class, 'editJob'])->name('job.edit');
    Route::get('/update/{id}', [Mjobs::class, 'updateJob'])->name('job.update');
    Route::get('/duplicate/{id}', [Mjobs::class, 'duplicateJob'])->name('job.duplicate');
    Route::post('/saveDuplicate/{id}', [Mjobs::class, 'saveDuplicateJob'])->name('job.saveDuplicate');
    Route::post('/update-status/{id}', [Mjobs::class, 'updateJobStatus'])->name('job.updateStatus');
    Route::post('/delete/{id}', [Mjobs::class, 'deleteJob'])->name('job.delete');
});

// candidate pic
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2'])->prefix('candidate')->group(function () {
    Route::get('/list/{id}', [Candidate::class, 'listCandidate'])->name('candidate.list');
    Route::post('/progress/{jobId}/{userId}', [Candidate::class, 'updateProgressCandidate'])->name('candidate.updateProgress');
    Route::post('/reject/{jobId}/{userId}', [Candidate::class, 'rejectCandidate'])->name('candidate.reject');
    Route::get('/detail/{id}', [Candidate::class, 'getCandidateDetail'])->name('candidate.detail');
});

// report pic
Route::middleware(['checkLoggedIn', 'checkUserRole:RL1,RL2'])->prefix('report')->group(function () {
    Route::get('/list', [Report::class, 'listJobReport'])->name('report.list'); 
    Route::get('/candidate/{id}', [Report::class, 'listCandidateReport'])->name('report.candidate');
    Route::get('/export-candidates/{type}', [Report::class, 'export'])->name('export.candidates');
});