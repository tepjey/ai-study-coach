<?php

use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\StudyNoteController;
use App\Http\Controllers\StudyProfileController;
use App\Http\Controllers\WeeklyStudyPlanController;
use App\Models\Flashcard;
use App\Models\StudyNote;
use App\Models\StudyProfile;
use App\Models\WeeklyStudyPlan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'profileCount' => StudyProfile::count(),
        'noteCount' => StudyNote::count(),
        'planCount' => WeeklyStudyPlan::count(),
        'flashcardCount' => Flashcard::count(),
        'recentPlans' => WeeklyStudyPlan::with('studyNote')->latest()->take(3)->get(),
    ]);
})->name('dashboard');

Route::resource('profiles', StudyProfileController::class);
Route::resource('notes', StudyNoteController::class);
Route::resource('plans', WeeklyStudyPlanController::class);
Route::post('plans/{plan}/adjust', [WeeklyStudyPlanController::class, 'adjust'])->name('plans.adjust');
Route::resource('flashcards', FlashcardController::class);
Route::post('flashcards/generate', [FlashcardController::class, 'generateFromNote'])->name('flashcards.generate');
