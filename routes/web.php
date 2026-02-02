<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonthController;
use App\Http\Controllers\MonthDetailController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SpinController;

Route::get('/', [MonthController::class,'index']);
Route::post('/months', [MonthController::class,'store']);
Route::get('/months/{id}', [MonthDetailController::class,'show']);

Route::post('/participants/upload', [ParticipantController::class,'upload']);
Route::get('/spin/{month}', [SpinController::class,'spin']);

Route::get('/months/{month}/participants/export', [MonthController::class, 'exportParticipants'])->name('participants.export');
Route::get('/months/{month}/winners/export', [MonthController::class, 'exportWinners'])->name('winners.export');