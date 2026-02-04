<?php

use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ExpertiseController;
use App\Http\Controllers\Backend\EducationController;
use App\Http\Controllers\Backend\PracticalController;
use App\Http\Controllers\Backend\OrganisationalController;
use App\Http\Controllers\Backend\AchievementController;

use App\Http\Controllers\Frontend\ViewController;

use App\Models\Practical;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::resource('dashboard', DashboardController::class);
Route::get('dashboard/{id}/delete', [DashboardController::class, 'confirmDelete'])->name('dashboard.confirmDelete');
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('expertise', ExpertiseController::class);
Route::get('expertise/{id}/delete', [ExpertiseController::class, 'confirmDelete'])->name('expertise.confirmDelete');


Route::resource('about', AboutController::class);
Route::get('about/{id}/delete', [AboutController::class, 'confirmDelete'])->name('about.confirmDelete');

Route::resource('education', EducationController::class);
Route::get('education/{id}/delete', [EducationController::class, 'confirmDelete'])->name('education.confirmDelete');

Route::resource('practical', PracticalController::class);
Route::get('practical/{id}/delete', [PracticalController::class, 'confirmDelete'])->name('practical.confirmDelete');

Route::resource('organisational', OrganisationalController::class);
Route::get('organisational/{id}/delete', [OrganisationalController::class, 'confirmDelete'])->name('organisational.confirmDelete');

Route::resource('achievement', AchievementController::class);
Route::get('achievement/{id}/delete', [AchievementController::class, 'confirmDelete'])->name('achievement.confirmDelete');


Route::get('/', [ViewController::class, 'index'])->name('frontend.home');
