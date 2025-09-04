<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillTestController;

Route::prefix('skill-test')->group(function () {
    Route::get('slug',            [SkillTestController::class, 'slug']);
    Route::get('word-count',      [SkillTestController::class, 'wordCount']);
    Route::post('most-expensive', [SkillTestController::class, 'mostExpensive']);
    Route::get('factorial',       [SkillTestController::class, 'factorial']);
    Route::get('password-strong', [SkillTestController::class, 'passwordStrong']);
    Route::get('palindrome',      [SkillTestController::class, 'palindrome']);
    Route::get('fizz-buzz',       [SkillTestController::class, 'fizzBuzz']);
    Route::post('find-pair-sum',  [SkillTestController::class, 'findPairSum']);
});
