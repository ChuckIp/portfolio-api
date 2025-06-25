<?php

// Controllers
use App\Http\Controllers\api\v1\GlobalContentController;
use App\Http\Controllers\api\v1\PageContentController;

// Laravel
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group(['middleware' => 'apiToken', 'prefix' => 'v1', 'name' => 'api.content.'], function() {
    // Global Content
    Route::get('/global-content', [GlobalContentController::class, 'index'])
        ->name('global.all');

    // Page Content
    Route::get('/page-content{page?}', [PageContentController::class, 'index'])
        ->name('page');
});
