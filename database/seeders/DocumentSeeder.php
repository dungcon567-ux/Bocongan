<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            [
                'number' => '02/2025/NĐ-CP',
                'type' => 'nghi_dinh',
                'title' => 'Nghị định quy định chức năng, nhiệm vụ, quyền hạn và cơ cấu tổ chức của Bộ Công an',
                'summary' => 'Quy định chi tiết chức năng, nhiệm vụ, quyền hạn và cơ cấu tổ chức Bộ Công an. Có hiệu lực từ ngày 01/3/2025, thay thế Nghị định 01/2018/NĐ-CP.',
                'issuer' => 'Chính phủ',
                'issued_date' => '2025-02-18',
                'effective_date' => '2025-03-01',
                'status' => 'hieu_luc',
                'field' => 'Tổ chức bộ máy',
                'is_featured' => true,
            ],
            [
                'number' => '06/2024/QH15',
                'type' => 'luat',
                'title' => 'Luật Trật tự an toàn giao thông đường bộ',
                'summary' => 'Quy định về quy tắc giao thông đường bộ, người và phương tiện tham gia giao thông; chỉ huy, điều khiển, tuần tra, kiểm soát giao thông; biện pháp bảo đảm trật tự, an toàn giao thông đường bộ.',
                'issuer' => 'Quốc hội',
                'issued_date' => '2024-06-27',
                'effective_date' => '2025-01-01',
                'status' => 'hieu_luc',
                'field' => 'Giao thông',
                'is_featured' => true,
            ],
            [
                'number' => '46/2024/TT-BCA',
                'type' => 'thong_tu',
                'title' => 'Thông tư quy định về quy trình tuần tra, kiểm soát và xử lý vi phạm hành chính của Cảnh sát giao thông',
                'summary' => 'Hướng dẫn cụ thể quy trình tuần tra, kiểm soát giao thông; xử lý vi phạm hành chính trong lĩnh vực giao thông đường bộ.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2024-09-30',
                'effective_date' => '2025-01-01',
                'status' => 'hieu_luc',
                'field' => 'Giao thông',
            ],
            [
                'number' => '24/2023/QH15',
                'type' => 'luat',
                'title' => 'Luật Căn cước',
                'summary' => 'Quy định về căn cước, cơ sở dữ liệu quốc gia về dân cư, cơ sở dữ liệu căn cước; quản lý, sử dụng thẻ căn cước, căn cước điện tử; quyền và nghĩa vụ của cơ quan, tổ chức, cá nhân có liên quan.',
                'issuer' => 'Quốc hội',
                'issued_date' => '2023-11-27',
                'effective_date' => '2024-07-01',
                'status' => 'hieu_luc',
                'field' => 'Căn cước, cư trú',
                'is_featured' => true,
            ],
            [
                'number' => '69/2024/NĐ-CP',
                'type' => 'nghi_dinh',
                'title' => 'Nghị định quy định về định danh và xác thực điện tử',
                'summary' => 'Quy định nguyên tắc, đối tượng, trình tự, thủ tục đăng ký tài khoản định danh điện tử; quyền và nghĩa vụ của bên sử dụng dịch vụ định danh điện tử.',
                'issuer' => 'Chính phủ',
                'issued_date' => '2024-06-25',
                'effective_date' => '2024-07-01',
                'status' => 'hieu_luc',
                'field' => 'Định danh điện tử',
                'is_featured' => true,
            ],
            [
                'number' => '13/2023/TT-BCA',
                'type' => 'thong_tu',
                'title' => 'Thông tư quy định việc thu thập, cập nhật, điều chỉnh thông tin trong Cơ sở dữ liệu quốc gia về dân cư',
                'summary' => 'Hướng dẫn quy trình, biểu mẫu thu thập, cập nhật thông tin công dân vào Cơ sở dữ liệu quốc gia về dân cư.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2023-04-28',
                'effective_date' => '2023-06-15',
                'status' => 'hieu_luc',
                'field' => 'Dân cư',
            ],
            [
                'number' => '178/2024/NĐ-CP',
                'type' => 'nghi_dinh',
                'title' => 'Nghị định quy định xử phạt vi phạm hành chính trong lĩnh vực giao thông đường bộ',
                'summary' => 'Quy định mức xử phạt cụ thể đối với từng hành vi vi phạm hành chính trong lĩnh vực trật tự, an toàn giao thông đường bộ.',
                'issuer' => 'Chính phủ',
                'issued_date' => '2024-12-26',
                'effective_date' => '2025-01-01',
                'status' => 'hieu_luc',
                'field' => 'Xử phạt vi phạm',
                'is_featured' => true,
            ],
            [
                'number' => '46/2024/QH15',
                'type' => 'luat',
                'title' => 'Luật Phòng, chống mua bán người (sửa đổi)',
                'summary' => 'Quy định về phòng ngừa, phát hiện, xử lý hành vi mua bán người; tiếp nhận, xác minh, bảo vệ và hỗ trợ nạn nhân; hợp tác quốc tế trong phòng, chống mua bán người.',
                'issuer' => 'Quốc hội',
                'issued_date' => '2024-11-28',
                'effective_date' => '2025-07-01',
                'status' => 'hieu_luc',
                'field' => 'Phòng chống tội phạm',
            ],
            [
                'number' => 'CV-2026/01',
                'type' => 'cong_van',
                'title' => 'V/v đẩy mạnh triển khai Đề án 06 trong năm 2026',
                'summary' => 'Yêu cầu Công an các đơn vị, địa phương đẩy mạnh triển khai Đề án phát triển ứng dụng dữ liệu dân cư, định danh và xác thực điện tử (Đề án 06).',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-01-15',
                'status' => 'hieu_luc',
                'field' => 'Chỉ đạo điều hành',
            ],
            [
                'number' => 'DT-2026-XL',
                'type' => 'thong_tu',
                'title' => 'Dự thảo Thông tư quy định về tuần tra, kiểm soát giao thông đường bộ',
                'summary' => 'Đang lấy ý kiến rộng rãi của các cơ quan, tổ chức và Nhân dân. Hạn lấy ý kiến đến hết ngày 30/6/2026.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-04-15',
                'status' => 'du_thao',
                'field' => 'Giao thông',
            ],
        ];

        foreach ($docs as $i => $d) {
            Document::updateOrCreate(['number' => $d['number']], $d + ['downloads' => random_int(50, 5000)]);
        }
    }
}
