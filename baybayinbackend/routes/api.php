<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\TranslatorController;
use App\Http\Controllers\PromoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Default authenticated user route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Lessons (CRUD)
Route::get('/lessons', [LessonController::class, 'index']);          // Get all lessons
Route::get('/lessons/{id}', [LessonController::class, 'show']);      // Get specific lesson
Route::post('/lessons', [LessonController::class, 'store']);         // Create new lesson
Route::put('/lessons/{id}', [LessonController::class, 'update']);    // Update a lesson
Route::delete('/lessons/{id}', [LessonController::class, 'destroy']); // Delete a lesson

// Quizzes
Route::get('/lessons/{id}/quiz', [QuizController::class, 'getQuiz']); 
Route::post('/lessons/{id}/quiz/submit', [QuizController::class, 'submitQuiz']);

// Translator
Route::post('/translate', [TranslatorController::class, 'translate']);

// Promotional Contents
Route::get('/promotions', [PromoController::class, 'index']);
