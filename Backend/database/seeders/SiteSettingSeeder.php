<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Bộ Công an Việt Nam', 'group' => 'general'],
            ['key' => 'site_short_name', 'value' => 'BCA', 'group' => 'general'],
            ['key' => 'site_slogan', 'value' => 'Vì An ninh Tổ quốc - Vì cuộc sống bình yên của Nhân dân', 'group' => 'general'],
            ['key' => 'address', 'value' => '44 Yết Kiêu, phường Cửa Nam, Hà Nội', 'group' => 'contact'],
            ['key' => 'address_alt', 'value' => '96 Nguyễn Du, Hà Nội', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'bandoc@mps.gov.vn', 'group' => 'contact'],
            ['key' => 'website_main', 'value' => 'https://bocongan.gov.vn', 'group' => 'contact'],
            ['key' => 'website_alt', 'value' => 'https://mps.gov.vn', 'group' => 'contact'],
            ['key' => 'website_en', 'value' => 'https://en.bocongan.gov.vn', 'group' => 'contact'],
            ['key' => 'hotline_main', 'value' => '069.2342593', 'group' => 'contact'],
            ['key' => 'copyright', 'value' => '© 2026 Bộ Công an nước Cộng hoà Xã hội Chủ nghĩa Việt Nam', 'group' => 'general'],
        ];

        foreach ($settings as $data) {
            SiteSetting::updateOrCreate(['key' => $data['key']], $data);
        }
    }
}
