<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/', [WatchlistController::class, 'catalog'])->middleware('auth')->name('dashboard');
Route::get('/catalog', [WatchlistController::class, 'catalog'])->middleware('auth')->name('catalog');
Route::get('/my-watchlist', [WatchlistController::class, 'myWatchlist'])->middleware('auth')->name('watchlist');

Route::post('/watchlist/add', [WatchlistController::class, 'addWithDetails'])->middleware('auth')->name('watchlist.add');
Route::put('/watchlist/{movieId}/status', [WatchlistController::class, 'updateStatus'])->middleware('auth')->name('watchlist.update');
Route::delete('/watchlist/{movieId}', [WatchlistController::class, 'removeFromWatchlist'])->middleware('auth')->name('watchlist.remove');
