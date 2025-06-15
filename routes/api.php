<?php

use App\Http\Controllers\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('candidate')->group(function () {
    Route::post('/progress', [Candidate::class, 'apiProgressCandidate']);
    Route::post('/reject', [Candidate::class, 'apiRejectCandidate']);
});
