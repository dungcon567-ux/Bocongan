<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Hoạt động của Bộ Công an', 'slug' => 'hoat-dong-bo-cong-an', 'icon' => 'building-shield', 'color' => '#dc2626', 'description' => 'Tin tức về các hoạt động chỉ đạo, điều hành và sự kiện của Bộ Công an.'],
            ['name' => 'Chỉ đạo điều hành', 'slug' => 'chi-dao-dieu-hanh', 'icon' => 'gavel', 'color' => '#1d4ed8', 'description' => 'Văn bản chỉ đạo, điều hành của lãnh đạo Bộ Công an.'],
            ['name' => 'An ninh trật tự', 'slug' => 'an-ninh-trat-tu', 'icon' => 'shield-halved', 'color' => '#059669', 'description' => 'Tình hình an ninh, trật tự an toàn xã hội trên cả nước.'],
            ['name' => 'Phòng chống tội phạm', 'slug' => 'phong-chong-toi-pham', 'icon' => 'handcuffs', 'color' => '#b91c1c', 'description' => 'Công tác phòng ngừa, đấu tranh, trấn áp các loại tội phạm.'],
            ['name' => 'Cải cách hành chính', 'slug' => 'cai-cach-hanh-chinh', 'icon' => 'clipboard-list', 'color' => '#7c3aed', 'description' => 'Thông tin về cải cách thủ tục hành chính, dịch vụ công.'],
            ['name' => 'Thông tin đối ngoại', 'slug' => 'thong-tin-doi-ngoai', 'icon' => 'globe', 'color' => '#0891b2', 'description' => 'Hợp tác quốc tế, đối ngoại trong lĩnh vực an ninh.'],
            ['name' => 'Người tốt việc tốt', 'slug' => 'nguoi-tot-viec-tot', 'icon' => 'medal', 'color' => '#ca8a04', 'description' => 'Gương điển hình tiên tiến, người tốt việc tốt trong lực lượng Công an nhân dân.'],
            ['name' => 'Văn bản pháp luật', 'slug' => 'van-ban-phap-luat', 'icon' => 'scroll', 'color' => '#475569', 'description' => 'Cập nhật văn bản pháp luật mới có liên quan.'],
            ['name' => 'Cảnh báo lừa đảo', 'slug' => 'canh-bao-lua-dao', 'icon' => 'triangle-exclamation', 'color' => '#dc2626', 'description' => 'Cảnh báo các thủ đoạn lừa đảo phổ biến và hướng dẫn cách phòng tránh.'],
            ['name' => 'Hướng dẫn phòng chống tội phạm', 'slug' => 'huong-dan-phong-chong', 'icon' => 'shield-virus', 'color' => '#0891b2', 'description' => 'Cẩm nang phòng chống các loại tội phạm cho người dân.'],
        ];

        foreach ($categories as $i => $data) {
            Category::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }
    }
}
