<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;

Route::get('/postjob', [JobController::class, 'postjob'])
    ->name('create_job');


Route::post('/postjob', [JobController::class, 'store'])
    ->name('jobs.store');

Route::get('/getjobs',[JobController::class,'getjobs'])
        ->name('home');