<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LudoAdminController;
use App\Http\Controllers\LudoController;
use App\Http\Controllers\MatkaAdminController;
use App\Http\Controllers\MatkaController;
use App\Http\Controllers\MatkaForumController;
use App\Http\Controllers\MatkaPlayController;
use Illuminate\Support\Facades\Route;

// ==========================================
// GOLDEN MORNING MATKA — PUBLIC ROUTES
// ==========================================
Route::get('/', [MatkaController::class, 'home'])->name('matka.home');
Route::get('/sitemap.xml', [MatkaController::class, 'sitemap'])->name('matka.sitemap');
Route::get('/api/matka/live', [MatkaController::class, 'liveResults'])->name('matka.live');
Route::get('/api/matka/satta-api-cron', [MatkaController::class, 'sattaApiCron'])->name('matka.sattaApiCron');
Route::get('/api/matka/number-load', [MatkaController::class, 'numberLoad'])->name('matka.load');
Route::get('/api/matka/market-stats', [MatkaController::class, 'marketStats'])->name('matka.stats');

// Play Online Matka
Route::get('/play', [MatkaPlayController::class, 'index'])->name('matka.play');
Route::post('/play/bet', [MatkaPlayController::class, 'placeBet'])->middleware('auth')->name('matka.bet');
Route::post('/play/bet-batch', [MatkaPlayController::class, 'placeBatchBets'])->middleware('auth')->name('matka.bet.batch');
Route::post('/play/bet/{id}/cancel', [MatkaPlayController::class, 'cancelOwnBet'])->middleware('auth')->name('matka.bet.cancel');

// Guessing Forums
Route::get('/forum/{slug}', [MatkaForumController::class, 'index'])->name('matka.forum');
Route::post('/forum/{slug}', [MatkaForumController::class, 'store'])->middleware('auth')->name('matka.forum.store');
Route::post('/forum/post/{id}/like', [MatkaForumController::class, 'like'])->name('matka.forum.like');
Route::delete('/forum/post/{id}', [MatkaForumController::class, 'destroy'])->middleware('auth')->name('matka.forum.delete');

// Info, VIP Membership & Static Pages
Route::get('/page/{slug}', [MatkaController::class, 'page'])->name('matka.page');
Route::get('/membership', fn () => app(MatkaController::class)->page('membership'))->name('matka.membership');
Route::post('/membership/subscribe', [MatkaPlayController::class, 'subscribeVip'])->middleware('auth')->name('matka.membership.subscribe');
Route::get('/advertisement', fn () => app(MatkaController::class)->page('advertisement'))->name('matka.advertisement');
Route::post('/advertisement/inquiry', [MatkaController::class, 'submitAdInquiry'])->name('matka.advertisement.inquiry');
Route::get('/contact', fn () => app(MatkaController::class)->page('contact'))->name('matka.contact');
Route::post('/contact/send', [MatkaController::class, 'submitContact'])->name('matka.contact.send');
Route::get('/about', fn () => app(MatkaController::class)->page('about'))->name('matka.about');
Route::get('/tos', fn () => app(MatkaController::class)->page('tos'))->name('matka.tos');
Route::get('/privacy', fn () => app(MatkaController::class)->page('privacy'))->name('matka.privacy');

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================
Route::get('/showregister', [AuthController::class, 'showRegister'])->name('register');
Route::get('/sign-up', [AuthController::class, 'showRegister']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/showlogin', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/auth/send-otp', [AuthController::class, 'sendOtp'])->name('auth.otp.send');
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp'])->name('auth.otp.verify');
Route::post('/auth/resend-otp', [AuthController::class, 'resendOtp'])->name('auth.otp.resend');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// ==========================================
// WALLET, PROFILE & SUPPORT (AUTH)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/wallet', [MatkaPlayController::class, 'wallet'])->name('ludo.wallet');
    Route::get('/wallet/sync-state', [LudoController::class, 'walletSyncState'])->name('ludo.wallet.syncState');
    Route::post('/wallet/deposit', [LudoController::class, 'addVirtualPoints'])->name('ludo.wallet.deposit');
    Route::post('/wallet/deposit/upi', [LudoController::class, 'submitUpiDeposit'])->name('ludo.wallet.deposit.upi');
    Route::post('/wallet/withdraw', [LudoController::class, 'requestWithdrawal'])->name('ludo.wallet.withdraw');

    Route::get('/profile', [MatkaPlayController::class, 'profile'])->name('ludo.profile');
    Route::post('/profile/update', [LudoController::class, 'updateProfile'])->name('ludo.profile.update');
    Route::post('/profile/password', [LudoController::class, 'updatePassword'])->name('ludo.profile.password');
    Route::get('/history', [MatkaPlayController::class, 'history'])->name('ludo.history');
    Route::get('/notifications', [LudoController::class, 'notifications'])->name('ludo.notifications');
});

// ==========================================
// ADMIN LOGIN & MATKA ADMIN PANEL
// ==========================================
Route::get('/admin', function () {
    if (auth()->check() && in_array(auth()->user()->role, ['admin', 'superadmin', 'support_staff', 'moderator'])) {
        return redirect()->route('admin.matka.dashboard');
    }
    return redirect()->route('admin.login');
});
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

Route::middleware(['auth', 'ludo.admin'])->prefix('admin/matka')->name('admin.matka.')->group(function () {
    Route::get('/dashboard', [MatkaAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/clear-cache', [MatkaAdminController::class, 'clearCache'])->name('clearCache');
    Route::post('/result-mode', [MatkaAdminController::class, 'setResultMode'])->name('resultMode');
    Route::post('/declare-result', [MatkaAdminController::class, 'declareResult'])->name('declareResult');
    Route::post('/auto-declare-result', [MatkaAdminController::class, 'autoDeclareResult'])->name('autoDeclareResult');

    // Markets CRUD
    Route::get('/markets', [MatkaAdminController::class, 'markets'])->name('markets');
    Route::post('/markets', [MatkaAdminController::class, 'storeMarket'])->name('markets.store');
    Route::post('/markets/{id}/update', [MatkaAdminController::class, 'updateMarket'])->name('markets.update');
    Route::post('/markets/{id}/toggle', [MatkaAdminController::class, 'toggleMarket'])->name('markets.toggle');
    Route::post('/markets/{id}/toggle-live', [MatkaAdminController::class, 'toggleLiveMarket'])->name('markets.toggleLive');
    Route::post('/markets/{id}/toggle-loading', [MatkaAdminController::class, 'toggleLoadingMarket'])->name('markets.toggleLoading');
    Route::delete('/markets/{id}', [MatkaAdminController::class, 'deleteMarket'])->name('markets.delete');

    // Chart Results History
    Route::get('/results', [MatkaAdminController::class, 'results'])->name('results');
    Route::post('/results/yearly-chart', [MatkaAdminController::class, 'generateYearlyChart'])->name('results.yearlyChart');
    Route::post('/results/{id}/update', [MatkaAdminController::class, 'updateResult'])->name('results.update');
    Route::delete('/results/{id}', [MatkaAdminController::class, 'deleteResult'])->name('results.delete');

    // Tips & Ank
    Route::get('/tips', [MatkaAdminController::class, 'tips'])->name('tips');
    Route::post('/tips/golden-ank', [MatkaAdminController::class, 'updateGoldenAnk'])->name('tips.goldenAnk');
    Route::post('/tips/week-royal', [MatkaAdminController::class, 'updateWeekRoyal'])->name('tips.weekRoyal');
    Route::post('/tips/leak', [MatkaAdminController::class, 'storeLeakTip'])->name('tips.leak');
    Route::post('/tips/daily', [MatkaAdminController::class, 'storeDailyTip'])->name('tips.daily');
    Route::post('/tips/site-settings', [MatkaAdminController::class, 'updateSiteSettings'])->name('tips.siteSettings');
    Route::post('/tips/faq', [MatkaAdminController::class, 'storeFaq'])->name('tips.faq');
    Route::post('/tips/weekly', [MatkaAdminController::class, 'updateWeeklyChart'])->name('tips.weekly');
    Route::post('/tips/vip-plans', [MatkaAdminController::class, 'updateVipPlans'])->name('tips.vipPlans');
    Route::post('/tips/monthly', [MatkaAdminController::class, 'updateMonthlyChart'])->name('tips.monthly');
    Route::delete('/tips/{id}', [MatkaAdminController::class, 'deleteTip'])->name('tips.delete');

    // Forum Moderation
    Route::get('/forum', [MatkaAdminController::class, 'forum'])->name('forum');
    Route::post('/forum/{id}/pin', [MatkaAdminController::class, 'togglePinPost'])->name('forum.pin');
    Route::post('/forum/{id}/approve', [MatkaAdminController::class, 'toggleApprovePost'])->name('forum.approve');
    Route::delete('/forum/{id}', [MatkaAdminController::class, 'deleteForumPost'])->name('forum.delete');

    // Bets & Refunds
    Route::get('/bets', [MatkaAdminController::class, 'bets'])->name('bets');
    Route::post('/bets/{id}/cancel', [MatkaAdminController::class, 'cancelBet'])->name('bets.cancel');
    Route::post('/bets/{id}/settle', [MatkaAdminController::class, 'settleSingleBet'])->name('bets.settle');

    // Users, Deposits & Withdrawals
    Route::get('/users', [MatkaAdminController::class, 'users'])->name('users');
    Route::get('/users/{id}/activity', [MatkaAdminController::class, 'userActivity'])->name('users.activity');
    Route::post('/users/{id}/toggle-status', [MatkaAdminController::class, 'toggleUserStatus'])->name('users.toggleStatus');
    Route::post('/users/{id}/coins', [MatkaAdminController::class, 'adjustUserCoins'])->name('users.coins');
    Route::post('/users/{id}/role-status', [MatkaAdminController::class, 'updateUserRoleStatus'])->name('users.roleStatus');
    Route::delete('/users/{id}', [MatkaAdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/deposits', [MatkaAdminController::class, 'deposits'])->name('deposits');
    Route::post('/payment-settings', [MatkaAdminController::class, 'updatePaymentSettings'])->name('paymentSettings');
    Route::post('/deposits/{id}/approve', [MatkaAdminController::class, 'approveDeposit'])->name('deposits.approve');
    Route::post('/deposits/{id}/reject', [MatkaAdminController::class, 'rejectDeposit'])->name('deposits.reject');
    Route::get('/withdrawals', [MatkaAdminController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/withdrawals/{id}/approve', [MatkaAdminController::class, 'approveWithdrawal'])->name('withdrawals.approve');
    Route::post('/withdrawals/{id}/reject', [MatkaAdminController::class, 'rejectWithdrawal'])->name('withdrawals.reject');

    // Admin Settings & Password Change
    Route::get('/history', [MatkaAdminController::class, 'history'])->name('history');
    Route::get('/settings', [MatkaAdminController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [MatkaAdminController::class, 'updateAdminPassword'])->name('settings.password');
    Route::post('/settings/external-api', [MatkaAdminController::class, 'updateMatkaApiSettings'])->name('settings.externalApi');
    Route::post('/settings/external-api/sync', [MatkaAdminController::class, 'syncExternalApi'])->name('settings.externalApiSync');
    Route::post('/settings/satta-api', [MatkaAdminController::class, 'updateSattaApiSettings'])->name('settings.sattaApi');
    Route::post('/settings/satta-api/sync', [MatkaAdminController::class, 'syncSattaApi'])->name('settings.sattaApiSync');
});

// Redirect legacy admin/ludo routes to Matka Admin
Route::middleware(['auth', 'ludo.admin'])->prefix('admin/ludo')->name('admin.ludo.')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('admin.matka.dashboard'))->name('dashboard');
    Route::get('/users', fn () => redirect()->route('admin.matka.users'))->name('users.index');
    Route::get('/deposits', fn () => redirect()->route('admin.matka.deposits'))->name('deposits.index');
    Route::get('/withdrawals', fn () => redirect()->route('admin.matka.withdrawals'))->name('withdrawals.index');
});

// ==========================================
// MARKET CHART ROUTES (KEEP AT BOTTOM)
// ==========================================
Route::get('/jodi-chart-record/{slug}', [MatkaController::class, 'jodiChart'])->where('slug', '[a-z0-9\-]+')->name('matka.chart.jodi');
Route::get('/panel-chart-record/{slug}', [MatkaController::class, 'panelChart'])->where('slug', '[a-z0-9\-]+')->name('matka.chart.panel');
Route::get('/{slug}-matka-chart', [MatkaController::class, 'chart'])->where('slug', '[a-z0-9\-]+')->name('matka.chart.mumbai');
Route::get('/{slug}-satta-chart', [MatkaController::class, 'chart'])->where('slug', '[a-z0-9\-]+')->name('matka.chart.delhi');
Route::get('/{slug}-chart', [MatkaController::class, 'chart'])->where('slug', '[a-z0-9\-]+')->name('matka.chart.starline');
