<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthorController, BookController, MemberController, LoanController, StatsController
};

Route::apiResource('authors', AuthorController::class);
Route::apiResource('books', BookController::class);
Route::apiResource('members', MemberController::class);

Route::get('loans', [LoanController::class,'index']);
Route::post('loans', [LoanController::class,'store']);        // crear préstamo
Route::post('loans/return', [LoanController::class,'return']); // devolver libro

// Estadísticas
Route::get('stats/overview', [StatsController::class,'overview']);
Route::get('stats/top-books', [StatsController::class,'topBooks']);
Route::get('stats/overdues', [StatsController::class,'overdues']);
