<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TodayNewsSeeder extends Seeder
{
    public function run(): void
    {
        // Seed categories first
        $this->call(CategorySeeder::class);

        $today = now(); // 2026-06-02

        $posts = [

            // ─── 1. HOẠT ĐỘNG CỦA BỘ CÔNG AN ───────────────────────────────
            [
                'category_slug' => 'hoat-dong-bo-cong-an',
                'title'      => 'Bộ trưởng Lương Tam Quang chủ trì Hội nghị triển khai công tác bảo đảm ANTT dịp hè 2026',
                'slug'       => 'bo-truong-luong-tam-quang-hoi-nghi-antt-he-2026',
                'thumbnail'  => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Sáng 2/6/2026, Đại tướng Lương Tam Quang, Bộ trưởng Bộ Công an chủ trì Hội nghị trực tuyến toàn quốc triển khai các biện pháp bảo đảm an ninh, trật tự an toàn xã hội dịp hè 2026.',
                'content'    => '<p>Sáng ngày 2/6/2026, tại trụ sở Bộ Công an, số 44 Yết Kiêu, Hà Nội, Đại tướng <strong>Lương Tam Quang</strong>, Ủy viên Bộ Chính trị, Bộ trưởng Bộ Công an đã chủ trì Hội nghị giao ban trực tuyến toàn quốc về công tác bảo đảm an ninh, trật tự an toàn xã hội trong dịp hè 2026.</p>
<p>Tham dự hội nghị có các Thứ trưởng Bộ Công an, lãnh đạo các Cục, Vụ thuộc Bộ và Giám đốc Công an 63 tỉnh, thành phố trực thuộc Trung ương.</p>
<h2>Tình hình ANTT 5 tháng đầu năm 2026</h2>
<p>Báo cáo tại hội nghị cho thấy, trong 5 tháng đầu năm 2026, lực lượng Công an nhân dân đã triệt phá 4.812 vụ phạm pháp hình sự, bắt giữ 7.203 đối tượng; xử lý 1.842 vụ vi phạm ma túy, thu giữ hơn 382 kg các loại ma túy. Tai nạn giao thông giảm 7,4% số vụ, 9,2% số người chết so với cùng kỳ năm 2025.</p>
<h2>Sáu nhiệm vụ trọng tâm dịp hè 2026</h2>
<ul>
<li>Tăng cường tuần tra, kiểm soát, xử lý nghiêm vi phạm trật tự an toàn giao thông, đặc biệt là nồng độ cồn và tốc độ;</li>
<li>Đẩy mạnh phòng chống tội phạm, tệ nạn xã hội, bạo lực học đường;</li>
<li>Bảo đảm an ninh tại các điểm du lịch, khu vui chơi giải trí dịp nghỉ hè;</li>
<li>Tăng cường phòng cháy chữa cháy trong điều kiện nắng nóng gay gắt;</li>
<li>Đấu tranh, phòng ngừa tội phạm sử dụng công nghệ cao, lừa đảo qua mạng;</li>
<li>Bảo đảm an ninh thông tin, không để kẻ xấu lợi dụng không gian mạng gây mất ổn định xã hội.</li>
</ul>
<blockquote>Lực lượng Công an nhân dân phải thực sự là điểm tựa tin cậy, bảo đảm bình yên cho từng gia đình trong mùa hè 2026. Mỗi cán bộ, chiến sĩ Công an phải nêu cao tinh thần trách nhiệm, phục vụ Nhân dân tận tụy, tận tâm — Bộ trưởng Lương Tam Quang nhấn mạnh.</blockquote>',
                'author'     => 'Cục Truyền thông CAND',
                'views'      => 5280,
                'is_featured'=> true,
                'is_hot'     => true,
            ],

            // ─── 2. CHỈ ĐẠO ĐIỀU HÀNH ──────────────────────────────────────
            [
                'category_slug' => 'chi-dao-dieu-hanh',
                'title'      => 'Bộ Công an ban hành Chỉ thị số 05/CT-BCA tăng cường bảo đảm an toàn giao thông mùa hè 2026',
                'slug'       => 'chi-thi-05-bca-an-toan-giao-thong-mua-he-2026',
                'thumbnail'  => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Bộ Công an vừa ban hành Chỉ thị số 05/CT-BCA ngày 2/6/2026 về tăng cường công tác bảo đảm trật tự an toàn giao thông, phòng ngừa tai nạn giao thông nghiêm trọng trong dịp hè 2026.',
                'content'    => '<p>Thực hiện Nghị quyết số 12/2025/NQ-HĐND về giảm tai nạn giao thông và chỉ đạo của Thủ tướng Chính phủ, Bộ Công an đã ban hành <strong>Chỉ thị số 05/CT-BCA ngày 2/6/2026</strong> về tăng cường công tác bảo đảm trật tự an toàn giao thông, phòng ngừa tai nạn giao thông nghiêm trọng trong dịp hè 2026.</p>
<h2>Những điểm mới của Chỉ thị</h2>
<p>Chỉ thị yêu cầu Công an các tỉnh, thành phố phải thực hiện đồng bộ các biện pháp:</p>
<ul>
<li><strong>Tăng tần suất kiểm tra nồng độ cồn</strong>: Lập chốt kiểm tra tại tất cả các tuyến đường liên tỉnh, quốc lộ vào các giờ cao điểm và cuối tuần;</li>
<li><strong>Giám sát camera AI</strong>: Triển khai hệ thống phân tích hành vi lái xe bằng trí tuệ nhân tạo tại 15 đô thị lớn;</li>
<li><strong>Phạt nguội</strong>: Thực hiện phạt nguội 100% trên các tuyến đường cao tốc và quốc lộ có lắp camera giám sát;</li>
<li><strong>Kiểm soát xe khách đường dài</strong>: Tất cả xe khách liên tỉnh phải có thiết bị giám sát hành trình được kiểm tra trước khi xuất bến.</li>
</ul>
<h2>Chế tài xử lý vi phạm</h2>
<p>Theo Chỉ thị, các hành vi vi phạm nghiêm trọng sẽ bị xử lý theo Nghị định 100/2025/NĐ-CP với mức phạt tối đa lên đến 40 triệu đồng và tước bằng lái xe từ 10 đến 24 tháng đối với hành vi say rượu bia khi lái xe gây tai nạn.</p>
<p>Cục Cảnh sát giao thông (C08) được giao chủ trì phối hợp với các đơn vị liên quan đôn đốc, kiểm tra việc triển khai Chỉ thị tại địa phương, báo cáo kết quả về Bộ trước ngày 1/9/2026.</p>',
                'author'     => 'Văn phòng Bộ Công an',
                'views'      => 3150,
                'is_featured'=> true,
                'is_hot'     => false,
            ],

            // ─── 3. AN NINH TRẬT TỰ ────────────────────────────────────────
            [
                'category_slug' => 'an-ninh-trat-tu',
                'title'      => 'Công an TP. Hà Nội triệt phá đường dây đánh bạc online quy mô lớn, bắt 35 đối tượng',
                'slug'       => 'cong-an-ha-noi-triet-pha-danh-bac-online-bat-35-doi-tuong',
                'thumbnail'  => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Phòng Cảnh sát hình sự Công an TP. Hà Nội vừa triệt phá thành công đường dây đánh bạc bằng hình thức xổ số, cờ bạc qua mạng, tổng giao dịch hơn 420 tỷ đồng, bắt giữ 35 đối tượng.',
                'content'    => '<p>Ngày 2/6/2026, Phòng Cảnh sát hình sự (PC02) Công an TP. Hà Nội phối hợp với Công an các quận Hoàn Kiếm, Đống Đa và Cầu Giấy đồng loạt tiến hành kiểm tra, bắt giữ các đối tượng trong đường dây tổ chức đánh bạc bằng hình thức xổ số, cá cược bóng đá và cờ bạc trực tuyến qua ứng dụng mạng xã hội.</p>
<h2>Thủ đoạn của đường dây</h2>
<p>Theo Cơ quan điều tra, đường dây do Nguyễn Hữu Thanh (SN 1988, trú tại quận Hoàn Kiếm) cầm đầu. Các đối tượng lập các nhóm Telegram, Zalo với hàng nghìn thành viên, tổ chức cá cược thể thao trực tiếp và xổ số kiến thiết trái phép.</p>
<p>Chúng sử dụng tài khoản ngân hàng mang tên người khác để nhận tiền cược, chuyển đổi tiền qua nhiều bước nhằm che giấu nguồn gốc.</p>
<h2>Kết quả bắt giữ</h2>
<p>Cơ quan điều tra đã bắt giữ <strong>35 đối tượng</strong>, thu giữ 47 điện thoại thông minh, 12 máy tính xách tay, hơn 3,2 tỷ đồng tiền mặt và số tiền trong tài khoản liên quan lên đến 18,6 tỷ đồng. Tổng số tiền giao dịch qua đường dây này trong vòng 6 tháng ước tính hơn <strong>420 tỷ đồng</strong>.</p>
<p>Hiện Cơ quan CSĐT Công an TP. Hà Nội đang tiếp tục điều tra mở rộng vụ án để làm rõ toàn bộ đường dây và xử lý nghiêm trước pháp luật.</p>',
                'author'     => 'Cục Truyền thông CAND',
                'views'      => 8920,
                'is_featured'=> true,
                'is_hot'     => true,
            ],

            // ─── 4. PHÒNG CHỐNG TỘI PHẠM ───────────────────────────────────
            [
                'category_slug' => 'phong-chong-toi-pham',
                'title'      => 'Công an Nghệ An triệt phá đường dây vận chuyển 40 kg ma túy tổng hợp từ Lào về Việt Nam',
                'slug'       => 'cong-an-nghe-an-triet-pha-van-chuyen-40kg-ma-tuy-tu-lao',
                'thumbnail'  => 'https://images.unsplash.com/photo-1589994965851-a8f479c573a9?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Công an tỉnh Nghệ An phối hợp với Bộ đội Biên phòng và lực lượng Hải quan bắt quả tang 4 đối tượng vận chuyển 40 kg ma túy tổng hợp các loại từ Lào về Việt Nam qua đường mòn biên giới.',
                'content'    => '<p>Ngày 2/6/2026, Phòng Cảnh sát điều tra tội phạm về ma túy (PC04) Công an tỉnh Nghệ An phối hợp với Đồn Biên phòng Tam Hợp (huyện Tương Dương) và lực lượng Hải quan Cửa khẩu Nậm Cắn đã bắt quả tang 4 đối tượng đang vận chuyển số lượng lớn ma túy tổng hợp từ nước Cộng hòa Dân chủ Nhân dân Lào về Việt Nam qua đường mòn tại khu vực rừng núi huyện Tương Dương.</p>
<h2>Tang vật thu giữ</h2>
<p>Qua khám xét, lực lượng chức năng thu giữ:</p>
<ul>
<li>28 kg methamphetamine (ma túy đá) được chia nhỏ trong 560 gói;</li>
<li>12 kg ketamine;</li>
<li>3 khẩu súng tự chế và 47 viên đạn;</li>
<li>4 điện thoại và nhiều tài liệu liên quan;</li>
<li>Tổng giá trị tang vật ước tính hơn 25 tỷ đồng.</li>
</ul>
<h2>Nhận định ban đầu</h2>
<p>Theo Đại tá Nguyễn Đức Hải, Trưởng phòng PC04 Công an Nghệ An, đây là một trong những vụ bắt giữ ma túy lớn nhất tỉnh trong 6 tháng đầu năm 2026. Các đối tượng đều là người dân tộc thiểu số, bị các đầu nậu người Lào thuê vận chuyển với mức thù lao 50-100 triệu đồng/chuyến.</p>
<p>Cơ quan điều tra đang tiếp tục điều tra để làm rõ đường dây cầm đầu và những người liên quan nhằm triệt phá hoàn toàn tổ chức tội phạm này.</p>',
                'author'     => 'Công an Nghệ An',
                'views'      => 12480,
                'is_featured'=> true,
                'is_hot'     => true,
            ],

            // ─── 5. CẢI CÁCH HÀNH CHÍNH ────────────────────────────────────
            [
                'category_slug' => 'cai-cach-hanh-chinh',
                'title'      => 'VNeID vượt mốc 52 triệu tài khoản, tích hợp thêm 45 dịch vụ công mới trong tháng 6/2026',
                'slug'       => 'vneid-vuot-moc-52-trieu-tai-khoan-tich-hop-45-dich-vu-cong-thang-6-2026',
                'thumbnail'  => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Ứng dụng VNeID do Bộ Công an phát triển và quản lý đã vượt mốc 52 triệu tài khoản định danh điện tử đã được kích hoạt, đánh dấu bước tiến quan trọng trong tiến trình chuyển đổi số quốc gia.',
                'content'    => '<p>Tính đến ngày 1/6/2026, ứng dụng <strong>VNeID</strong> (Định danh điện tử) do Bộ Công an phát triển, xây dựng và quản lý đã có <strong>52,3 triệu tài khoản</strong> được kích hoạt thành công trên phạm vi toàn quốc, vượt mục tiêu đề ra 6 tháng trước kế hoạch.</p>
<h2>45 dịch vụ công mới từ tháng 6/2026</h2>
<p>Từ ngày 1/6/2026, VNeID tích hợp thêm 45 dịch vụ công trực tuyến thuộc các lĩnh vực:</p>
<ul>
<li><strong>Thuế</strong>: Khai báo thuế thu nhập cá nhân, hoàn thuế trực tuyến;</li>
<li><strong>Bảo hiểm xã hội</strong>: Tra cứu quá trình đóng BHXH, BHYT; đăng ký hưởng trợ cấp thất nghiệp;</li>
<li><strong>Y tế</strong>: Đặt lịch khám tại tất cả bệnh viện tuyến Trung ương; tra cứu hồ sơ bệnh án điện tử;</li>
<li><strong>Giáo dục</strong>: Nộp hồ sơ tuyển sinh đầu cấp, tra cứu điểm thi, đăng ký xét tuyển đại học;</li>
<li><strong>Đất đai</strong>: Tra cứu thông tin quy hoạch, thủ tục cấp giấy chứng nhận quyền sử dụng đất.</li>
</ul>
<h2>Tính năng mới nổi bật</h2>
<p>Phiên bản VNeID 3.5 (phát hành ngày 2/6/2026) bổ sung tính năng <strong>ký số di động</strong> cho phép người dùng ký các văn bản hành chính trực tiếp từ điện thoại thông minh mà không cần USB Token. Đây là bước tiến lớn trong thực hiện Đề án 06 của Chính phủ về chuyển đổi số trong quản lý dân cư.</p>',
                'author'     => 'Trung tâm Dữ liệu quốc gia về Dân cư',
                'views'      => 6740,
                'is_featured'=> true,
                'is_hot'     => false,
            ],

            // ─── 6. THÔNG TIN ĐỐI NGOẠI ────────────────────────────────────
            [
                'category_slug' => 'thong-tin-doi-ngoai',
                'title'      => 'Bộ Công an Việt Nam và Cảnh sát Hoàng gia Nhật Bản ký Bản ghi nhớ hợp tác phòng chống tội phạm',
                'slug'       => 'bo-cong-an-ky-ban-ghi-nho-hop-tac-canh-sat-nhat-ban-2026',
                'thumbnail'  => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Tại Tokyo, Thứ trưởng Bộ Công an Việt Nam Lê Văn Tuyến đã ký Bản ghi nhớ hợp tác với Cảnh sát Hoàng gia Nhật Bản (NPA) về tăng cường phòng chống tội phạm xuyên quốc gia, tội phạm công nghệ cao và buôn bán người.',
                'content'    => '<p>Ngày 2/6/2026, trong khuôn khổ chuyến thăm và làm việc tại Nhật Bản, Thượng tướng <strong>Lê Văn Tuyến</strong>, Thứ trưởng Bộ Công an Việt Nam đã ký kết <strong>Bản ghi nhớ hợp tác (MOU)</strong> với Tổng Giám đốc Cơ quan Cảnh sát Quốc gia Nhật Bản (National Police Agency - NPA) ông Kenji Matsumoto về tăng cường hợp tác trong lĩnh vực phòng chống tội phạm.</p>
<h2>Nội dung hợp tác chính</h2>
<p>Theo Bản ghi nhớ, hai cơ quan sẽ tập trung hợp tác trong các lĩnh vực:</p>
<ul>
<li>Phòng chống tội phạm buôn bán người, bảo vệ lao động di cư Việt Nam tại Nhật Bản;</li>
<li>Chia sẻ thông tin tình báo về tội phạm có tổ chức xuyên quốc gia;</li>
<li>Hợp tác chống tội phạm mạng (cybercrime), gian lận tài chính trực tuyến;</li>
<li>Đào tạo, trao đổi cán bộ nghiệp vụ, chuyển giao công nghệ điều tra hình sự;</li>
<li>Hỗ trợ lẫn nhau trong điều tra các vụ án có yếu tố nước ngoài.</li>
</ul>
<h2>Ý nghĩa chiến lược</h2>
<p>Đây là văn bản hợp tác thứ 52 mà Bộ Công an Việt Nam ký kết với các đối tác quốc tế kể từ đầu năm 2026, thể hiện cam kết của lực lượng Công an nhân dân trong hội nhập quốc tế và đấu tranh có hiệu quả với tội phạm xuyên quốc gia trong thời kỳ toàn cầu hóa.</p>',
                'author'     => 'Cục Đối ngoại BCA',
                'views'      => 2830,
                'is_featured'=> false,
                'is_hot'     => false,
            ],

            // ─── 7. NGƯỜI TỐT VIỆC TỐT ─────────────────────────────────────
            [
                'category_slug' => 'nguoi-tot-viec-tot',
                'title'      => 'Thiếu tá Nguyễn Thị Hương — Nữ chiến sĩ Cảnh sát giao thông dũng cảm cứu người đuối nước giữa lũ cuốn',
                'slug'       => 'thieu-ta-nguyen-thi-huong-cuu-nguoi-duoi-nuoc-giua-lu-cuon',
                'thumbnail'  => 'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Bất chấp nguy hiểm đến tính mạng, Thiếu tá Nguyễn Thị Hương - Phòng CSGT Công an tỉnh Quảng Nam - đã lao xuống dòng lũ xiết cứu thành công một em học sinh 12 tuổi đang bị cuốn trôi.',
                'content'    => '<p>Chiều ngày 1/6/2026, trong khi đang làm nhiệm vụ phân luồng giao thông tại khu vực ngầm qua suối Vu Gia (huyện Đại Lộc, tỉnh Quảng Nam) bị ngập do mưa lớn, Thiếu tá <strong>Nguyễn Thị Hương</strong> (SN 1991), cán bộ Phòng Cảnh sát giao thông đường bộ - đường sắt Công an tỉnh Quảng Nam đã phát hiện một em học sinh khoảng 12 tuổi bị trượt chân, rơi xuống dòng lũ đang chảy xiết.</p>
<h2>Hành động dũng cảm</h2>
<p>Không một giây chần chừ, Thiếu tá Hương đã cởi bỏ trang phục, nhảy xuống dòng lũ lạnh giá đang chảy với vận tốc cao, bơi ra giữa dòng, dùng toàn bộ sức lực kéo em học sinh vào bờ an toàn. Sau khi cứu được nạn nhân, chị tiếp tục làm nhiệm vụ, không một lời kể công.</p>
<p>Clip ghi lại cảnh cứu người được người dân quay lại và chia sẻ lên mạng xã hội, thu hút hơn 2 triệu lượt xem, nhận được hàng triệu lượt khen ngợi và cảm ơn từ cộng đồng mạng.</p>
<h2>Khen thưởng xứng đáng</h2>
<p>Ngày 2/6/2026, Giám đốc Công an tỉnh Quảng Nam đã trao Giấy khen đột xuất cho Thiếu tá Nguyễn Thị Hương vì hành động dũng cảm, sẵn sàng hy sinh tính mạng vì Nhân dân. Bộ Công an cũng đã có quyết định khen thưởng cấp Bộ và đề nghị Nhà nước xem xét tặng Huy chương Dũng cảm cho chị.</p>
<blockquote>Tôi chỉ làm những gì một người Cảnh sát nhân dân phải làm — bảo vệ sinh mạng của người dân — Thiếu tá Hương chia sẻ.</blockquote>',
                'author'     => 'Công an tỉnh Quảng Nam',
                'views'      => 24650,
                'is_featured'=> true,
                'is_hot'     => true,
            ],

            // ─── 8. VĂN BẢN PHÁP LUẬT ──────────────────────────────────────
            [
                'category_slug' => 'van-ban-phap-luat',
                'title'      => 'Nghị định 40/2026/NĐ-CP về đăng ký, quản lý phương tiện giao thông: Những điểm mới cần biết',
                'slug'       => 'nghi-dinh-40-2026-ndcp-dang-ky-quan-ly-phuong-tien-giao-thong',
                'thumbnail'  => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Nghị định 40/2026/NĐ-CP về đăng ký, quản lý phương tiện giao thông cơ giới đường bộ chính thức có hiệu lực từ ngày 1/6/2026, thay thế Nghị định 10/2020/NĐ-CP với nhiều quy định mới quan trọng.',
                'content'    => '<p>Chính phủ vừa ban hành <strong>Nghị định 40/2026/NĐ-CP</strong> ngày 15/4/2026, chính thức có hiệu lực từ ngày 1/6/2026, thay thế Nghị định 10/2020/NĐ-CP và các văn bản liên quan về đăng ký, quản lý phương tiện giao thông cơ giới đường bộ.</p>
<h2>Những thay đổi quan trọng</h2>
<h3>1. Đăng ký xe trực tuyến toàn phần</h3>
<p>Người dân có thể nộp hồ sơ đăng ký xe mới, sang tên xe hoàn toàn qua ứng dụng VNeID hoặc cổng dịch vụ công quốc gia. Thời hạn giải quyết rút ngắn còn <strong>3 ngày làm việc</strong> (trước đây 5-7 ngày).</p>
<h3>2. Biển số xe theo mã số định danh</h3>
<p>Từ 1/6/2026, biển số xe máy và ô tô mới sẽ được tích hợp mã QR gắn với số định danh công dân (CCCD) của chủ sở hữu, tạo thuận lợi cho công tác quản lý và truy vết khi cần thiết.</p>
<h3>3. Đơn giản hóa thủ tục sang tên</h3>
<p>Thủ tục sang tên, di chuyển đăng ký xe giữa các tỉnh không còn bắt buộc phải về địa phương đăng ký gốc; có thể thực hiện tại bất kỳ phòng CSGT nào trên toàn quốc.</p>
<h3>4. Lộ trình đổi biển số</h3>
<p>Xe đã đăng ký trước ngày 1/6/2026 không bắt buộc phải đổi biển số ngay. Lộ trình đổi biển số tự nguyện hoặc theo đợt sẽ được Bộ Công an công bố riêng.</p>',
                'author'     => 'Cục CSGT (C08)',
                'views'      => 18920,
                'is_featured'=> false,
                'is_hot'     => true,
            ],

            // ─── 9. CẢNH BÁO LỪA ĐẢO ──────────────────────────────────────
            [
                'category_slug' => 'canh-bao-lua-dao',
                'title'      => 'CẢNH BÁO: Thủ đoạn mạo danh cán bộ Công an gọi video yêu cầu cài app "xác minh thông tin" để lừa đảo',
                'slug'       => 'canh-bao-mao-danh-can-bo-cong-an-yeu-cau-cai-app-xac-minh-thong-tin',
                'thumbnail'  => 'https://images.unsplash.com/photo-1563237729-d0cfa0dbedfc?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Bộ Công an khẩn cấp cảnh báo thủ đoạn lừa đảo mới: Kẻ gian sử dụng công nghệ deepfake giả mạo hình ảnh cán bộ Công an trong cuộc gọi video, yêu cầu nạn nhân cài ứng dụng giả mạo để chiếm đoạt tiền.',
                'content'    => '<p style="color:#dc2626;font-weight:700;font-size:1.1rem;">⚠️ CẢNH BÁO KHẨN: Bộ Công an ghi nhận làn sóng mới của thủ đoạn lừa đảo mạo danh cơ quan Công an, đã có hàng chục nạn nhân bị thiệt hại từ vài chục triệu đến hơn 2 tỷ đồng.</p>
<h2>Thủ đoạn cụ thể</h2>
<p>Kẻ lừa đảo thực hiện theo quy trình bài bản:</p>
<ol>
<li><strong>Bước 1</strong>: Gọi điện thoại tự xưng là Điều tra viên hoặc cán bộ Công an, thông báo nạn nhân liên quan đến vụ án rửa tiền, mua bán ma túy;</li>
<li><strong>Bước 2</strong>: Chuyển sang cuộc gọi video, hiển thị hình ảnh "cán bộ mặc sắc phục" được tạo bằng công nghệ AI deepfake, trông rất thật;</li>
<li><strong>Bước 3</strong>: Yêu cầu nạn nhân cài ứng dụng "Cổng xác minh Bộ Công an" (app giả mạo) từ đường link lạ — thực chất là phần mềm gián điệp (spyware) có thể kiểm soát toàn bộ điện thoại, đọc OTP ngân hàng;</li>
<li><strong>Bước 4</strong>: Sau khi chiếm quyền điều khiển điện thoại, kẻ gian rút sạch tiền trong tài khoản ngân hàng của nạn nhân.</li>
</ol>
<h2>Cách nhận biết và phòng tránh</h2>
<ul>
<li><strong>Cơ quan Công an KHÔNG BAO GIỜ</strong> làm việc qua điện thoại, Zalo, hoặc video call;</li>
<li><strong>KHÔNG cài</strong> bất kỳ ứng dụng nào theo yêu cầu của người lạ qua điện thoại;</li>
<li><strong>KHÔNG chuyển tiền</strong> vì bất kỳ lý do nào khi chưa xác minh trực tiếp tại trụ sở cơ quan Công an;</li>
<li>Khi nhận cuộc gọi đáng ngờ, hãy cúp máy và gọi ngay <strong>đường dây 113</strong> hoặc đến trụ sở Công an gần nhất để xác minh.</li>
</ul>
<p><strong>Hotline tiếp nhận tố giác lừa đảo:</strong> 0692.345.679 (Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao — A05)</p>',
                'author'     => 'Cục A05 — Bộ Công an',
                'views'      => 31540,
                'is_featured'=> true,
                'is_hot'     => true,
            ],

            // ─── 10. HƯỚNG DẪN PHÒNG CHỐNG TỘI PHẠM ────────────────────────
            [
                'category_slug' => 'huong-dan-phong-chong',
                'title'      => '7 cách nhận biết và bảo vệ tài sản trước các chiêu trò đầu tư tài chính lừa đảo qua mạng xã hội',
                'slug'       => '7-cach-nhan-biet-bao-ve-tai-san-dau-tu-tai-chinh-lua-dao-qua-mang',
                'thumbnail'  => 'https://images.unsplash.com/photo-1550950158-d0d960dff596?auto=format&fit=crop&w=800&h=500&q=80',
                'excerpt'    => 'Bộ Công an phát hành cẩm nang hướng dẫn 7 cách nhận diện và phòng tránh các hình thức lừa đảo đầu tư tài chính, chứng khoán, tiền điện tử qua mạng xã hội đang bùng phát mạnh trong năm 2026.',
                'content'    => '<p>Trong 5 tháng đầu năm 2026, Cơ quan CSĐT Bộ Công an đã tiếp nhận hơn 12.400 đơn tố cáo liên quan đến lừa đảo đầu tư tài chính qua mạng xã hội, với tổng số tiền bị chiếm đoạt ước tính trên <strong>4.200 tỷ đồng</strong>. Dưới đây là 7 dấu hiệu nhận biết và cách phòng tránh:</p>
<h2>7 dấu hiệu nhận biết lừa đảo đầu tư</h2>
<h3>1. Hứa hẹn lợi nhuận "không tưởng"</h3>
<p>Cam kết lợi nhuận 30–300% mỗi tháng, "đảm bảo không lỗ", "lãi suất cố định hàng ngày". Không có kênh đầu tư hợp pháp nào đưa ra cam kết như vậy.</p>
<h3>2. Kêu gọi qua mạng xã hội, Telegram</h3>
<p>Tuyển dụng nhà đầu tư qua Zalo, Facebook, TikTok với video quảng cáo bằng hình ảnh, danh tính người nổi tiếng bị cắt ghép (deepfake).</p>
<h3>3. Ứng dụng/website không có trong danh sách được cấp phép</h3>
<p>Kiểm tra tại website Ủy ban Chứng khoán Nhà nước (SSC) tại <em>ssc.gov.vn</em> — nếu nền tảng không có trong danh sách, đó là hoạt động bất hợp pháp.</p>
<h3>4. Yêu cầu giới thiệu người thân tham gia</h3>
<p>Mô hình đa cấp tài chính: hoa hồng hấp dẫn khi dẫn dắt thêm nhà đầu tư mới — đây là dấu hiệu điển hình của mô hình Ponzi.</p>
<h3>5. Nạp tiền dễ, rút tiền khó</h3>
<p>Cho phép nạp tiền dễ dàng nhưng khi rút tiền thì yêu cầu đóng thêm "phí giải phóng tài khoản", "thuế lợi nhuận" hoặc "phí bảo hiểm".</p>
<h3>6. Giao dịch chỉ qua tài khoản cá nhân</h3>
<p>Yêu cầu chuyển tiền vào tài khoản ngân hàng cá nhân thay vì tài khoản công ty được đăng ký chính thức.</p>
<h3>7. Không có thông tin rõ ràng về công ty</h3>
<p>Không có địa chỉ văn phòng, giấy phép kinh doanh, không thể tìm thấy thông tin trên cơ sở dữ liệu doanh nghiệp quốc gia.</p>
<h2>Nếu bị lừa, làm gì?</h2>
<p>Ngay khi phát hiện dấu hiệu lừa đảo, hãy: (1) Dừng mọi giao dịch; (2) Lưu lại toàn bộ bằng chứng (ảnh chụp màn hình, sao kê ngân hàng); (3) Trình báo ngay Công an cấp xã/phường hoặc gọi <strong>113</strong>; (4) Phản ánh lên website <em>canhbao.ncsc.gov.vn</em>.</p>',
                'author'     => 'Cục An ninh mạng A05',
                'views'      => 9870,
                'is_featured'=> false,
                'is_hot'     => false,
            ],
        ];

        $today = now();

        foreach ($posts as $data) {
            $category = Category::where('slug', $data['category_slug'])->first();
            if (!$category) continue;

            Post::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id'  => $category->id,
                    'title'        => $data['title'],
                    'thumbnail'    => $data['thumbnail'],
                    'excerpt'      => $data['excerpt'],
                    'content'      => $data['content'],
                    'author'       => $data['author'],
                    'views'        => $data['views'],
                    'is_featured'  => $data['is_featured'],
                    'is_hot'       => $data['is_hot'],
                    'published_at' => $today,
                ]
            );
        }

        echo "✓ Đã tạo " . count($posts) . " bài viết cho ngày " . $today->format('d/m/Y') . PHP_EOL;
    }
}
