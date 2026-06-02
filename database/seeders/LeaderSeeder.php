<?php

namespace Database\Seeders;

use App\Models\Leader;
use Illuminate\Database\Seeder;

class LeaderSeeder extends Seeder
{
    public function run(): void
    {
        $leaders = [
            [
                'full_name' => 'Lương Tam Quang',
                'rank' => 'Đại tướng',
                'position' => 'Bộ trưởng Bộ Công an',
                'avatar' => '/images/leaders/luong-tam-quang.jpg',
                'year_of_birth' => 1965,
                'hometown' => 'Xã Hiệp Cường, tỉnh Hưng Yên',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Bộ Chính trị, Bí thư Đảng ủy Công an Trung ương',
                'biography' => 'Đại tướng Lương Tam Quang được Quốc hội phê chuẩn bổ nhiệm giữ chức Bộ trưởng Bộ Công an, phụ trách lĩnh vực bảo đảm an ninh quốc gia, trật tự an toàn xã hội. Ông là Ủy viên Bộ Chính trị nhiệm kỳ 2026-2031.',
                'sort_order' => 1,
            ],
            [
                'full_name' => 'Lê Quốc Hùng',
                'rank' => 'Thượng tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/le-quoc-hung.webp',
                'year_of_birth' => 1966,
                'hometown' => 'Phường Phong Thái, thành phố Huế',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Phó Bí thư Đảng ủy Công an Trung ương',
                'sort_order' => 2,
            ],
            [
                'full_name' => 'Lê Văn Tuyến',
                'rank' => 'Thượng tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/le-van-tuyen.webp',
                'year_of_birth' => 1973,
                'hometown' => 'Xã Ứng Hòa, Hà Nội',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương',
                'sort_order' => 3,
            ],
            [
                'full_name' => 'Nguyễn Văn Long',
                'rank' => 'Thượng tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/nguyen-van-long.webp',
                'year_of_birth' => 1974,
                'hometown' => 'Phường Đa Mai, tỉnh Bắc Ninh',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương',
                'sort_order' => 4,
            ],
            [
                'full_name' => 'Phạm Thế Tùng',
                'rank' => 'Thượng tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/pham-the-tung.webp',
                'year_of_birth' => 1972,
                'hometown' => 'Xã Tiên Lữ, tỉnh Hưng Yên',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương',
                'sort_order' => 5,
            ],
            [
                'full_name' => 'Nguyễn Ngọc Lâm',
                'rank' => 'Thượng tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/nguyen-ngoc-lam.webp',
                'year_of_birth' => 1973,
                'hometown' => 'Xã Yên Thành, tỉnh Nghệ An',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương',
                'sort_order' => 6,
            ],
            [
                'full_name' => 'Đặng Hồng Đức',
                'rank' => 'Trung tướng',
                'position' => 'Thứ trưởng Bộ Công an',
                'avatar' => '/images/leaders/dang-hong-duc.webp',
                'year_of_birth' => 1977,
                'hometown' => 'Xã Nam Ninh, tỉnh Ninh Bình',
                'ethnicity' => 'Kinh',
                'party_position' => 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương',
                'sort_order' => 7,
            ],
        ];

        foreach ($leaders as $data) {
            Leader::updateOrCreate(
                ['full_name' => $data['full_name'], 'position' => $data['position']],
                array_merge(['avatar' => null], $data, ['is_active' => true])
            );
        }
    }
}
