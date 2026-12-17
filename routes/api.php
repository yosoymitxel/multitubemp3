<?php

use App\Http\Controllers\DownloadEngineController;
use App\Http\Controllers\YoutubeListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('download-engine')
    ->middleware('throttle:120,1')
    ->group(function () {
        Route::post('/info', [DownloadEngineController::class, 'info']);
        Route::post('/jobs', [DownloadEngineController::class, 'store']);
        Route::get('/jobs', [DownloadEngineController::class, 'jobs']);
        Route::delete('/jobs/{id}', [DownloadEngineController::class, 'cancel'])
            ->where('id', '[A-Za-z0-9_-]+');
        Route::get('/jobs/{id}/file', [DownloadEngineController::class, 'file'])
            ->where('id', '[A-Za-z0-9_-]+');
    });

Route::get('/youtube-ids', YoutubeListController::class)->middleware('throttle:30,1');
