<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmpCompController;

Route::get('/empcomp', [EmpCompController::class, 'index']);