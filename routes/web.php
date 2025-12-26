<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Assessments\AssessmentController;
use App\Http\Controllers\Assessments\AssessmentQuestionController;
use App\Http\Controllers\Assessments\CandidateAssessmentController;
use App\Http\Controllers\Assessments\AssessmentResultsController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

//Dashboard Route with EnsureHasOrganization Middleware
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'has.org'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Super Admin Routes
Route::middleware(['auth', 'verified', 'super.admin'])->group(function () {
    Route::get('/admin', AdminDashboardController::class)->name('admin.dashboard');
});

//
Route::middleware(['auth','verified','has.org'])->group(function () {
    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/{assessmentId}/builder', [AssessmentController::class, 'builder'])
        ->name('assessments.builder');

    Route::post('/assessments/{assessmentId}/questions', [AssessmentQuestionController::class, 'store'])
    ->name('assessments.questions.store');

    Route::patch('/assessments/{assessmentId}/questions/{questionId}', [AssessmentQuestionController::class, 'update'])
    ->name('assessments.questions.update');

    Route::delete('/assessments/{assessmentId}/questions/{questionId}', [AssessmentQuestionController::class, 'destroy'])
        ->name('assessments.questions.destroy');

    Route::post('/assessments/{assessmentId}/questions/{questionId}/move', [AssessmentQuestionController::class, 'move'])
        ->name('assessments.questions.move');

    Route::post('/assessments/{assessmentId}/publish', [AssessmentController::class, 'publish'])
    ->name('assessments.publish');

    Route::post('/assessments/{assessmentId}/unpublish', [AssessmentController::class, 'unpublish'])
        ->name('assessments.unpublish');

    Route::get('/assessments/{assessmentId}/results', [AssessmentResultsController::class, 'index'])
        ->name('assessments.results.index');

    Route::get('/assessments/{assessmentId}/results/{attemptId}', [AssessmentResultsController::class, 'show'])
        ->name('assessments.results.show');

    Route::post('/t/{assessment}/attempt/{attempt}/event', [CandidateAssessmentController::class, 'event'])
        ->name('assessments.public.event');



});

//Public Candidate Assessment Routes    
Route::get('/t/{assessment}', [CandidateAssessmentController::class, 'intro'])
    ->name('assessments.public.intro');

Route::post('/t/{assessment}/start', [CandidateAssessmentController::class, 'start'])
    ->name('assessments.public.start');

Route::get('/t/{assessment}/attempt/{attempt}', [CandidateAssessmentController::class, 'run'])
    ->name('assessments.public.run');

Route::post('/t/{assessment}/attempt/{attempt}/save', [CandidateAssessmentController::class, 'save'])
    ->name('assessments.public.save');

Route::post('/t/{assessment}/attempt/{attempt}/submit', [CandidateAssessmentController::class, 'submit'])
    ->name('assessments.public.submit');



require __DIR__.'/auth.php';
