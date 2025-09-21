<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Http\Controllers\Api\Client;
use php\panel\app\Http\Middleware\Activity\ServerSubject;
use php\panel\app\Http\Middleware\Activity\AccountSubject;
use php\panel\app\Http\Middleware\RequireTwoFactorAuthentication;
use php\panel\app\Http\Middleware\Api\Client\Server\ResourceBelongsToServer;
use php\panel\app\Http\Middleware\Api\Client\Server\AuthenticateServerAccess;

/*
|--------------------------------------------------------------------------
| Client Control API
|--------------------------------------------------------------------------
|
| Endpoint: /api/client
|
*/
Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\ClientController::class, 'index'])->name('api:client.index');
Route::get('/permissions', [\php\panel\app\Http\Controllers\Api\Client\ClientController::class, 'permissions']);

Route::prefix('/account')->middleware(AccountSubject::class)->group(function () {
    Route::prefix('/')->withoutMiddleware(RequireTwoFactorAuthentication::class)->group(function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\AccountController::class, 'index'])->name('api:client.account');
        Route::get('/two-factor', [\php\panel\app\Http\Controllers\Api\Client\TwoFactorController::class, 'index']);
        Route::post('/two-factor', [\php\panel\app\Http\Controllers\Api\Client\TwoFactorController::class, 'store']);
        Route::post('/two-factor/disable', [\php\panel\app\Http\Controllers\Api\Client\TwoFactorController::class, 'delete']);
    });

    Route::put('/email', [\php\panel\app\Http\Controllers\Api\Client\AccountController::class, 'updateEmail'])->name('api:client.account.update-email');
    Route::put('/password', [\php\panel\app\Http\Controllers\Api\Client\AccountController::class, 'updatePassword'])->name('api:client.account.update-password');

    Route::get('/activity', \php\panel\app\Http\Controllers\Api\Client\ActivityLogController::class)->name('api:client.account.activity');

    Route::get('/api-keys', [\php\panel\app\Http\Controllers\Api\Client\ApiKeyController::class, 'index']);
    Route::post('/api-keys', [\php\panel\app\Http\Controllers\Api\Client\ApiKeyController::class, 'store']);
    Route::delete('/api-keys/{identifier}', [\php\panel\app\Http\Controllers\Api\Client\ApiKeyController::class, 'delete']);

    Route::prefix('/ssh-keys')->group(function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\SSHKeyController::class, 'index']);
        Route::post('/', [\php\panel\app\Http\Controllers\Api\Client\SSHKeyController::class, 'store']);
        Route::post('/remove', [\php\panel\app\Http\Controllers\Api\Client\SSHKeyController::class, 'delete']);
    });
});

/*
|--------------------------------------------------------------------------
| Client Control API
|--------------------------------------------------------------------------
|
| Endpoint: /api/client/servers/{server}
|
*/
Route::group([
    'prefix' => '/servers/{server}',
    'middleware' => [
        ServerSubject::class,
        AuthenticateServerAccess::class,
        ResourceBelongsToServer::class,
    ],
], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\ServerController::class, 'index'])->name('api:client:server.view');
    Route::get('/websocket', \php\panel\app\Http\Controllers\Api\Client\Servers\WebsocketController::class)->name('api:client:server.ws');
    Route::get('/resources', \php\panel\app\Http\Controllers\Api\Client\Servers\ResourceUtilizationController::class)->name('api:client:server.resources');
    Route::get('/activity', \php\panel\app\Http\Controllers\Api\Client\Servers\ActivityLogController::class)->name('api:client:server.activity');

    Route::post('/command', [\php\panel\app\Http\Controllers\Api\Client\Servers\CommandController::class, 'index']);
    Route::post('/power', [\php\panel\app\Http\Controllers\Api\Client\Servers\PowerController::class, 'index']);

    Route::group(['prefix' => '/databases'], function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\DatabaseController::class, 'index']);
        Route::post('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\DatabaseController::class, 'store']);
        Route::post('/{database}/rotate-password', [\php\panel\app\Http\Controllers\Api\Client\Servers\DatabaseController::class, 'rotatePassword']);
        Route::delete('/{database}', [\php\panel\app\Http\Controllers\Api\Client\Servers\DatabaseController::class, 'delete']);
    });

    Route::group(['prefix' => '/files'], function () {
        Route::get('/list', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'directory']);
        Route::get('/contents', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'contents']);
        Route::get('/download', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'download']);
        Route::put('/rename', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'rename']);
        Route::post('/copy', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'copy']);
        Route::post('/write', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'write']);
        Route::post('/compress', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'compress']);
        Route::post('/decompress', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'decompress']);
        Route::post('/delete', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'delete']);
        Route::post('/create-folder', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'create']);
        Route::post('/chmod', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'chmod']);
        Route::post('/pull', [\php\panel\app\Http\Controllers\Api\Client\Servers\FileController::class, 'pull'])->middleware(['throttle:10,5']);
        Route::get('/upload', \php\panel\app\Http\Controllers\Api\Client\Servers\FileUploadController::class);
    });

    Route::group(['prefix' => '/schedules'], function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'index']);
        Route::post('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'store']);
        Route::get('/{schedule}', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'view']);
        Route::post('/{schedule}', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'update']);
        Route::post('/{schedule}/execute', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'execute']);
        Route::delete('/{schedule}', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleController::class, 'delete']);

        Route::post('/{schedule}/tasks', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleTaskController::class, 'store']);
        Route::post('/{schedule}/tasks/{task}', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleTaskController::class, 'update']);
        Route::delete('/{schedule}/tasks/{task}', [\php\panel\app\Http\Controllers\Api\Client\Servers\ScheduleTaskController::class, 'delete']);
    });

    Route::group(['prefix' => '/network'], function () {
        Route::get('/allocations', [\php\panel\app\Http\Controllers\Api\Client\Servers\NetworkAllocationController::class, 'index']);
        Route::post('/allocations', [\php\panel\app\Http\Controllers\Api\Client\Servers\NetworkAllocationController::class, 'store']);
        Route::post('/allocations/{allocation}', [\php\panel\app\Http\Controllers\Api\Client\Servers\NetworkAllocationController::class, 'update']);
        Route::post('/allocations/{allocation}/primary', [\php\panel\app\Http\Controllers\Api\Client\Servers\NetworkAllocationController::class, 'setPrimary']);
        Route::delete('/allocations/{allocation}', [\php\panel\app\Http\Controllers\Api\Client\Servers\NetworkAllocationController::class, 'delete']);
    });

    Route::group(['prefix' => '/users'], function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\SubuserController::class, 'index']);
        Route::post('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\SubuserController::class, 'store']);
        Route::get('/{user}', [\php\panel\app\Http\Controllers\Api\Client\Servers\SubuserController::class, 'view']);
        Route::post('/{user}', [\php\panel\app\Http\Controllers\Api\Client\Servers\SubuserController::class, 'update']);
        Route::delete('/{user}', [\php\panel\app\Http\Controllers\Api\Client\Servers\SubuserController::class, 'delete']);
    });

    Route::group(['prefix' => '/backups'], function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'index']);
        Route::post('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'store']);
        Route::get('/{backup}', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'view']);
        Route::get('/{backup}/download', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'download']);
        Route::post('/{backup}/lock', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'toggleLock']);
        Route::post('/{backup}/restore', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'restore']);
        Route::delete('/{backup}', [\php\panel\app\Http\Controllers\Api\Client\Servers\BackupController::class, 'delete']);
    });

    Route::group(['prefix' => '/startup'], function () {
        Route::get('/', [\php\panel\app\Http\Controllers\Api\Client\Servers\StartupController::class, 'index']);
        Route::put('/variable', [\php\panel\app\Http\Controllers\Api\Client\Servers\StartupController::class, 'update']);
    });

    Route::group(['prefix' => '/settings'], function () {
        Route::post('/rename', [\php\panel\app\Http\Controllers\Api\Client\Servers\SettingsController::class, 'rename']);
        Route::post('/reinstall', [\php\panel\app\Http\Controllers\Api\Client\Servers\SettingsController::class, 'reinstall']);
        Route::put('/docker-image', [\php\panel\app\Http\Controllers\Api\Client\Servers\SettingsController::class, 'dockerImage']);
    });
});
