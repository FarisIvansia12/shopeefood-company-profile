<?php

use App\Http\Controllers\MerchantController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCompanyProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMerchantController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\NewsController;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', [MerchantController::class, 'home'])->name('home');
Route::get('/tentang', function () {
    return view('about', ['companyProfile' => CompanyProfile::first()]);
})->name('about');
Route::view('/layanan', 'services')->name('services');
Route::get('/merchant', [MerchantController::class, 'index'])->name('merchants.index');
Route::get('/merchant/{slug}', [MerchantController::class, 'show'])->name('merchants.show');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
});

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('merchants', AdminMerchantController::class)->except('show');
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('company-profiles', AdminCompanyProfileController::class)
        ->except('show')
        ->parameters(['company-profiles' => 'companyProfile']);
    Route::get('/reports/merchants', [AdminReportController::class, 'merchants'])->name('reports.merchants');
});
