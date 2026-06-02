<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class LatestDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            [
                'number' => '05/CT-BCA',
                'type' => 'chi_thi',
                'title' => 'Chỉ thị về tăng cường công tác bảo đảm an ninh, trật tự, an toàn cho kỳ thi tốt nghiệp THPT năm 2026',
                'summary' => 'Chỉ đạo Công an các đơn vị, địa phương xây dựng phương án bảo vệ tuyệt đối an toàn cho kỳ thi tốt nghiệp THPT 2026 diễn ra từ 26-28/6/2026. Tăng cường phối hợp với ngành giáo dục về bảo mật đề thi, đấu tranh phòng chống gian lận thi cử công nghệ cao.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-05-10',
                'effective_date' => '2026-05-10',
                'status' => 'hieu_luc',
                'field' => 'Chỉ đạo điều hành',
                'is_featured' => true,
            ],
            [
                'number' => '12/2026/TT-BCA',
                'type' => 'thong_tu',
                'title' => 'Thông tư quy định việc triển khai Hệ thống thông tin trước chuyến đi (PAI) tại cửa khẩu hàng không quốc tế',
                'summary' => 'Quy định chi tiết về quy trình thu thập, xử lý thông tin hành khách trước chuyến bay (Pre-Arrival Information), trách nhiệm của các hãng hàng không, lực lượng quản lý xuất nhập cảnh. Áp dụng thí điểm tại Tân Sơn Nhất từ 15/4/2026, mở rộng toàn quốc cuối năm 2026.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-04-10',
                'effective_date' => '2026-04-15',
                'status' => 'hieu_luc',
                'field' => 'Xuất nhập cảnh',
                'is_featured' => true,
            ],
            [
                'number' => '08/2026/NĐ-CP',
                'type' => 'nghi_dinh',
                'title' => 'Nghị định sửa đổi, bổ sung một số điều của Nghị định 178/2024/NĐ-CP về xử phạt vi phạm hành chính trong lĩnh vực giao thông đường bộ',
                'summary' => 'Điều chỉnh mức xử phạt đối với một số hành vi vi phạm; bổ sung quy định về xử phạt qua hệ thống camera giám sát; quy định cụ thể trình tự tước quyền sử dụng giấy phép lái xe.',
                'issuer' => 'Chính phủ',
                'issued_date' => '2026-03-15',
                'effective_date' => '2026-05-01',
                'status' => 'hieu_luc',
                'field' => 'Giao thông',
                'is_featured' => true,
            ],
            [
                'number' => '03/CT-BCA',
                'type' => 'chi_thi',
                'title' => 'Chỉ thị về đẩy mạnh đấu tranh phòng, chống tội phạm lừa đảo trên không gian mạng năm 2026',
                'summary' => 'Yêu cầu Công an các đơn vị tăng cường nắm tình hình, phát hiện kịp thời và xử lý nghiêm các đường dây lừa đảo trực tuyến; phối hợp với các ngân hàng, nhà mạng để ngăn chặn dòng tiền bất hợp pháp; tuyên truyền nâng cao cảnh giác cho Nhân dân.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-02-20',
                'effective_date' => '2026-02-20',
                'status' => 'hieu_luc',
                'field' => 'Phòng chống tội phạm',
            ],
            [
                'number' => '15/2026/TT-BCA',
                'type' => 'thong_tu',
                'title' => 'Thông tư hướng dẫn cấp, đổi, cấp lại Thẻ căn cước cho người Việt Nam dưới 14 tuổi và người gốc Việt chưa xác định được quốc tịch',
                'summary' => 'Hướng dẫn chi tiết quy trình, hồ sơ thủ tục cấp thẻ căn cước cho trẻ em theo Luật Căn cước 2023. Áp dụng từ 01/7/2026.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-04-25',
                'effective_date' => '2026-07-01',
                'status' => 'hieu_luc',
                'field' => 'Căn cước, cư trú',
            ],
            [
                'number' => '102/2026/QĐ-BCA',
                'type' => 'quyet_dinh',
                'title' => 'Quyết định ban hành Quy chế phối hợp giữa các đơn vị thuộc Bộ Công an trong xử lý tin báo, tố giác tội phạm trên không gian mạng',
                'summary' => 'Quy định trách nhiệm phối hợp giữa Cục A05, C02, C03, C04 trong việc tiếp nhận, phân loại, xác minh và điều tra các tin báo tội phạm lừa đảo, đánh bạc, ma túy trực tuyến.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-04-08',
                'effective_date' => '2026-05-01',
                'status' => 'hieu_luc',
                'field' => 'An ninh mạng',
            ],
            [
                'number' => 'KH-04-2026',
                'type' => 'ke_hoach',
                'title' => 'Kế hoạch triển khai Tháng cao điểm tấn công, trấn áp tội phạm bảo đảm an ninh, trật tự dịp Đại hội Đảng các cấp năm 2026',
                'summary' => 'Triển khai đợt cao điểm từ 15/5 đến 15/8/2026 nhằm trấn áp tội phạm, bảo vệ tuyệt đối an toàn các sự kiện chính trị, đại hội Đảng bộ các cấp.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-05-05',
                'effective_date' => '2026-05-15',
                'status' => 'hieu_luc',
                'field' => 'Chỉ đạo điều hành',
                'is_featured' => true,
            ],
            [
                'number' => 'TB-2026/05-A08',
                'type' => 'thong_bao',
                'title' => 'Thông báo về thời gian áp dụng hộ chiếu phổ thông gắn chip điện tử mới',
                'summary' => 'Từ ngày 01/8/2026, Bộ Công an sẽ chính thức cấp hộ chiếu phổ thông gắn chip điện tử phiên bản mới với nhiều tính năng bảo mật nâng cao, tích hợp với VNeID.',
                'issuer' => 'Cục Quản lý xuất nhập cảnh',
                'issued_date' => '2026-05-08',
                'status' => 'hieu_luc',
                'field' => 'Xuất nhập cảnh',
            ],
            [
                'number' => 'DT-2026/06',
                'type' => 'thong_tu',
                'title' => 'Dự thảo Thông tư quy định về sử dụng dữ liệu sinh trắc học trong giao dịch ngân hàng và dịch vụ công',
                'summary' => 'Đang lấy ý kiến rộng rãi đến hết ngày 30/7/2026. Quy định khung pháp lý về thu thập, lưu trữ, sử dụng dữ liệu sinh trắc học (vân tay, khuôn mặt, mống mắt) trong giao dịch tài chính và dịch vụ công.',
                'issuer' => 'Bộ Công an',
                'issued_date' => '2026-05-02',
                'status' => 'du_thao',
                'field' => 'An ninh mạng, Dữ liệu',
            ],
            [
                'number' => '47/2024/QH15',
                'type' => 'luat',
                'title' => 'Luật Phòng, chống ma tuý (sửa đổi)',
                'summary' => 'Quy định về phòng, chống ma tuý; quản lý người sử dụng trái phép chất ma tuý; cai nghiện ma tuý; quản lý sau cai nghiện và trách nhiệm của cơ quan, tổ chức, cá nhân.',
                'issuer' => 'Quốc hội',
                'issued_date' => '2024-11-22',
                'effective_date' => '2025-07-01',
                'status' => 'hieu_luc',
                'field' => 'Phòng chống ma tuý',
            ],
            [
                'number' => '12/2025/QH16',
                'type' => 'luat',
                'title' => 'Luật Tổ chức Chính phủ (sửa đổi)',
                'summary' => 'Được Quốc hội khoá XVI thông qua tại kỳ họp thứ nhất, quy định về tổ chức, hoạt động của Chính phủ; nhiệm vụ, quyền hạn của Thủ tướng, các Bộ trưởng, thủ trưởng cơ quan ngang Bộ.',
                'issuer' => 'Quốc hội',
                'issued_date' => '2026-04-28',
                'effective_date' => '2026-07-01',
                'status' => 'hieu_luc',
                'field' => 'Tổ chức bộ máy',
                'is_featured' => true,
            ],
        ];

        foreach ($docs as $d) {
            Document::updateOrCreate(['number' => $d['number']],
                $d + ['downloads' => random_int(100, 8500)]);
        }
    }
}
