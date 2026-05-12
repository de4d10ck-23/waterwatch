<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');

Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| RESIDENT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('resident')->name('resident.')->group(function () {

    Route::get('/dashboard', function () {
        return view('resident.dashboard');
    })->name('dashboard');

    Route::get('/history', [App\Http\Controllers\Resident\HistoryController::class, 'index'])
        ->name('history');

    Route::get('/water-sources', [App\Http\Controllers\Resident\WaterSourceController::class, 'index'])
        ->name('water-sources');

    Route::get('/alerts', [App\Http\Controllers\Resident\AlertController::class, 'index'])
        ->name('alerts');

    Route::get('/account', [App\Http\Controllers\Resident\AccountController::class, 'show'])
        ->name('account');

    Route::put('/account', [App\Http\Controllers\Resident\AccountController::class, 'update'])
        ->name('account.update');

    Route::get('/report', [App\Http\Controllers\Resident\ReportController::class, 'create'])
        ->name('report.create');

    Route::post('/reports', [App\Http\Controllers\Resident\ReportController::class, 'store'])
        ->name('reports.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/map', fn() => view('admin.map'))
        ->name('map');

    Route::get('/alerts', [App\Http\Controllers\Admin\AlertController::class, 'index'])
        ->name('alerts');

    Route::get('/activity', [App\Http\Controllers\Admin\ActivityController::class, 'index'])
        ->name('activity');

    Route::get('/account', [App\Http\Controllers\Admin\DashboardController::class, 'account'])
        ->name('account');

    Route::put('/account', [App\Http\Controllers\Admin\DashboardController::class, 'updateAccount'])
        ->name('account.update');

    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])
        ->name('reports');

    /*
    |--------------------------------------------------------------------------
    | WATER SOURCES
    |--------------------------------------------------------------------------
    */
    Route::get('/water-sources', [App\Http\Controllers\Admin\WaterSourceController::class, 'index'])
        ->name('water-sources');

    Route::post('/water-sources', [App\Http\Controllers\Admin\WaterSourceController::class, 'store'])
        ->name('water-sources.store');

    Route::put('/water-sources/{waterSource}', [App\Http\Controllers\Admin\WaterSourceController::class, 'update'])
        ->name('water-sources.update');

    Route::delete('/water-sources/{waterSource}', [App\Http\Controllers\Admin\WaterSourceController::class, 'destroy'])
        ->name('water-sources.destroy');

    /*
    |--------------------------------------------------------------------------
    | REPORTS ACTIONS
    |--------------------------------------------------------------------------
    */
    Route::post('/reports/{report}/verify', [App\Http\Controllers\Admin\ReportController::class, 'verify'])
        ->name('reports.verify');

    Route::post('/reports/{report}/dismiss', [App\Http\Controllers\Admin\ReportController::class, 'dismiss'])
        ->name('reports.dismiss');

    Route::put('/reports/{report}', [App\Http\Controllers\Admin\ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/reports/{report}', [App\Http\Controllers\Admin\ReportController::class, 'destroy'])
        ->name('reports.destroy');

    /*
    |--------------------------------------------------------------------------
    | ALERTS ACTIONS
    |--------------------------------------------------------------------------
    */
    Route::post('/alerts', [App\Http\Controllers\Admin\AlertController::class, 'store'])
        ->name('alerts.store');

    Route::post('/alerts/{alert}/resolve', [App\Http\Controllers\Admin\AlertController::class, 'resolve'])
        ->name('alerts.resolve');

    Route::post('/alerts/{alert}/dismiss', [App\Http\Controllers\Admin\AlertController::class, 'dismiss'])
        ->name('alerts.dismiss');
});

/*
|--------------------------------------------------------------------------
| PUBLIC API
|--------------------------------------------------------------------------
*/
Route::get('/api/water-sources', [App\Http\Controllers\Admin\WaterSourceController::class, 'api']);
Route::get('/weather', [App\Http\Controllers\WeatherController::class, 'current'])
    ->name('weather.current');

/*
|--------------------------------------------------------------------------
| PUBLIC MAP
|--------------------------------------------------------------------------
*/
Route::get('/map', function () {
    return view('map');
})->name('map');

/*
|--------------------------------------------------------------------------
| TERMS OF SERVICE AND PRIVACY POLICY
|--------------------------------------------------------------------------
*/
Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');