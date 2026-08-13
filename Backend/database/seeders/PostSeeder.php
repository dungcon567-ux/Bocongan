<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => Category::where('slug', $slug)->value('id');

        $posts = [
            [
                'category' => 'hoat-dong-bo-cong-an',
                'title' => 'Bộ trưởng Lương Tam Quang tiếp Bộ trưởng Bộ Công an Sri Lanka thăm chính thức Việt Nam',
                'excerpt' => 'Đại tướng Lương Tam Quang khẳng định Việt Nam coi trọng và mong muốn thúc đẩy quan hệ hợp tác toàn diện với Sri Lanka, trong đó có hợp tác giữa Bộ Công an hai nước trên lĩnh vực thực thi pháp luật.',
                'thumbnail' => '/images/posts/news-01.jpg',
                'is_featured' => true, 'is_hot' => true,
                'published_at' => '2026-05-08 09:00:00',
                'author' => 'Cổng TTĐT Bộ Công an',
            ],
            [
                'category' => 'hoat-dong-bo-cong-an',
                'title' => 'Thứ trưởng Lê Quốc Hùng tiếp xúc cử tri tại phường Bình Thạnh, Thành phố Hồ Chí Minh',
                'excerpt' => 'Thứ trưởng Lê Quốc Hùng cùng Đoàn đại biểu Quốc hội đã lắng nghe các ý kiến, kiến nghị của cử tri liên quan đến công tác bảo đảm an ninh trật tự trên địa bàn.',
                'thumbnail' => '/images/posts/news-02.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-08 14:00:00',
                'author' => 'PV',
            ],
            [
                'category' => 'hoat-dong-bo-cong-an',
                'title' => 'Thứ trưởng Nguyễn Văn Long dự lễ khánh thành trường mầm non tại Lai Châu',
                'excerpt' => 'Công trình do Bộ Công an phối hợp với địa phương xây dựng nhằm hỗ trợ các xã biên giới, đặc biệt khó khăn, góp phần nâng cao đời sống đồng bào dân tộc thiểu số.',
                'thumbnail' => '/images/posts/news-03.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-08 10:30:00',
                'author' => 'Cổng TTĐT Bộ Công an',
            ],
            [
                'category' => 'thong-tin-doi-ngoai',
                'title' => 'Hợp tác an ninh Việt Nam - Ấn Độ: Trụ cột quan trọng trong quan hệ Đối tác Chiến lược Toàn diện',
                'excerpt' => 'Bộ Công an Việt Nam và các cơ quan thực thi pháp luật Ấn Độ tiếp tục tăng cường trao đổi thông tin, phối hợp đấu tranh phòng chống tội phạm xuyên quốc gia.',
                'thumbnail' => '/images/posts/news-04.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-06 15:20:00',
                'author' => 'Cục Đối ngoại',
            ],
            [
                'category' => 'chi-dao-dieu-hanh',
                'title' => 'Tăng cường sự lãnh đạo của Đảng đối với công tác phòng cháy, chữa cháy và cứu nạn, cứu hộ',
                'excerpt' => 'Bộ Chính trị tiếp tục chỉ đạo triển khai đồng bộ các giải pháp nâng cao hiệu quả công tác PCCC&CNCH, bảo đảm an toàn tính mạng, tài sản của Nhân dân.',
                'thumbnail' => '/images/posts/news-05.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-07 08:00:00',
                'author' => 'Ban Biên tập',
            ],
            [
                'category' => 'an-ninh-trat-tu',
                'title' => 'Đánh giá tiến độ Đề án bảo đảm an ninh, văn minh đô thị tại đặc khu Phú Quốc',
                'excerpt' => 'Đoàn công tác Bộ Công an làm việc với UBND tỉnh Kiên Giang về tiến độ triển khai Đề án bảo đảm an ninh trật tự, văn minh đô thị tại đặc khu Phú Quốc.',
                'thumbnail' => '/images/posts/news-06.jpg',
                'is_featured' => false,
                'published_at' => '2026-05-08 16:00:00',
                'author' => 'PV',
            ],
            [
                'category' => 'chi-dao-dieu-hanh',
                'title' => 'Triển khai công tác đặc xá năm 2026 bảo đảm chặt chẽ, công khai, minh bạch',
                'excerpt' => 'Thứ trưởng Lê Văn Tuyến kiểm tra công tác chuẩn bị xét đặc xá tại các cơ sở giam giữ, yêu cầu thực hiện đúng quy định, đúng đối tượng, không để xảy ra tiêu cực.',
                'thumbnail' => '/images/posts/news-07.jpg',
                'is_featured' => false,
                'published_at' => '2026-05-06 11:00:00',
                'author' => 'Ban Biên tập',
            ],
            [
                'category' => 'cai-cach-hanh-chinh',
                'title' => 'VNeID cán mốc hơn 50 triệu tài khoản định danh điện tử kích hoạt',
                'excerpt' => 'Ứng dụng VNeID tiếp tục được mở rộng tích hợp với nhiều tiện ích, dịch vụ thiết yếu, từng bước thay thế giấy tờ vật lý trong giao dịch hành chính.',
                'thumbnail' => '/images/posts/news-08.jpg',
                'is_featured' => false, 'is_hot' => true,
                'published_at' => '2026-05-05 09:00:00',
                'author' => 'Cục Cảnh sát QLHC về TTXH',
            ],
            [
                'category' => 'phong-chong-toi-pham',
                'title' => 'Triệt phá đường dây lừa đảo chiếm đoạt tài sản trên không gian mạng quy mô lớn',
                'excerpt' => 'Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao phối hợp Công an các địa phương đấu tranh, triệt phá đường dây lừa đảo xuyên biên giới.',
                'thumbnail' => '/images/posts/news-09.jpg',
                'is_featured' => false, 'is_hot' => true,
                'published_at' => '2026-05-04 18:30:00',
                'author' => 'Cục A05',
            ],
            [
                'category' => 'nguoi-tot-viec-tot',
                'title' => 'Cảm phục chiến sĩ Công an dũng cảm cứu người trong đám cháy lúc rạng sáng',
                'excerpt' => 'Tinh thần dũng cảm, sẵn sàng hy sinh vì Nhân dân của cán bộ, chiến sĩ Công an nhân dân tiếp tục được lan toả, tô thắm hình ảnh người chiến sĩ CAND vì Nhân dân phục vụ.',
                'thumbnail' => '/images/posts/news-10.png',
                'is_featured' => false,
                'published_at' => '2026-05-03 07:30:00',
                'author' => 'Báo CAND',
            ],
            [
                'category' => 'an-ninh-trat-tu',
                'title' => 'Bảo đảm tuyệt đối an toàn các hoạt động kỷ niệm Ngày Giải phóng miền Nam 30/4',
                'excerpt' => 'Lực lượng Công an triển khai đồng bộ các phương án, bố trí lực lượng, phương tiện bảo vệ tuyệt đối an toàn các hoạt động kỷ niệm.',
                'thumbnail' => '/images/posts/news-11.jpg',
                'is_featured' => false,
                'published_at' => '2026-05-01 20:00:00',
                'author' => 'Cổng TTĐT Bộ Công an',
            ],
            [
                'category' => 'van-ban-phap-luat',
                'title' => 'Lấy ý kiến Dự thảo Thông tư quy định về tuần tra, kiểm soát giao thông đường bộ',
                'excerpt' => 'Bộ Công an công khai dự thảo Thông tư mới để các cơ quan, tổ chức, cá nhân tham gia ý kiến, hoàn thiện trước khi ban hành.',
                'thumbnail' => '/images/posts/news-12.jpg',
                'is_featured' => false,
                'published_at' => '2026-04-28 09:00:00',
                'author' => 'Cục Pháp chế và CCHC, TP',
            ],
        ];

        foreach ($posts as $i => $data) {
            $catId = $cat($data['category']);
            if (! $catId) {
                continue;
            }
            $slug = Str::slug($data['title']) . '-' . ($i + 1);

            Post::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $catId,
                    'title' => $data['title'],
                    'slug' => $slug,
                    'thumbnail' => $data['thumbnail'] ?? null,
                    'excerpt' => $data['excerpt'],
                    'content' => '<p>' . $data['excerpt'] . '</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>',
                    'author' => $data['author'] ?? 'Ban Biên tập',
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_hot' => $data['is_hot'] ?? false,
                    'views' => random_int(150, 12000),
                    'published_at' => Carbon::parse($data['published_at']),
                ]
            );
        }
    }
}
