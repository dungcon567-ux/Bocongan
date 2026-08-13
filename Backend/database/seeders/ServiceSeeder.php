<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cổng dịch vụ công Bộ Công an',
                'slug' => 'cong-dvc',
                'icon' => 'laptop',
                'color' => '#dc2626',
                'description' => 'Tra cứu, nộp hồ sơ trực tuyến các thủ tục hành chính do Bộ Công an thực hiện.',
                'url' => 'https://dichvucong.bocongan.gov.vn',
            ],
            [
                'name' => 'Đăng ký cấp Căn cước công dân',
                'slug' => 'cap-can-cuoc',
                'icon' => 'id-card',
                'color' => '#1d4ed8',
                'description' => 'Cấp, đổi, cấp lại thẻ Căn cước công dân gắn chip điện tử.',
                'url' => 'https://dichvucong.dancuquocgia.gov.vn',
            ],
            [
                'name' => 'Đăng ký cư trú trực tuyến',
                'slug' => 'dang-ky-cu-tru',
                'icon' => 'house-user',
                'color' => '#059669',
                'description' => 'Đăng ký thường trú, tạm trú, lưu trú thông qua VNeID/Cổng DVC.',
                'url' => 'https://dichvucong.dancuquocgia.gov.vn',
            ],
            [
                'name' => 'Cấp hộ chiếu phổ thông',
                'slug' => 'cap-ho-chieu',
                'icon' => 'passport',
                'color' => '#7c3aed',
                'description' => 'Đăng ký cấp hộ chiếu phổ thông gắn chip điện tử trực tuyến.',
                'url' => 'https://hochieu.xuatnhapcanh.gov.vn',
            ],
            [
                'name' => 'Đăng ký xe trực tuyến',
                'slug' => 'dang-ky-xe',
                'icon' => 'car',
                'color' => '#0891b2',
                'description' => 'Đăng ký, sang tên xe ô tô, mô tô, xe gắn máy mức độ 4.',
                'url' => 'https://dichvucong.bocongan.gov.vn',
            ],
            [
                'name' => 'Tố giác tội phạm',
                'slug' => 'to-giac-toi-pham',
                'icon' => 'bullhorn',
                'color' => '#b91c1c',
                'description' => 'Tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố trực tuyến.',
                'url' => '#',
            ],
            [
                'name' => 'Tra cứu phạt nguội',
                'slug' => 'tra-cuu-phat-nguoi',
                'icon' => 'magnifying-glass',
                'color' => '#ca8a04',
                'description' => 'Tra cứu vi phạm giao thông qua hình ảnh do hệ thống camera ghi nhận.',
                'url' => 'https://www.csgt.vn',
            ],
            [
                'name' => 'Định danh điện tử VNeID',
                'slug' => 'vneid',
                'icon' => 'mobile-screen',
                'color' => '#16a34a',
                'description' => 'Ứng dụng định danh và xác thực điện tử do Bộ Công an phát triển.',
                'url' => 'https://vneid.gov.vn',
            ],
        ];

        foreach ($services as $i => $data) {
            Service::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }
    }
}
