<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\SiteDataController;
use Illuminate\Support\Facades\Route;

Route::get('/site-data', [SiteDataController::class, 'index']);
Route::get('/tours/{slug}', [SiteDataController::class, 'showTour']);
Route::get('/destinations/{slug}', [SiteDataController::class, 'showDestination']);
Route::post('/inquiries', [InquiryController::class, 'store']);
