<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Http\Controllers\Api\Remote;

// Routes for the Wings daemon.
Route::post('/sftp/auth', \php\panel\app\Http\Controllers\Api\Remote\SftpAuthenticationController::class);

Route::get('/servers', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerDetailsController::class, 'list']);
Route::post('/servers/reset', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerDetailsController::class, 'resetState']);
Route::post('/activity', \php\panel\app\Http\Controllers\Api\Remote\ActivityProcessingController::class);

Route::group(['prefix' => '/servers/{uuid}'], function () {
    Route::get('/', \php\panel\app\Http\Controllers\Api\Remote\Servers\ServerDetailsController::class);
    Route::get('/install', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerInstallController::class, 'index']);
    Route::post('/install', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerInstallController::class, 'store']);

    Route::get('/transfer/failure', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerTransferController::class, 'failure']);
    Route::get('/transfer/success', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerTransferController::class, 'success']);
    Route::post('/transfer/failure', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerTransferController::class, 'failure']);
    Route::post('/transfer/success', [\php\panel\app\Http\Controllers\Api\Remote\Servers\ServerTransferController::class, 'success']);
});

Route::group(['prefix' => '/backups'], function () {
    Route::get('/{backup}', \php\panel\app\Http\Controllers\Api\Remote\Backups\BackupRemoteUploadController::class);
    Route::post('/{backup}', [\php\panel\app\Http\Controllers\Api\Remote\Backups\BackupStatusController::class, 'index']);
    Route::post('/{backup}/restore', [\php\panel\app\Http\Controllers\Api\Remote\Backups\BackupStatusController::class, 'restore']);
});
