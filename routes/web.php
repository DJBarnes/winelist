<?php

use App\Http\Controllers\AutocompleteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ManageItemsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Main redirect: the wine list, or the login page for guests.
Route::get('/', fn () => redirect(Auth::check() ? '/items' : '/login'));

Route::middleware('auth')->group(function () {
    Route::get('/items', [ManageItemsController::class, 'getItems']);
    Route::post('/items', [ManageItemsController::class, 'postItems']);

    Route::get('/addnewitem', [ManageItemsController::class, 'getAddNewItem']);
    Route::post('/addnewitem', [ManageItemsController::class, 'postAddNewItem']);

    // API Routes for autocomplete
    Route::get('/api/allItemNumbers', [AutocompleteController::class, 'getItemNumbers']);
    Route::get('/api/allItemDesc', [AutocompleteController::class, 'getItemDesc']);
    Route::get('/api/allSlotLoc', [AutocompleteController::class, 'getSlotLoc']);
    Route::get('/api/allPackSize', [AutocompleteController::class, 'getPackSize']);

    Route::get('/edititem', [ManageItemsController::class, 'getErrorEditItem']);
    Route::post('/edititem', [ManageItemsController::class, 'postEditItem']);
    Route::post('/updateitem', [ManageItemsController::class, 'postUpdateItem']);
    Route::post('/deleteitem', [ManageItemsController::class, 'postDeleteItem']);

    Route::get('/logout', [LoginController::class, 'getLogout']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'getLogin'])->name('login');
    Route::post('/loginattempt', [LoginController::class, 'postLoginAttempt'])->middleware('throttle:login');
});
