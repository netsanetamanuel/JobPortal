<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MailControler;
use App\Http\Controllers\ApplicationController;
use App\Models\Application;

Route::get('/postjob', [JobController::class, 'postjob'])
    ->name('create_job');

Route::get('/managejobs',[JobController::class,'managejobs'])
        ->name('jobs');

Route::get('/applications',[ApplicationController::class,'show_apps'])
        ->name('applicants');


Route::post('/postjob', [JobController::class, 'store'])
    ->name('jobs.store');

Route::get('/getjobs',[JobController::class,'getjobs'])
        ->name('home');


Route::get('/applyjobs/{role_id}',[ApplicationController::class,'postapplication'])
        ->name('application');

Route::post('/applyjobs',[ApplicationController::class,'store'])
->name('application.store');



Route::patch('/applications/{id}/status/{status}',
    [MailControler::class, 'updateStatus']
)->name('application.status');

Route::get('/getjobs', [JobController::class, 'getjobs'])
    ->name('home');


// Open the edit form
Route::get('/managejobs/{id}/edit', [JobController::class, 'edit'])
    ->name('jobs.edit');

// Update job
Route::patch('/managejobs/{id}', [JobController::class, 'update'])
    ->name('jobs.update');

// Delete job
Route::delete('/managejobs/{id}', [JobController::class, 'destroy'])
    ->name('jobs.destroy');