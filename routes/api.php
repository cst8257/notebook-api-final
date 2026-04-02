<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('notes', NoteController::class)->middleware('auth:sanctum');
Route::post('/login', [AuthController::class, 'login']);
