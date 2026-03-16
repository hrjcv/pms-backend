<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controller\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/api/employee', [EmployeeController::class, 'index']);
Route::post('/api/employee', [EmployeeController::class, 'store']);
Route::get('/api/payroll{id}', [EmployeeController::class, 'payroll']);