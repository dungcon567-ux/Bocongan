<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Whitelist các key được phép sửa qua admin UI */
    private const ALLOWED_KEYS = [
        'site_name', 'site_short_name', 'site_slogan',
        'address', 'address_alt',
        'email', 'website_main', 'website_alt', 'website_en',
        'hotline_main', 'copyright',
    ];

    public function index(): View
    {
        $settings = SiteSetting::whereIn('key', self::ALLOWED_KEYS)
            ->orderBy('group')
            ->orderBy('key')
            ->get()
            ->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $values = $request->input('settings', []);
        if (! is_array($values)) {
            return back()->with('error', 'Dữ liệu không hợp lệ.');
        }

        $updated = 0;
        foreach ($values as $key => $value) {
            if (! in_array($key, self::ALLOWED_KEYS, true)) continue; // skip key lạ
            if (! is_string($value) && ! is_null($value)) continue;
            if (is_string($value) && mb_strlen($value) > 5000) continue;

            SiteSetting::where('key', $key)->update(['value' => $value]);
            $updated++;
        }

        Cache::forget('global_settings'); // invalidate cache

        return back()->with('success', "Đã lưu cấu hình ({$updated} mục).");
    }
}
