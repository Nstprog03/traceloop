<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\AssociateFormsController;
use App\Http\Controllers\Api\DonorSendNotificationsController;
use App\Http\Controllers\Api\ConflictController;
use App\Http\Controllers\MockChartController;
use App\Http\Controllers\IngestSimController;
use App\Http\Controllers\IngestConfigController;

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

Route::group(['middleware' => 'whitelist'], function () {
    Route::middleware('auth:api')->get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('forms/store', [FormsController::class, 'apiStore'])->name('forms.api_store');
    Route::get('forms/{id}/edit', [FormsController::class, 'apiEdit'])->name('forms.api_edit');
    Route::put('forms/{id}/update', [FormsController::class, 'apiUpdate'])->name('forms.api_update');

    Route::post('forms/submit/{slug}', [\App\Http\Controllers\Front\FormsFrontController::class, 'submit'])->name('front.forms.submit');
    Route::get('forms/get/{slug}', [\App\Http\Controllers\Front\FormsFrontController::class, 'get'])->name('front.forms.get');

    // for approved by QA and CMO after submission of associate forms
    Route::post('/approve', [AssociateFormsController::class, 'approve'])->name('screening.approve');
	
	Route::get('/rule-decisions', [RuleDecisionController::class, 'latest']);

    Route::prefix('ingest')->group(function () {
        /* ── CONFIG CRUD ─────────────────────────────────────────── */
        Route::get ('config',        [IngestConfigController::class, 'show']);
        Route::put ('config',        [IngestConfigController::class, 'update']);

        /* ── MOCK-FRAME LIBRARY ──────────────────────────────────── */
        Route::get ('mock-frames',   [IngestConfigController::class, 'getMockFrames']);
        Route::put ('mock-frames',   [IngestConfigController::class, 'updateMockFrames']);

        /* ── ONE-OFF TEST FRAME PUSH ─────────────────────────────── */
        Route::post('send-test',     [IngestConfigController::class, 'sendTest']);

        /* ── LIVE / POLLED FRAME FEEDS (SIM) ─────────────────────── */
        Route::get ('frame-stream',  [IngestSimController::class,   'stream'])
            ->middleware('throttle:60,1');     // SSE, ~60msg/min per client

        Route::get ('next-frame',    [IngestSimController::class,   'next']);
    });
});

Route::middleware('auth:sanctum')->get('/conflicts/{conflict}', [ConflictController::class,'show']);

Route::get('sendnotificationtodonors', [DonorSendNotificationsController::class, 'checkDonorsQuestionaries']);