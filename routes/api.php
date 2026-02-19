<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SiteContentController;

Route::get('/site-content', [SiteContentController::class, 'index']);
Route::post('/site-content', [SiteContentController::class, 'update']);
Route::post('/upload', [SiteContentController::class, 'upload']);
