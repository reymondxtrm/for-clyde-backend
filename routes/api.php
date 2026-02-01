<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::post('/add/employee', [EmployeeController::class, 'addEmployee']);
Route::get('/get/all-employee', [EmployeeController::class, 'getAllEmployee']);
Route::get('/get/single-employee', [EmployeeController::class, 'getSingleEmployee']);
Route::post('/edit/employee/{id}', [EmployeeController::class, 'editEmployee']);
Route::post('/delete/employee/{id}', [EmployeeController::class, 'deleteUser']);
