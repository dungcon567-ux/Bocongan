<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\CrimeReport;
use App\Models\Department;
use App\Models\Document;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Số đếm cho sidebar. Tách riêng khỏi dashboard để mỗi lần chuyển trang
 * trong khu quản trị không phải tải lại toàn bộ số liệu thống kê.
 */
class CountsController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => Cache::remember('sidebar_counts_v3', 60, fn () => [
                'posts'         => Post::count(),
                'categories'    => Category::count(),
                'banners'       => Banner::count(),
                'leaders'       => Leader::count(),
                'departments'   => Department::count(),
                'services'      => Service::count(),
                'hotlines'      => Hotline::count(),
                'documents'     => Document::count(),
                'crime_reports' => CrimeReport::count(),
                'crime_new'     => CrimeReport::where('status', 'moi')->count(),
                'contacts'      => ContactMessage::count(),
                'contacts_new'  => ContactMessage::where('status', 'moi')->count(),
                'subscribers'   => Subscriber::count(),
            ]),
        ]);
    }
}
