<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CrimeReportController as AdminCrimeReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\HotlineController as AdminHotlineController;
use App\Http\Controllers\Admin\LeaderController as AdminLeaderController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CrimeReportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// ============= PUBLIC =============
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [AboutController::class, 'index'])->name('about');
Route::get('/tin-tuc', [PostController::class, 'index'])->name('posts.index');
Route::get('/tin-tuc/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/chuyen-muc/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/dich-vu-cong', [ServiceController::class, 'index'])->name('services');
Route::get('/don-vi', [DepartmentController::class, 'index'])->name('departments');
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'submit'])
    ->middleware('throttle:3,1') // 3 lần / phút
    ->name('contact.submit');
Route::get('/tim-kiem', SearchController::class)->name('search');

// ============= NEW PUBLIC FEATURES =============
Route::get('/van-ban',           [DocumentController::class, 'index'])->name('documents.index');
Route::get('/van-ban/{document}',[DocumentController::class, 'show'])->name('documents.show');

Route::get('/to-giac',  [CrimeReportController::class, 'create'])->name('crime-reports.create');
Route::post('/to-giac', [CrimeReportController::class, 'store'])
    ->middleware('throttle:5,5') // 5 lần / 5 phút
    ->name('crime-reports.store');
Route::get('/to-giac/da-tiep-nhan', [CrimeReportController::class, 'success'])->name('crime-reports.success');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:5,1') // 5 lần / phút
    ->name('newsletter.subscribe');

// SEO routes
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt',  [SitemapController::class, 'robots']);
Route::get('/feed',        [SitemapController::class, 'feed']);

// ============= AUTH =============
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ============= ADMIN =============
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('posts',         AdminPostController::class)->except('show');
    Route::resource('categories',    AdminCategoryController::class)->except('show');
    Route::resource('leaders',       AdminLeaderController::class)->except('show');
    Route::resource('departments',   AdminDepartmentController::class)->except('show');
    Route::resource('services',      AdminServiceController::class)->except('show');
    Route::resource('hotlines',      AdminHotlineController::class)->except('show');
    Route::resource('banners',       AdminBannerController::class)->except('show');
    Route::resource('documents',     AdminDocumentController::class)->except('show');
    Route::resource('crime-reports', AdminCrimeReportController::class)->only(['index', 'edit', 'update', 'destroy']);

    Route::get('/subscribers',         [AdminSubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('/subscribers/export',  [AdminSubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('/subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
