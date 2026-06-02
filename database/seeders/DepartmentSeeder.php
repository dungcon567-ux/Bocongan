<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Cục An ninh chính trị nội bộ', 'short_name' => 'A03', 'icon' => 'shield-halved'],
            ['name' => 'Cục An ninh đối ngoại', 'short_name' => 'A01', 'icon' => 'globe'],
            ['name' => 'Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao', 'short_name' => 'A05', 'icon' => 'network-wired'],
            ['name' => 'Cục An ninh nội địa', 'short_name' => 'A02', 'icon' => 'shield'],
            ['name' => 'Cục An ninh kinh tế', 'short_name' => 'A04', 'icon' => 'building-columns'],
            ['name' => 'Cục Cảnh sát điều tra tội phạm về trật tự xã hội', 'short_name' => 'C02', 'icon' => 'magnifying-glass'],
            ['name' => 'Cục Cảnh sát điều tra tội phạm về tham nhũng, kinh tế, buôn lậu', 'short_name' => 'C03', 'icon' => 'briefcase'],
            ['name' => 'Cục Cảnh sát điều tra tội phạm về ma túy', 'short_name' => 'C04', 'icon' => 'capsules'],
            ['name' => 'Cục Cảnh sát giao thông', 'short_name' => 'C08', 'icon' => 'traffic-light'],
            ['name' => 'Cục Cảnh sát phòng cháy, chữa cháy và cứu nạn, cứu hộ', 'short_name' => 'C07', 'icon' => 'fire-extinguisher'],
            ['name' => 'Cục Cảnh sát quản lý hành chính về trật tự xã hội', 'short_name' => 'C06', 'icon' => 'id-card'],
            ['name' => 'Cục Cảnh sát quản lý trại giam, cơ sở giáo dục bắt buộc', 'short_name' => 'C10', 'icon' => 'building-lock'],
            ['name' => 'Cục Quản lý xuất nhập cảnh', 'short_name' => 'A08', 'icon' => 'passport'],
            ['name' => 'Cục Đối ngoại', 'short_name' => 'V01', 'icon' => 'handshake'],
            ['name' => 'Cục Pháp chế và cải cách hành chính, tư pháp', 'short_name' => 'V03', 'icon' => 'gavel'],
            ['name' => 'Cục Tổ chức cán bộ', 'short_name' => 'X01', 'icon' => 'users-gear'],
        ];

        foreach ($departments as $i => $data) {
            Department::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }
    }
}
