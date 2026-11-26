<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LguDirectoryController;
use App\Http\Controllers\GuidelinesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\LGUDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/guidelines', [GuidelinesController::class, 'index'])->name('guidelines');
Route::get('/lgu-directory', [LguDirectoryController::class, 'index'])->name('lgu.directory');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Submission Routes
|--------------------------------------------------------------------------
*/

Route::get('/submissions/business-masterlist', [SubmissionController::class, 'businessMasterlist'])->name('submissions.business-masterlist');
Route::post('/submissions/business-masterlist', [SubmissionController::class, 'storeBusinessMasterlist'])->name('submissions.business-masterlist.store');

Route::get('/submissions/construction-projects', [SubmissionController::class, 'constructionProjects'])->name('submissions.construction-projects');
Route::post('/submissions/construction-projects', [SubmissionController::class, 'storeConstructionProjects'])->name('submissions.construction-projects.store');

Route::get('/submissions/human-resource', [SubmissionController::class, 'humanResource'])->name('submissions.human-resource');
Route::post('/submissions/human-resource', [SubmissionController::class, 'storeHumanResource'])->name('submissions.human-resource.store');

Route::get('/submissions/focal-person', [SubmissionController::class, 'focalPerson'])->name('submissions.focal-person');
Route::post('/submissions/focal-person', [SubmissionController::class, 'storeFocalPerson'])->name('submissions.focal-person.store');

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/ppa', [DashboardController::class, 'ppa'])->name('dashboard.ppa');
Route::get('/dashboard/plds', [DashboardController::class, 'plds'])->name('dashboard.plds');
Route::get('/dashboard/ppa/results', [DashboardController::class, 'ppaResults'])->name('ppa.results');
Route::get('/psic', [DashboardController::class, 'psic'])->name('psic');

/*
|--------------------------------------------------------------------------
| LGU Portal Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/lgu/dashboard', [LGUDashboardController::class, 'index'])->name('lgu.dashboard');
    Route::get('/lgu/submissions', [LGUDashboardController::class, 'submissions'])->name('lgu.submissions.index');
    Route::get('/lgu/submissions/{submission}', [LGUDashboardController::class, 'showSubmission'])->name('lgu.submissions.show');
});

/*
|--------------------------------------------------------------------------
| About Routes
|--------------------------------------------------------------------------
*/

Route::get('/about/portal', [AboutController::class, 'portal'])->name('about.portal');
Route::get('/about/ppa', [AboutController::class, 'ppa'])->name('about.ppa');
Route::get('/about/plds', [AboutController::class, 'plds'])->name('about.plds');

/*
|--------------------------------------------------------------------------
| Search Route
|--------------------------------------------------------------------------
*/

Route::get('/search', [SearchController::class, 'index'])->name('search');

/*
|--------------------------------------------------------------------------
| Authentication Routes (PSA Admin)
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function () {
    return redirect()->route('filament.admin.auth.login');
})->name('admin.login');

/*
|--------------------------------------------------------------------------
| Filament Admin Panel Routes
|--------------------------------------------------------------------------
*/

// Filament routes are automatically registered by the panel