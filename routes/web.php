<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
// --------------Masters---------------- 
use App\Http\Controllers\Masters\LabMasterController;
use App\Http\Controllers\Masters\YearMasterController;
use App\Http\Controllers\Masters\CropMasterController;
use App\Http\Controllers\Masters\CustomerMasterController;
use App\Http\Controllers\Masters\PersonnelController;
use App\Http\Controllers\Masters\RoleTitleController;
use App\Http\Controllers\Masters\ActivityMasterController;
use App\Http\Controllers\Masters\RnrMasterController;
use App\Http\Controllers\Masters\TestMasterController;
use App\Http\Controllers\Masters\TestMethodMasterController;
use App\Http\Controllers\Masters\SLOCMasterController;
use App\Http\Controllers\Masters\BoxMasterController;
use App\Http\Controllers\Masters\LocationMasterController;
use App\Http\Controllers\Masters\SectionMasterController;
use App\Http\Controllers\Masters\EquipmentMasterController;
use App\Http\Controllers\Masters\FormatNumberMasterController;
use App\Http\Controllers\Masters\SeriesSequenceMasterController;
use App\Http\Controllers\Masters\RateMasterController;
use App\Http\Controllers\Masters\DocumentRepositoryController;
// My routes 
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Route group for masters with auth middleware
Route::middleware(['auth'])->group(function () {
    // ------------- masters ---------------
    Route::resource('lab-masters', LabMasterController::class);
    Route::resource('year-masters', YearMasterController::class)->only(['index','create','store']);
    Route::resource('crop-masters', CropMasterController::class)->only(['index','create','store']);
    Route::resource('customer-masters', CustomerMasterController::class)->only(['index','create','store']);
    Route::resource('personnel', PersonnelController::class);
    Route::resource('role-titles', RoleTitleController::class)->only(['index', 'create', 'store']);
    Route::resource('activity-masters', ActivityMasterController::class);
    Route::resource('rnr-masters', RnrMasterController::class);
    Route::resource('test-masters', TestMasterController::class);
    Route::resource('test-method-masters', TestMethodMasterController::class);
    Route::resource('sloc-masters', SLOCMasterController::class);
    Route::resource('box-masters', BoxMasterController::class);
    Route::resource('location-masters', LocationMasterController::class);
    Route::resource('section-masters', SectionMasterController::class);
    Route::resource('equipment', EquipmentMasterController::class);
    Route::resource('format-number-masters', FormatNumberMasterController::class);
    Route::resource('series-sequence-masters', SeriesSequenceMasterController::class);
    Route::resource('rate-masters', RateMasterController::class);
    Route::resource('document-repository', DocumentRepositoryController::class);
    // ------------- end masters ---------------
});
