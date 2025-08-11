<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('transactions',  [TransactionController::class, 'index']);
Route::get('transactions/create',  [TransactionController::class, 'create']);
Route::get('transactions/edit/{id}',  [TransactionController::class, 'edit']);
Route::post('transactions/store',  [TransactionController::class, 'store']);
Route::put('transactions/update/{id}',  [TransactionController::class, 'update']);
Route::delete('transactions/delete/{id}',  [TransactionController::class, 'destroy']);