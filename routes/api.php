<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NumeroController;


Route::post('/numero', [NumeroController::class, 'store']);
