<?php

use App\Http\Controllers\Api\DatingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Laravel automatically prefixes these routes with /api
*/

// People - Recommended List
Route::get('/people/recommended', [DatingController::class, 'getRecommendedPeople']);

// People - Liked List
Route::get('/people/liked', [DatingController::class, 'getLikedPeople']);

// Interactions - Like
Route::post('/people/{id}/like', [DatingController::class, 'likePerson']);

// Interactions - Dislike
Route::post('/people/{id}/dislike', [DatingController::class, 'dislikePerson']);
