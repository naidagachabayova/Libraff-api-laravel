<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

Route::get('/getBookById', [BookController::class, 'getBookById']);
Route::get('/searchBook', [BookController::class, 'searchBook']);
Route::get('/getBooksByCategoryCode', [BookController::class, 'getBooksByCategoryCode']);
Route::get('/getAuthors', [BookController::class, 'getAuthors']);
Route::get('/getCategories', [BookController::class, 'getCategories']);
Route::get('/thisWeekMostViewedBooks', [BookController::class, 'thisWeekMostViewedBooks']);
Route::get('/mostSearchedBooks', [BookController::class, 'mostSearchedBooks']);
Route::get('/3AlmaMostRecents', [BookController::class, 'threeAlmaMostRecents']);
Route::get('/getBestsellers', [BookController::class, 'getBestsellers']);