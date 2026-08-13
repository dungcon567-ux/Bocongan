<?php

use App\Http\Controllers\Api\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Api\Admin\CountsController as AdminCountsController;
use App\Http\Controllers\Api\Admin\CrimeReportController as AdminCrimeReportController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Api\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Api\Admin\HotlineController as AdminHotlineController;
use App\Http\Controllers\Api\Admin\LeaderController as AdminLeaderController;
use App\Http\Controllers\Api\Admin\PostController as AdminPostController;
use App\Http\Controllers\Api\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Api\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Api\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Api\Admin\UploadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BootstrapController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\CrimeReportController;
use App\Http\Controllers\Api\DirectoryController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SeoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API công khai — Next.js gọi các endpoint này khi render (SSR) và ở client
|--------------------------------------------------------------------------
*/

Route::get('/bootstrap', BootstrapController::class);
Route::get('/home', HomeController::class);

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);

Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{document}', [DocumentController::class, 'show']);

Route::get('/services', [DirectoryController::class, 'services']);
Route::get('/departments', [DirectoryController::class, 'departments']);
Route::get('/hotlines', [DirectoryController::class, 'hotlines']);
Route::get('/leaders', [DirectoryController::class, 'leaders']);
Route::get('/about', [DirectoryController::class, 'about']);

Route::get('/search', SearchController::class);

Route::get('/seo/sitemap', [SeoController::class, 'sitemap']);
Route::get('/seo/feed', [SeoController::class, 'feed']);

Route::get('/crime-reports/meta', [CrimeReportController::class, 'meta']);
Route::get('/crime-reports/{caseNo}', [CrimeReportController::class, 'lookup']);

// Form công khai — giữ nguyên giới hạn tần suất như bản Blade
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:3,1');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->middleware('throttle:5,1');
Route::post('/crime-reports', [CrimeReportController::class, 'store'])->middleware('throttle:5,5');

/*
|--------------------------------------------------------------------------
| Xác thực quản trị (Sanctum token)
|--------------------------------------------------------------------------
*/

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});

/*
|--------------------------------------------------------------------------
| Khu quản trị — bắt buộc token hợp lệ và tài khoản is_admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'api.admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class);
    Route::get('/counts', AdminCountsController::class);

    Route::post('/uploads', [UploadController::class, 'store']);
    Route::post('/uploads/document', [UploadController::class, 'storeDocument']);

    Route::apiResource('posts', AdminPostController::class);
    Route::apiResource('categories', AdminCategoryController::class);
    Route::apiResource('banners', AdminBannerController::class);
    Route::apiResource('leaders', AdminLeaderController::class);
    Route::apiResource('departments', AdminDepartmentController::class);
    Route::apiResource('services', AdminServiceController::class);
    Route::apiResource('hotlines', AdminHotlineController::class);
    Route::apiResource('documents', AdminDocumentController::class);

    // Đặt trước apiResource để {crime_report} không nuốt mất đoạn "attachments".
    Route::get('/crime-reports/{crimeReport}/attachments/{index}', [AdminCrimeReportController::class, 'downloadAttachment'])
        ->whereNumber('index');

    Route::apiResource('crime-reports', AdminCrimeReportController::class)
        ->only(['index', 'show', 'update', 'destroy']);

    Route::apiResource('contact-messages', AdminContactMessageController::class)
        ->only(['index', 'show', 'update', 'destroy']);

    Route::get('/subscribers/export', [AdminSubscriberController::class, 'export']);
    Route::get('/subscribers', [AdminSubscriberController::class, 'index']);
    Route::delete('/subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy']);

    Route::get('/settings', [AdminSettingController::class, 'index']);
    Route::put('/settings', [AdminSettingController::class, 'update']);
});
