<?php

namespace Database\Seeders;

use App\Models\Hotline;
use Illuminate\Database\Seeder;

class HotlineSeeder extends Seeder
{
    public function run(): void
    {
        $hotlines = [
            [
                'name' => 'Cảnh sát phản ứng nhanh',
                'phone' => '113',
                'icon' => 'shield-halved',
                'color' => '#dc2626',
                'description' => 'Tiếp nhận tin báo về tội phạm, an ninh trật tự khẩn cấp.',
            ],
            [
                'name' => 'Phòng cháy chữa cháy & Cứu nạn cứu hộ',
                'phone' => '114',
                'icon' => 'fire-extinguisher',
                'color' => '#ea580c',
                'description' => 'Tiếp nhận tin báo cháy, nổ, sự cố cần cứu nạn, cứu hộ.',
            ],
            [
                'name' => 'Cấp cứu y tế',
                'phone' => '115',
                'icon' => 'truck-medical',
                'color' => '#16a34a',
                'description' => 'Tiếp nhận yêu cầu cấp cứu y tế trên toàn quốc.',
            ],
            [
                'name' => 'Đường dây nóng Bộ Công an',
                'phone' => '069.2342593',
                'icon' => 'phone-volume',
                'color' => '#1d4ed8',
                'description' => 'Tiếp nhận phản ánh, kiến nghị của công dân, tổ chức.',
            ],
            [
                'name' => 'Tổng đài An ninh mạng',
                'phone' => '069.2348560',
                'icon' => 'shield-virus',
                'color' => '#7c3aed',
                'description' => 'Hỗ trợ phòng, chống tội phạm sử dụng công nghệ cao.',
            ],
        ];

        foreach ($hotlines as $i => $data) {
            Hotline::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }
    }
}
