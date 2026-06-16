<?php
 
use App\Http\Controllers\Admin\CampaignVerificationController;
use App\Http\Controllers\Admin\DonationVerificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\User\DonorController;
use App\Http\Controllers\Fundraiser\CampaignController as FundraiserCampaignController;
use App\Http\Controllers\Auth\AdminSessionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail; //resend
use Illuminate\Support\Facades\Http;

 
// ============================================================
// BAGIAN USER / PENGGALANG DANA (localhost:8000/)
// ============================================================
 
// Publik - bebas diakses tanpa login
Route::middleware('throttle:200,1')->group(function () {
    Route::get('/', [CampaignController::class, 'index'])->name('home');
    Route::get('/tentang-kami', function () { return view('user.about'); })->name('about');
    Route::get('/campaigns', [CampaignController::class, 'allCampaigns'])->name('campaigns.index');
    Route::get('/semua-campaign', [CampaignController::class, 'allCampaigns'])->name('campaigns.all');
    Route::get('/campaigns/{slug}', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::post('/campaigns/{campaign}/donate', [CampaignController::class, 'donate'])
        ->name('campaigns.donate')
        ->middleware('throttle:10,1');
});
 
// Terproteksi - wajib login user
Route::middleware(['auth', 'throttle:120,1'])->group(function () {
 
    // Dashboard user (donor/fundraiser)
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/deactivated', [\App\Http\Controllers\Admin\UserController::class, 'deactivatedScreen'])->name('deactivated');
    Route::post('/deactivated/appeal', [\App\Http\Controllers\Admin\UserController::class, 'submitAppeal'])->name('deactivated.appeal');
 
    // Download sertifikat donasi
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])
        ->name('certificates.download');
 
    // Rute Donor
    Route::middleware('role:user,donor')->prefix('donor')->name('donor.')->group(function () {
        Route::get('/profile', [DonorController::class, 'profile'])->name('profile');
        Route::get('/history', [DonorController::class, 'history'])->name('history');
        Route::get('/settings', [DonorController::class, 'settings'])->name('settings');
    });
 
    // Rute Fundraiser
    Route::middleware('role:fundraiser,admin')->prefix('fundraiser')->name('fundraiser.')->group(function () {
        Route::resource('campaigns', FundraiserCampaignController::class)->except(['show', 'destroy']);
    });
});
 
// Route login/register untuk USER
require __DIR__ . '/auth.php';
 
 
// ============================================================
// BAGIAN ADMIN (localhost:8000/admin)
// ============================================================
 
Route::prefix('admin')->name('admin.')->group(function () {
 
    // Halaman login admin
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
        Route::post('/login', [AdminSessionController::class, 'store'])->middleware('throttle:5,1');
    });
 
    // Logout admin
    Route::post('/logout', [AdminSessionController::class, 'destroy'])->middleware('auth')->name('logout');
 
    // Semua halaman admin - wajib login + role admin
    Route::middleware(['auth', 'role:admin', 'throttle:120,1'])->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
 
        Route::get('campaigns', [CampaignVerificationController::class, 'index'])->name('campaigns.index');
        Route::get('campaigns/create', [CampaignVerificationController::class, 'create'])->name('campaigns.create');
        Route::post('campaigns', [CampaignVerificationController::class, 'store'])->name('campaigns.store');
        Route::get('campaigns/{campaign}/edit', [CampaignVerificationController::class, 'edit'])->name('campaigns.edit');
        Route::put('campaigns/{campaign}', [CampaignVerificationController::class, 'update'])->name('campaigns.update');
        Route::delete('campaigns/{campaign}', [CampaignVerificationController::class, 'destroy'])->name('campaigns.destroy');
        Route::patch('campaigns/{campaign}/verify', [CampaignVerificationController::class, 'verify'])->name('campaigns.verify');
 
        Route::get('donations', [DonationVerificationController::class, 'index'])->name('donations.index');
        Route::patch('donations/{donation}/verify', [DonationVerificationController::class, 'verify'])->name('donations.verify');
 
        Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('reports', [\App\Http\Controllers\Admin\DonationReportController::class, 'index'])->name('reports.index');
        Route::delete('donations/{donation}', [\App\Http\Controllers\Admin\DonationReportController::class, 'destroy'])->name('donations.destroy');
        Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/activate', [\App\Http\Controllers\Admin\UserController::class, 'activate'])->name('users.activate');
        Route::patch('users/{user}/deactivate', [\App\Http\Controllers\Admin\UserController::class, 'deactivate'])->name('users.deactivate');
        Route::patch('users/{user}/appeal/approve', [\App\Http\Controllers\Admin\UserController::class, 'approveAppeal'])->name('users.appeal.approve');
        Route::patch('users/{user}/appeal/reject', [\App\Http\Controllers\Admin\UserController::class, 'rejectAppeal'])->name('users.appeal.reject');
        Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
        Route::post('certificates/donations/{donation}/generate', [CertificateController::class, 'generate'])->name('certificates.generate');
        Route::post('certificates/{certificate}/regenerate', [CertificateController::class, 'regenerate'])->name('certificates.regenerate');
        Route::post('certificates/{certificate}/email', [CertificateController::class, 'email'])
            ->name('certificates.email');
    });
});

 