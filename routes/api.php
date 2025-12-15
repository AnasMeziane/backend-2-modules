<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ReponseController;
use App\Http\Controllers\Api\TentativeController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\GroupeController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::apiResource('quizzes', QuizController::class);
    Route::get('/quizzes/available/student', [QuizController::class, 'availableForStudent']);
    Route::get('/quizzes/by-professor/{professorId}', [QuizController::class, 'byProfessor']);

    Route::apiResource('modules', ModuleController::class);
    Route::apiResource('groupes', GroupeController::class);

    Route::get('/quizzes/{quizId}/questions', [QuestionController::class, 'index']);
    Route::post('/quizzes/{quizId}/questions', [QuestionController::class, 'store']);
    Route::get('/questions/{id}', [QuestionController::class, 'show']);
    Route::put('/questions/{id}', [QuestionController::class, 'update']);
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy']);

    Route::get('/questions/{questionId}/reponses', [ReponseController::class, 'index']);
    Route::post('/questions/{questionId}/reponses', [ReponseController::class, 'store']);
    Route::get('/reponses/{id}', [ReponseController::class, 'show']);
    Route::put('/reponses/{id}', [ReponseController::class, 'update']);
    Route::delete('/reponses/{id}', [ReponseController::class, 'destroy']);

    Route::get('/tentatives', [TentativeController::class, 'index']);
    Route::post('/quizzes/{quizId}/start', [TentativeController::class, 'start']);
    Route::post('/tentatives/{tentativeId}/submit', [TentativeController::class, 'submit']);
    Route::get('/tentatives/{id}', [TentativeController::class, 'show']);
    Route::get('/tentatives/student/my-attempts', [TentativeController::class, 'myAttempts']);
    Route::get('/quizzes/{quizId}/attempts', [TentativeController::class, 'quizAttempts']);

    Route::get('/quizzes/{quizId}/statistics', [StatisticsController::class, 'quizStatistics']);
    Route::get('/students/{studentId}/statistics', [StatisticsController::class, 'studentStatistics']);
    Route::get('/modules/{moduleId}/statistics', [StatisticsController::class, 'moduleStatistics']);
    Route::get('/dashboard/professor', [StatisticsController::class, 'professorDashboard']);
    Route::get('/dashboard/student', [StatisticsController::class, 'studentDashboard']);
});
