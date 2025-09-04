<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillTestController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('skill-test')->group(function () {
    Route::get('/', [SkillTestController::class, 'index'])->name('skill-test.index');

    Route::post('/slug', [SkillTestController::class, 'slugWeb'])->name('skill-test.slug');
    Route::post('/word-count', [SkillTestController::class, 'wordCountWeb'])->name('skill-test.wordCount');
    Route::post('/most-expensive', [SkillTestController::class, 'mostExpensiveWeb'])->name('skill-test.mostExpensive');
    Route::post('/factorial', [SkillTestController::class, 'factorialWeb'])->name('skill-test.factorial');
    Route::post('/password-strong', [SkillTestController::class, 'passwordStrongWeb'])->name('skill-test.passwordStrong');
    Route::post('/palindrome', [SkillTestController::class, 'palindromeWeb'])->name('skill-test.palindrome');
    Route::get('/fizz-buzz', [SkillTestController::class, 'fizzBuzzWeb'])->name('skill-test.fizzBuzz');
    Route::post('/find-pair-sum', [SkillTestController::class, 'findPairSumWeb'])->name('skill-test.findPairSum');
});
