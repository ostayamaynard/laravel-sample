<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ErrorCodeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\RedmineController;
use App\Http\Controllers\IssueController;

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

Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('login-admin', [AuthController::class, 'loginAdmin'])->name('login_admin');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:sanctum')->get('auth', [AuthController::class, 'index'])->name('auth.me');
Route::middleware('auth:sanctum')->get('self', [AuthController::class, 'user'])->name('auth.self');

Route::middleware('auth:sanctum')->apiResource('/users', UserController::class);
Route::middleware('auth:sanctum')->apiResource('/logs', LogController::class);
Route::middleware('auth:sanctum')->apiResource('/category', CategoryController::class);
Route::middleware('auth:sanctum')->apiResource('/clients', ClientController::class)->except('update');
Route::middleware('auth:sanctum')->post('/clients/{id}', [ClientController::class, 'update']);
Route::middleware('auth:sanctum')->apiResource('/error-codes', ErrorCodeController::class);
Route::middleware('auth:sanctum')->get('/log-trend-per-category/{category}', [LogController::class, 'getLogsPerCategoryTrendValues']);
Route::middleware('auth:sanctum')->get('/log-trend-per-alike/{id}', [LogController::class, 'getLogsPerAlikeTrendValues']);
Route::middleware('auth:sanctum')->get('/log-client/{client}', [LogController::class, 'getLogsPerClientTrendValues']);

Route::middleware('auth:sanctum')->post('get-client-key/{client}', [ClientController::class, 'showApi']);

Route::middleware('auth:sanctum')->put('/update-password', [AccountController::class, 'update_password']);
Route::middleware('auth:sanctum')->put('/update-profile', [AccountController::class, 'update_profile']);
Route::middleware('auth:sanctum')->put('/update-redmine-key', [AccountController::class, 'update_redmine_key']);
Route::middleware('auth:sanctum')->get('/redmine-projects', [RedmineController::class, 'projects']);
Route::middleware('auth:sanctum')->get('/redmine-assignee/{client_id}', [RedmineController::class, 'assignee']);

Route::middleware('auth:sanctum')->get('/log-chart', [DashboardController::class, 'getLogsChartData']);

Route::get('/setting/get-settings', [SettingsController::class, 'getSettings']);
Route::middleware('auth:sanctum')->apiResource('/settings', SettingsController::class);
Route::middleware('auth:sanctum')->post('/settings/update-severity', [SettingsController::class, 'updateSeverityAlerts']);
Route::middleware('auth:sanctum')->post('/settings/update-redmine', [SettingsController::class, 'updateRedmineIntegration']);

Route::middleware('auth:sanctum')->apiResource('/issues', IssueController::class);
Route::middleware('auth:sanctum')->post('/create-log-issue', [RedmineController::class, 'createRedmineIssue']);
Route::middleware('auth:sanctum')->get('/redmine-Issue/{issueId}', [RedmineController::class, 'redmineIssue']);
Route::middleware('auth:sanctum')->put('/redmine-reOpenIssue/{issueId}', [IssueController::class, 'reOpenIssue']);