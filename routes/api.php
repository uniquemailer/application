<?php

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\SenderApiController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\TemplateController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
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

Route::group(['middleware' => ['api', 'auth:sanctum']], function () {
    Route::post('/services/{service}/send', [SenderApiController::class, 'send'])
        ->name('sendby.service')
        ->missing(function (Request $request) {
            abort(404);
        });


    Route::apiResource('users', UserController::class);

    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::apiResource('services', ServiceController::class)->only(['index', 'show']);
    
    Route::get('/audit/emails', [AuditLogController::class, 'emails'])->name('audit.emails');
    Route::get('/audit/api', [AuditLogController::class, 'api_log'])->name('audit.api_log');
    Route::get('/audit/{transaction_id}', [AuditLogController::class, 'transaction'])->name('audit.transaction');
});
