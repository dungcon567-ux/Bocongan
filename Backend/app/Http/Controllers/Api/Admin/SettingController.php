<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /** Whitelist các key được phép sửa qua khu quản trị. */
    private const ALLOWED_KEYS = [
        'site_name', 'site_short_name', 'site_slogan',
        'address', 'address_alt',
        'email', 'website_main', 'website_alt', 'website_en',
        'hotline_main', 'copyright',
    ];

    public function index(): JsonResponse
    {
        $settings = SiteSetting::whereIn('key', self::ALLOWED_KEYS)
            ->orderBy('group')
            ->orderBy('key')
            ->get(['key', 'value', 'group']);

        return response()->json([
            'data'    => $settings->groupBy('group'),
            'allowed' => self::ALLOWED_KEYS,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $values = $request->input('settings', []);

        if (! is_array($values)) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ.'], 422);
        }

        $updated = 0;

        foreach ($values as $key => $value) {
            if (! in_array($key, self::ALLOWED_KEYS, true)) {
                continue;
            }
            if (! is_string($value) && ! is_null($value)) {
                continue;
            }
            if (is_string($value) && mb_strlen($value) > 5000) {
                continue;
            }

            SiteSetting::where('key', $key)->update(['value' => $value]);
            $updated++;
        }

        Cache::forget('global_settings_v2');

        return response()->json(['message' => "Đã lưu cấu hình ({$updated} mục)."]);
    }
}
