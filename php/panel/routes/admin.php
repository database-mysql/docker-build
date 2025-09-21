<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Http\Controllers\Admin;
use php\panel\app\Http\Middleware\Admin\Servers\ServerInstalled;

Route::get('/', [\php\panel\app\Http\Controllers\Admin\BaseController::class, 'index'])->name('admin.index');

/*
|--------------------------------------------------------------------------
| Location Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/api
|
*/
Route::group(['prefix' => 'api'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\ApiController::class, 'index'])->name('admin.api.index');
    Route::get('/new', [\php\panel\app\Http\Controllers\Admin\ApiController::class, 'create'])->name('admin.api.new');

    Route::post('/new', [\php\panel\app\Http\Controllers\Admin\ApiController::class, 'store']);

    Route::delete('/revoke/{identifier}', [\php\panel\app\Http\Controllers\Admin\ApiController::class, 'delete'])->name('admin.api.delete');
});

/*
|--------------------------------------------------------------------------
| Location Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/locations
|
*/
Route::group(['prefix' => 'locations'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\LocationController::class, 'index'])->name('admin.locations');
    Route::get('/view/{location:id}', [\php\panel\app\Http\Controllers\Admin\LocationController::class, 'view'])->name('admin.locations.view');

    Route::post('/', [\php\panel\app\Http\Controllers\Admin\LocationController::class, 'create']);
    Route::patch('/view/{location:id}', [\php\panel\app\Http\Controllers\Admin\LocationController::class, 'update']);
});

/*
|--------------------------------------------------------------------------
| Database Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/databases
|
*/
Route::group(['prefix' => 'databases'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\DatabaseController::class, 'index'])->name('admin.databases');
    Route::get('/view/{host:id}', [\php\panel\app\Http\Controllers\Admin\DatabaseController::class, 'view'])->name('admin.databases.view');

    Route::post('/', [\php\panel\app\Http\Controllers\Admin\DatabaseController::class, 'create']);
    Route::patch('/view/{host:id}', [\php\panel\app\Http\Controllers\Admin\DatabaseController::class, 'update']);
    Route::delete('/view/{host:id}', [\php\panel\app\Http\Controllers\Admin\DatabaseController::class, 'delete']);
});

/*
|--------------------------------------------------------------------------
| Settings Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/settings
|
*/
Route::group(['prefix' => 'settings'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\Settings\IndexController::class, 'index'])->name('admin.settings');
    Route::get('/mail', [\php\panel\app\Http\Controllers\Admin\Settings\MailController::class, 'index'])->name('admin.settings.mail');
    Route::get('/advanced', [\php\panel\app\Http\Controllers\Admin\Settings\AdvancedController::class, 'index'])->name('admin.settings.advanced');

    Route::post('/mail/test', [\php\panel\app\Http\Controllers\Admin\Settings\MailController::class, 'test'])->name('admin.settings.mail.test');

    Route::patch('/', [\php\panel\app\Http\Controllers\Admin\Settings\IndexController::class, 'update']);
    Route::patch('/mail', [\php\panel\app\Http\Controllers\Admin\Settings\MailController::class, 'update']);
    Route::patch('/advanced', [\php\panel\app\Http\Controllers\Admin\Settings\AdvancedController::class, 'update']);
});

/*
|--------------------------------------------------------------------------
| User Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/users
|
*/
Route::group(['prefix' => 'users'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');
    Route::get('/accounts.json', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'json'])->name('admin.users.json');
    Route::get('/new', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.new');
    Route::get('/view/{user:id}', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'view'])->name('admin.users.view');

    Route::post('/new', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'store']);

    Route::patch('/view/{user:id}', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'update']);
    Route::delete('/view/{user:id}', [\php\panel\app\Http\Controllers\Admin\UserController::class, 'delete']);
});

/*
|--------------------------------------------------------------------------
| Server Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/servers
|
*/
Route::group(['prefix' => 'servers'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\Servers\ServerController::class, 'index'])->name('admin.servers');
    Route::get('/new', [\php\panel\app\Http\Controllers\Admin\Servers\CreateServerController::class, 'index'])->name('admin.servers.new');
    Route::get('/view/{server:id}', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'index'])->name('admin.servers.view');

    Route::group(['middleware' => [ServerInstalled::class]], function () {
        Route::get('/view/{server:id}/details', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'details'])->name('admin.servers.view.details');
        Route::get('/view/{server:id}/build', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'build'])->name('admin.servers.view.build');
        Route::get('/view/{server:id}/startup', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'startup'])->name('admin.servers.view.startup');
        Route::get('/view/{server:id}/database', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'database'])->name('admin.servers.view.database');
        Route::get('/view/{server:id}/mounts', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'mounts'])->name('admin.servers.view.mounts');
    });

    Route::get('/view/{server:id}/manage', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'manage'])->name('admin.servers.view.manage');
    Route::get('/view/{server:id}/delete', [\php\panel\app\Http\Controllers\Admin\Servers\ServerViewController::class, 'delete'])->name('admin.servers.view.delete');

    Route::post('/new', [\php\panel\app\Http\Controllers\Admin\Servers\CreateServerController::class, 'store']);
    Route::post('/view/{server:id}/build', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'updateBuild']);
    Route::post('/view/{server:id}/startup', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'saveStartup']);
    Route::post('/view/{server:id}/database', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'newDatabase']);
    Route::post('/view/{server:id}/mounts', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'addMount'])->name('admin.servers.view.mounts.store');
    Route::post('/view/{server:id}/manage/toggle', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'toggleInstall'])->name('admin.servers.view.manage.toggle');
    Route::post('/view/{server:id}/manage/suspension', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'manageSuspension'])->name('admin.servers.view.manage.suspension');
    Route::post('/view/{server:id}/manage/reinstall', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'reinstallServer'])->name('admin.servers.view.manage.reinstall');
    Route::post('/view/{server:id}/manage/transfer', [\php\panel\app\Http\Controllers\Admin\Servers\ServerTransferController::class, 'transfer'])->name('admin.servers.view.manage.transfer');
    Route::post('/view/{server:id}/delete', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'delete']);

    Route::patch('/view/{server:id}/details', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'setDetails']);
    Route::patch('/view/{server:id}/database', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'resetDatabasePassword']);

    Route::delete('/view/{server:id}/database/{database:id}/delete', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'deleteDatabase'])->name('admin.servers.view.database.delete');
    Route::delete('/view/{server:id}/mounts/{mount:id}', [\php\panel\app\Http\Controllers\Admin\ServersController::class, 'deleteMount'])
        ->name('admin.servers.view.mounts.delete');
});

/*
|--------------------------------------------------------------------------
| Node Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/nodes
|
*/
Route::group(['prefix' => 'nodes'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeController::class, 'index'])->name('admin.nodes');
    Route::get('/new', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'create'])->name('admin.nodes.new');
    Route::get('/view/{node:id}', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeViewController::class, 'index'])->name('admin.nodes.view');
    Route::get('/view/{node:id}/settings', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeViewController::class, 'settings'])->name('admin.nodes.view.settings');
    Route::get('/view/{node:id}/configuration', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeViewController::class, 'configuration'])->name('admin.nodes.view.configuration');
    Route::get('/view/{node:id}/allocation', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeViewController::class, 'allocations'])->name('admin.nodes.view.allocation');
    Route::get('/view/{node:id}/servers', [\php\panel\app\Http\Controllers\Admin\Nodes\NodeViewController::class, 'servers'])->name('admin.nodes.view.servers');
    Route::get('/view/{node:id}/system-information', \php\panel\app\Http\Controllers\Admin\Nodes\SystemInformationController::class);

    Route::post('/new', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'store']);
    Route::post('/view/{node:id}/allocation', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'createAllocation']);
    Route::post('/view/{node:id}/allocation/remove', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'allocationRemoveBlock'])->name('admin.nodes.view.allocation.removeBlock');
    Route::post('/view/{node:id}/allocation/alias', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'allocationSetAlias'])->name('admin.nodes.view.allocation.setAlias');
    Route::post('/view/{node:id}/settings/token', \php\panel\app\Http\Controllers\Admin\NodeAutoDeployController::class)->name('admin.nodes.view.configuration.token');

    Route::patch('/view/{node:id}/settings', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'updateSettings']);

    Route::delete('/view/{node:id}/delete', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'delete'])->name('admin.nodes.view.delete');
    Route::delete('/view/{node:id}/allocation/remove/{allocation:id}', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'allocationRemoveSingle'])->name('admin.nodes.view.allocation.removeSingle');
    Route::delete('/view/{node:id}/allocations', [\php\panel\app\Http\Controllers\Admin\NodesController::class, 'allocationRemoveMultiple'])->name('admin.nodes.view.allocation.removeMultiple');
});

/*
|--------------------------------------------------------------------------
| Mount Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/mounts
|
*/
Route::group(['prefix' => 'mounts'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'index'])->name('admin.mounts');
    Route::get('/view/{mount:id}', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'view'])->name('admin.mounts.view');

    Route::post('/', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'create']);
    Route::post('/{mount:id}/eggs', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'addEggs'])->name('admin.mounts.eggs');
    Route::post('/{mount:id}/nodes', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'addNodes'])->name('admin.mounts.nodes');

    Route::patch('/view/{mount:id}', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'update']);

    Route::delete('/{mount:id}/eggs/{egg_id}', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'deleteEgg']);
    Route::delete('/{mount:id}/nodes/{node_id}', [\php\panel\app\Http\Controllers\Admin\MountController::class, 'deleteNode']);
});

/*
|--------------------------------------------------------------------------
| Nest Controller Routes
|--------------------------------------------------------------------------
|
| Endpoint: /admin/nests
|
*/
Route::group(['prefix' => 'nests'], function () {
    Route::get('/', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'index'])->name('admin.nests');
    Route::get('/new', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'create'])->name('admin.nests.new');
    Route::get('/view/{nest:id}', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'view'])->name('admin.nests.view');
    Route::get('/egg/new', [\php\panel\app\Http\Controllers\Admin\Nests\EggController::class, 'create'])->name('admin.nests.egg.new');
    Route::get('/egg/{egg:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggController::class, 'view'])->name('admin.nests.egg.view');
    Route::get('/egg/{egg:id}/export', [\php\panel\app\Http\Controllers\Admin\Nests\EggShareController::class, 'export'])->name('admin.nests.egg.export');
    Route::get('/egg/{egg:id}/variables', [\php\panel\app\Http\Controllers\Admin\Nests\EggVariableController::class, 'view'])->name('admin.nests.egg.variables');
    Route::get('/egg/{egg:id}/scripts', [\php\panel\app\Http\Controllers\Admin\Nests\EggScriptController::class, 'index'])->name('admin.nests.egg.scripts');

    Route::post('/new', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'store']);
    Route::post('/import', [\php\panel\app\Http\Controllers\Admin\Nests\EggShareController::class, 'import'])->name('admin.nests.egg.import');
    Route::post('/egg/new', [\php\panel\app\Http\Controllers\Admin\Nests\EggController::class, 'store']);
    Route::post('/egg/{egg:id}/variables', [\php\panel\app\Http\Controllers\Admin\Nests\EggVariableController::class, 'store']);

    Route::put('/egg/{egg:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggShareController::class, 'update']);

    Route::patch('/view/{nest:id}', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'update']);
    Route::patch('/egg/{egg:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggController::class, 'update']);
    Route::patch('/egg/{egg:id}/scripts', [\php\panel\app\Http\Controllers\Admin\Nests\EggScriptController::class, 'update']);
    Route::patch('/egg/{egg:id}/variables/{variable:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggVariableController::class, 'update'])->name('admin.nests.egg.variables.edit');

    Route::delete('/view/{nest:id}', [\php\panel\app\Http\Controllers\Admin\Nests\NestController::class, 'destroy']);
    Route::delete('/egg/{egg:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggController::class, 'destroy']);
    Route::delete('/egg/{egg:id}/variables/{variable:id}', [\php\panel\app\Http\Controllers\Admin\Nests\EggVariableController::class, 'destroy']);
});
