<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProposalController;

Route::get('/', fn() => redirect()->route('projects.create'));
Route::get('/projects/create',[ProjectController::class,'create'])->name('projects.create');
Route::post('/projects',[ProjectController::class,'store'])->name('projects.store');
Route::get('/projects/{project}/matches',[ProjectController::class,'matches'])->name('projects.matches');
Route::post('/projects/{project}/opportunities/{opportunity}/generate-proposal',[ProposalController::class,'generate'])->name('proposals.generate');
Route::get('/projects/{project}/proposals/{proposal}',[ProposalController::class,'show'])->name('proposals.show');
