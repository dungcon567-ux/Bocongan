<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class AlertPostSeeder extends Seeder
{
    public function run(): void
    {
        $catId = Category::where('slug', 'canh-bao-lua-dao')->value('id');
        if (! $catId) return;

        $alerts = [
            [
                'title' => 'Cảnh báo: Mạo danh cán bộ Công an gọi điện đe doạ chiếm đoạt tài sản',
                'excerpt' => 'Đối tượng giả danh cán bộ Công an, Viện kiểm sát gọi điện thoại thông báo nạn nhân liên quan đến vụ án ma tuý/rửa tiền, yêu cầu chuyển tiền vào "tài khoản an toàn" để chứng minh trong sạch.',
                'content' => '<p><strong>Thủ đoạn:</strong> Đối tượng sử dụng giọng nói nghiêm túc, đầy uy lực giả danh cán bộ Công an, Viện kiểm sát hoặc Toà án, gọi đến số điện thoại nạn nhân thông báo họ liên quan đến vụ án nghiêm trọng (ma tuý, rửa tiền, mua bán người…). Để "chứng minh trong sạch", đối tượng yêu cầu nạn nhân chuyển toàn bộ tiền tiết kiệm vào "tài khoản an toàn của cơ quan điều tra".</p><h2>Cách phòng tránh</h2><ul><li>Cơ quan Công an, Viện kiểm sát, Toà án <strong>KHÔNG BAO GIỜ</strong> làm việc qua điện thoại. Mọi việc phải có giấy mời, làm việc trực tiếp tại trụ sở.</li><li>Không cung cấp thông tin cá nhân, số tài khoản, mã OTP cho người lạ.</li><li>Khi nghi ngờ, gọi ngay <strong>113</strong> hoặc đến Công an phường/xã gần nhất.</li></ul>',
                'thumbnail' => '/images/posts/cyber-6.jpg',
                'is_hot' => true,
                'days_ago' => 2,
            ],
            [
                'title' => 'Cảnh báo lừa đảo qua tin nhắn brand name giả mạo ngân hàng, viễn thông',
                'excerpt' => 'Tin nhắn SMS giả mạo brand name của ngân hàng, nhà mạng yêu cầu cập nhật thông tin, kích hoạt thẻ qua link lạ. Khi truy cập, nạn nhân bị đánh cắp tài khoản ngân hàng.',
                'content' => '<p><strong>Đặc điểm nhận biết:</strong> Tin nhắn xuất hiện trong cùng luồng SMS với ngân hàng/nhà mạng thật, nhưng nội dung yêu cầu nhấp link bên ngoài, đăng nhập internet banking để "cập nhật bảo mật".</p><h2>Cách phòng tránh</h2><ul><li>Không nhấp vào bất kỳ link nào trong SMS yêu cầu đăng nhập tài khoản ngân hàng.</li><li>Chỉ truy cập app/web ngân hàng chính thống, kiểm tra URL HTTPS.</li><li>Báo cho nhà mạng số điện thoại gửi SMS lừa đảo.</li><li>Báo cho ngân hàng nếu lỡ truy cập link và nhập thông tin.</li></ul>',
                'thumbnail' => '/images/posts/digital-12.jpg',
                'is_hot' => true,
                'days_ago' => 5,
            ],
            [
                'title' => 'Cảnh báo chiêu trò "tuyển cộng tác viên online" lừa đảo chiếm đoạt tài sản',
                'excerpt' => 'Đối tượng tuyển CTV làm nhiệm vụ "thanh toán đơn hàng online" hứa hẹn hoa hồng cao. Sau vài lần trả tiền nhỏ, dẫn dụ nạn nhân nạp số tiền lớn rồi chiếm đoạt.',
                'content' => '<p>Mô hình lừa đảo phổ biến trên Telegram, Zalo, Facebook. Đối tượng tuyển dụng CTV thực hiện "nhiệm vụ" thanh toán hộ đơn hàng trên các sàn thương mại điện tử lớn (Shopee, Lazada, Tiki) với cam kết hoàn tiền + hoa hồng 10-30%.</p><blockquote>Lần đầu nạp 200.000đ → nhận lại 240.000đ. Lần sau nạp 5 triệu → nhận lại 6 triệu. Đến lần nạp 50-100 triệu, hệ thống báo "lỗi đơn", yêu cầu nạp thêm để "giải ngân" — và biến mất.</blockquote><h2>Khuyến cáo</h2><ul><li>Không có công việc nào trả lương "nạp 1 triệu nhận về 1.2 triệu" trong vài phút.</li><li>Báo Công an địa phương ngay khi phát hiện dấu hiệu lừa đảo.</li><li>Báo qua hotline <strong>069.2348560</strong> (An ninh mạng).</li></ul>',
                'thumbnail' => '/images/posts/card-11.jpg',
                'days_ago' => 8,
            ],
            [
                'title' => 'Hướng dẫn nhận diện và phòng tránh các thủ đoạn deepfake giả mạo người thân',
                'excerpt' => 'Tội phạm sử dụng AI deepfake giả giọng nói, hình ảnh người thân để gọi video, nhắn tin yêu cầu chuyển tiền gấp. Đã có nhiều trường hợp bị mất hàng trăm triệu.',
                'content' => '<p><strong>Cách thức:</strong> Đối tượng thu thập video, ảnh, giọng nói của nạn nhân hoặc người thân từ mạng xã hội, dùng AI tạo video giả cuộc gọi, gửi tin nhắn "vay tiền gấp" qua Zalo/Messenger.</p><h2>Dấu hiệu nhận biết deepfake</h2><ul><li>Video có hiện tượng giật, không khớp khẩu hình</li><li>Cuộc gọi ngắn, đường truyền "lag" cố tình để che giấu</li><li>Yêu cầu chuyển tiền vào tài khoản lạ, không đúng tên người thân</li></ul><h2>Cách phòng tránh</h2><ul><li>Gọi lại bằng số điện thoại đã lưu để xác minh</li><li>Hỏi câu hỏi riêng tư mà chỉ người thân biết</li><li>Hạn chế chia sẻ video, ảnh cá nhân công khai trên MXH</li></ul>',
                'thumbnail' => '/images/posts/handshake-2.jpg',
                'is_featured' => true,
                'days_ago' => 12,
            ],
            [
                'title' => 'Cảnh báo lừa đảo "đầu tư tài chính" qua các sàn giao dịch ảo',
                'excerpt' => 'Các sàn forex, chứng khoán quốc tế giả mạo cam kết lãi suất khủng 20-50%/tháng. Khi nạn nhân muốn rút tiền, hệ thống báo lỗi và yêu cầu nạp thêm để "kích hoạt rút".',
                'content' => '<p>Hình thức lừa đảo có tổ chức quy mô lớn, đối tượng thường tự xưng là chuyên gia tài chính, post hình ảnh xa hoa, lái xe sang để dụ dỗ nạn nhân tham gia.</p><h2>Khuyến cáo</h2><ul><li>Bộ Công an chưa cấp phép cho bất kỳ sàn forex/binary option nào tại Việt Nam.</li><li>Mọi cam kết lãi suất trên 12%/năm cần được xem xét cẩn thận.</li><li>Không tham gia các nhóm "thầy cô" dạy đầu tư cam kết lợi nhuận.</li></ul>',
                'thumbnail' => '/images/posts/law-10.jpg',
                'days_ago' => 18,
            ],
        ];

        foreach ($alerts as $i => $a) {
            $slug = Str::slug($a['title']) . '-cb' . ($i + 1);
            Post::updateOrCreate(['slug' => $slug], [
                'category_id' => $catId,
                'title' => $a['title'],
                'slug' => $slug,
                'thumbnail' => $a['thumbnail'] ?? null,
                'excerpt' => $a['excerpt'],
                'content' => $a['content'],
                'author' => 'Cục An ninh mạng (A05)',
                'is_featured' => $a['is_featured'] ?? false,
                'is_hot' => $a['is_hot'] ?? false,
                'views' => random_int(2000, 25000),
                'published_at' => Carbon::now()->subDays($a['days_ago']),
            ]);
        }
    }
}
