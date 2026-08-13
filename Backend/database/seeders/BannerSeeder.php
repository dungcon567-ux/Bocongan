<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Vì An ninh Tổ quốc · Vì cuộc sống Bình yên của Nhân dân',
                'subtitle' => 'CÔNG AN NHÂN DÂN VIỆT NAM',
                'description' => 'Lực lượng vũ trang trọng yếu của Đảng, Nhà nước và Nhân dân, kiên quyết, kiên trì bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.',
                'image' => '/images/banners/hanoi-night.jpg',
                'cta_text' => 'Tìm hiểu thêm',
                'cta_url' => '/gioi-thieu',
            ],
            [
                'title' => 'Đẩy mạnh chuyển đổi số · Phục vụ Nhân dân tốt hơn',
                'subtitle' => 'DỊCH VỤ CÔNG TRỰC TUYẾN',
                'description' => 'Triển khai Đề án 06 - Định danh điện tử VNeID, đơn giản hoá thủ tục hành chính, kiến tạo công dân số.',
                'image' => '/images/banners/saigon-sunset.jpg',
                'cta_text' => 'Cổng dịch vụ công',
                'cta_url' => 'https://dichvucong.bocongan.gov.vn',
            ],
            [
                'title' => 'Chủ động phòng ngừa · Quyết liệt đấu tranh',
                'subtitle' => 'PHÒNG, CHỐNG TỘI PHẠM',
                'description' => 'Triển khai đồng bộ các biện pháp phòng ngừa, kéo giảm các loại tội phạm, bảo đảm cuộc sống bình yên cho Nhân dân.',
                'image' => '/images/banners/halong-bay.jpg',
                'cta_text' => 'Tin an ninh trật tự',
                'cta_url' => '/tin-tuc',
            ],
        ];

        foreach ($banners as $i => $data) {
            Banner::updateOrCreate(
                ['title' => $data['title']],
                array_merge($data, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }
    }
}
