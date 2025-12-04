<?php
    use App\Http\Controllers\Blade\HomeController;
    use App\Http\Controllers\Blade\QuizViewController;
use App\Http\Controllers\HomeController as ControllersHomeController;
use App\Http\Controllers\QuizController;
    use Illuminate\Support\Facades\Route;

    Route::get('/', [ControllersHomeController::class, 'welcome'])->name('welcome');
    Route::get('/description', [ControllersHomeController::class, 'description'])->name('description');

    Route::get('/quiz/level/{id}', [QuizController::class, 'show'])->name('quiz.level');
    Route::post('/quiz/level/{id}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/result/{id}', [QuizController::class, 'result'])->name('quiz.result');

    Route::middleware('auth')->group(function () {
    Route::get('/score', [QuizController::class, 'score'])->name('quiz.score');
    Route::get('/talents', [QuizController::class, 'talents'])->name('quiz.talents');
    });
