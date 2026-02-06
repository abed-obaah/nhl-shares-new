<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ValueTrackerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminKYCController;
use App\Http\Controllers\Admin\AdminSupportController;
use App\Http\Controllers\Admin\AdminAssetController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\BroadcastController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\SupportController;
use Illuminate\Http\Request;
// ... imports

// Public Pages
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/learn', function () {
    return view('learn');
})->name('learn');

Route::get('/authenticity', [PageController::class, 'authenticity'])->name('authenticity');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [SupportController::class, 'index'])->name('contact');

Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot Password
Route::get('/forgot-password', [App\Http\Controllers\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [App\Http\Controllers\PasswordResetController::class, 'reset'])->name('password.update');

// Email Verification
Route::get('/email/verify', [VerificationController::class, 'showNotice'])->name('verification.notice');
Route::get('/email/verify/mock', [VerificationController::class, 'verify'])->name('verification.verify.mock');
Route::post('/email/verification-notification', function (Request $request) {
    return back()->with('message', 'Verification link sent!');
})->name('verification.send');

Route::post('/contact', [SupportController::class, 'store'])->name('contact.store');

// Authenticated Routes
Route::middleware(['auth', 'onboarding', '2fa'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');

    // Support (Dashboard)
    Route::get('/dashboard/support', [SupportController::class, 'dashboard'])->name('dashboard.support');
    Route::post('/dashboard/support', [SupportController::class, 'store'])->name('dashboard.support.store');

    // Wallet
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/deposit', [WalletController::class, 'showDeposit'])->name('wallet.deposit');
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit.store');
    Route::get('/wallet/withdraw', [WalletController::class, 'showWithdraw'])->name('wallet.withdraw');
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);

    // Market / Orders
    Route::get('/buy/{asset}', [OrderController::class, 'showBuy'])->name('market.show_buy');
    Route::post('/buy/{asset}', [OrderController::class, 'buy'])->name('market.buy');
    Route::get('/sell/{position}', [OrderController::class, 'showSell'])->name('market.show_sell');
    Route::post('/sell/{position}', [OrderController::class, 'sell'])->name('market.sell');

    // Analytics
    Route::get('/tracker', [ValueTrackerController::class, 'index'])->name('tracker');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update-profile');
    Route::post('/settings/avatar', [SettingsController::class, 'updateAvatar'])->name('settings.update-avatar');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
    // Route::post('/settings/2fa', [SettingsController::class, 'toggle2FA'])->name('settings.toggle-2fa'); // Deprecated simple toggle

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{broadcast}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // 2FA Routes
    // Fallback: Handle legacy "Toggle" POST requests from stale pages
    Route::post('/settings/2fa', [App\Http\Controllers\TwoFactorController::class, 'handleOldToggle'])->name('settings.toggle-2fa-legacy');

    Route::get('/2fa/setup', [App\Http\Controllers\TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/confirm', [App\Http\Controllers\TwoFactorController::class, 'confirm'])->name('2fa.confirm');
    Route::delete('/settings/2fa', [App\Http\Controllers\TwoFactorController::class, 'destroy'])->name('2fa.destroy');

    // 2FA Challenge (Login) - protected by auth, but we need to ensure not to loop.
    // Actually, verify route should be accessible.
    Route::get('/2fa/challenge', [App\Http\Controllers\TwoFactorController::class, 'index'])->name('2fa.index');
    Route::post('/2fa/challenge', [App\Http\Controllers\TwoFactorController::class, 'store'])->name('2fa.store');

    // Verification Upload (Authenticated users)
    Route::get('/verification/upload', [VerificationController::class, 'showUpload'])->name('verification.upload');
    Route::post('/verification/upload', [VerificationController::class, 'upload'])->name('verification.submit');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Authenticated Admin Routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/email', [AdminUserController::class, 'sendEmail'])->name('users.email');
        Route::patch('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
        Route::patch('/users/{id}/status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Documents
        Route::get('/documents/{id}/download', [AdminUserController::class, 'downloadDocument'])->name('documents.download');

        // KYC
        Route::get('/kyc', [AdminKYCController::class, 'index'])->name('kyc.index');
        Route::get('/kyc/{id}', [AdminKYCController::class, 'show'])->name('kyc.show');
        Route::post('/kyc/{id}/approve', [AdminKYCController::class, 'approve'])->name('kyc.approve');
        Route::post('/kyc/{id}/reject', [AdminKYCController::class, 'reject'])->name('kyc.reject');

        // Support Tickets
        Route::get('/support', [AdminSupportController::class, 'index'])->name('support.index');
        Route::get('/support/{id}', [AdminSupportController::class, 'show'])->name('support.show');
        Route::post('/support/{id}/reply', [AdminSupportController::class, 'reply'])->name('support.reply');

        // System Reports
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/users', [AdminReportController::class, 'userReport'])->name('reports.users');
        Route::get('/reports/finance', [AdminReportController::class, 'financeReport'])->name('reports.finance');

        // Assets / Inventory
        Route::get('/assets', [AdminAssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/create', [AdminAssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AdminAssetController::class, 'store'])->name('assets.store');

        // Wallet
        Route::get('/wallet', [AdminWalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/{id}/approve', [AdminWalletController::class, 'approve'])->name('wallet.approve');
        Route::post('/wallet/{id}/reject', [AdminWalletController::class, 'reject'])->name('wallet.reject');

        // Orders (Share Sales)
        Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{id}/approve', [\App\Http\Controllers\Admin\AdminOrderController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{id}/reject', [\App\Http\Controllers\Admin\AdminOrderController::class, 'reject'])->name('orders.reject');

        // System Settings
        Route::get('/settings', [App\Http\Controllers\Admin\SystemSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [
            App\Http\Controllers\Admin\SystemSettingsController::class,
            'update'
        ])->name('settings.update');

        // Broadcasts
        Route::get("/broadcasts", [\App\Http\Controllers\Admin\BroadcastController::class, "index"])->name("broadcasts.index");
        Route::get("/broadcasts/create", [\App\Http\Controllers\Admin\BroadcastController::class, "create"])->name("broadcasts.create");
        Route::post("/broadcasts", [\App\Http\Controllers\Admin\BroadcastController::class, "store"])->name("broadcasts.store");
        Route::delete("/broadcasts/{broadcast}", [\App\Http\Controllers\Admin\BroadcastController::class, "destroy"])->name("broadcasts.destroy");
    });
});