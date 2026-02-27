<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/create', [ItemController::class, 'showCreate']);
Route::post('/create',[ItemController::class, 'createItem']);

Route::get('/', [ItemController::class, 'showItem']);
