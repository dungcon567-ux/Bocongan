<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class UpdatePostContentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = $this->getPosts();
        $updated = 0;

        foreach ($posts as $slug => $data) {
            $rows = Post::where('slug', $slug)->update([
                'content' => $data['content'],
                'excerpt' => $data['excerpt'],
            ]);
            if ($rows) {
                echo "✓ Đã cập nhật: $slug\n";
                $updated++;
            } else {
                echo "✗ Không tìm thấy: $slug\n";
            }
        }

        echo "\nHoàn tất: cập nhật $updated bài viết.\n";
    }

    private function getPosts(): array
    {
        return [

// ══════════════════════════════════════════════════════════════════════════════
// 1. HOẠT ĐỘNG CỦA BỘ CÔNG AN
// ══════════════════════════════════════════════════════════════════════════════
'bo-truong-luong-tam-quang-hoi-nghi-antt-he-2026' => [
'excerpt' => 'Sáng 2/6/2026, Đại tướng Lương Tam Quang, Bộ trưởng Bộ Công an chủ trì Hội nghị trực tuyến toàn quốc triển khai 6 nhiệm vụ trọng tâm bảo đảm an ninh, trật tự an toàn xã hội dịp hè 2026, với sự tham dự của lãnh đạo Công an 63 tỉnh, thành phố.',
'content' => '<p>Sáng ngày 2/6/2026, tại Hội trường lớn trụ sở Bộ Công an, số 44 Yết Kiêu, Cửa Nam, Hà Nội, Đại tướng <strong>Lương Tam Quang</strong>, Ủy viên Bộ Chính trị, Bộ trưởng Bộ Công an đã chủ trì Hội nghị giao ban trực tuyến toàn quốc về triển khai công tác bảo đảm an ninh, trật tự an toàn xã hội dịp hè năm 2026.</p>

<p>Tham dự hội nghị tại điểm cầu trung ương có: Thượng tướng <strong>Nguyễn Văn Long</strong>, Thứ trưởng phụ trách Cảnh sát hình sự; Thượng tướng <strong>Lê Văn Tuyến</strong>, Thứ trưởng phụ trách An ninh quốc gia; Trung tướng <strong>Trần Văn Tám</strong>, Thứ trưởng phụ trách Hậu cần — Kỹ thuật; lãnh đạo các Cục, Vụ, đơn vị chức năng thuộc Bộ. Tại 63 điểm cầu địa phương có Giám đốc và lãnh đạo Công an tỉnh, thành phố trực thuộc Trung ương.</p>

<h2>Kết quả 5 tháng đầu năm 2026 — Những con số ấn tượng</h2>

<p>Thay mặt Bộ Công an, Thiếu tướng <strong>Nguyễn Quốc Hùng</strong>, Cục trưởng Cục Truyền thông Công an nhân dân báo cáo tóm tắt kết quả công tác 5 tháng đầu năm 2026:</p>

<p><strong>Về tình hình an ninh quốc gia:</strong> Tình hình an ninh chính trị trong nước ổn định. Lực lượng An ninh đã ngăn chặn, đấu tranh hiệu quả với 127 âm mưu, hoạt động chống phá của các thế lực thù địch và các tổ chức phản động lưu vong; phát hiện, vô hiệu hóa 43 cụm đầu mối phức tạp về an ninh. Công tác bảo vệ lãnh đạo Đảng, Nhà nước, bảo vệ các sự kiện chính trị trọng đại được thực hiện tuyệt đối an toàn.</p>

<p><strong>Về phòng chống tội phạm:</strong> Cơ quan điều tra Công an các cấp đã khởi tố <strong>24.817 vụ án</strong>, tăng 3,2% so với cùng kỳ năm 2025; bắt giữ, xử lý hơn <strong>31.450 đối tượng</strong>. Tỷ lệ điều tra, khám phá án đạt 83,7%, tăng 1,4% so với năm 2025. Đáng chú ý, toàn lực lượng đã triệt phá <strong>182 băng nhóm tội phạm có tổ chức</strong>, bắt giữ gần 2.400 đối tượng thuộc các băng nhóm nguy hiểm.</p>

<p><strong>Về phòng chống ma túy:</strong> Đã xử lý <strong>9.834 vụ</strong>, bắt giữ <strong>13.571 đối tượng</strong>, thu giữ hơn <strong>1,2 tấn ma túy</strong> các loại (tăng 18,7% về số vụ so với cùng kỳ). Triệt phá thành công 17 đường dây ma túy xuyên quốc gia, bóc gỡ nhiều tổ chức cung cấp ma túy tổng hợp từ Tam giác Vàng vào Việt Nam.</p>

<p><strong>Về trật tự an toàn giao thông:</strong> Tai nạn giao thông giảm ở cả 3 tiêu chí: số vụ giảm 7,4%, số người chết giảm 9,2%, số người bị thương giảm 8,6% so với cùng kỳ năm 2025. Lực lượng CSGT đã xử lý hơn <strong>4,2 triệu trường hợp vi phạm</strong>, thu phạt hành chính gần 4.800 tỷ đồng.</p>

<p><strong>Về phòng cháy chữa cháy:</strong> Toàn quốc xảy ra 843 vụ cháy, giảm 12,3% so với cùng kỳ. Lực lượng Cảnh sát PCCC&CNCH đã tham gia cứu nạn trong 312 vụ, cứu sống 467 người, góp phần bảo vệ an toàn tính mạng, tài sản của Nhân dân.</p>

<h2>Sáu nhiệm vụ trọng tâm dịp hè 2026</h2>

<p>Trên cơ sở đánh giá tình hình và nhận định những vấn đề nổi lên trong dịp hè, Bộ trưởng Lương Tam Quang chỉ đạo toàn lực lượng Công an nhân dân tập trung thực hiện 6 nhóm nhiệm vụ trọng tâm:</p>

<p><strong>Thứ nhất — Bảo đảm trật tự an toàn giao thông:</strong> Thực hiện Kế hoạch 141/KH-BCA về tổng kiểm soát phương tiện giao thông toàn quốc từ ngày 1/6 đến 31/8/2026. Tập trung xử lý các hành vi vi phạm nghiêm trọng gồm: vi phạm nồng độ cồn, ma túy khi lái xe; vi phạm tốc độ; sử dụng điện thoại khi lái xe; không đội mũ bảo hiểm. Triển khai Hệ thống phạt nguội trên 100% đường cao tốc và quốc lộ có camera giám sát.</p>

<p><strong>Thứ hai — Phòng chống tội phạm và tệ nạn xã hội:</strong> Tiếp tục đẩy mạnh tấn công, trấn áp các loại tội phạm, nhất là tội phạm về ma túy, tội phạm sử dụng vũ khí, tội phạm kinh tế, tham nhũng. Đặc biệt chú trọng phòng ngừa bạo lực học đường, xâm hại trẻ em trong dịp học sinh nghỉ hè; ngăn chặn tình trạng thanh thiếu niên tụ tập, đua xe, gây rối trật tự công cộng.</p>

<p><strong>Thứ ba — Bảo đảm an ninh tại các điểm vui chơi, du lịch:</strong> Tăng cường kiểm tra, kiểm soát tại các khu du lịch, bãi biển, khu vui chơi giải trí; phòng ngừa, xử lý nghiêm các hành vi trộm cắp, lừa đảo, móc túi, ép giá tại các điểm đông người. Phối hợp với ngành Du lịch triển khai mô hình "Điểm du lịch an toàn" tại 30 điểm đến trọng điểm.</p>

<p><strong>Thứ tư — Phòng cháy chữa cháy trong điều kiện nắng nóng:</strong> Theo Trung tâm Khí tượng Thủy văn quốc gia, hè 2026 được dự báo có nhiều đợt nắng nóng cực đoan, nguy cơ cháy rừng rất cao. Bộ trưởng yêu cầu Cảnh sát PCCC&CNCH phải duy trì lực lượng ứng trực 24/24, kiểm tra phòng cháy tại 100% cơ sở kinh doanh có điều kiện về PCCC.</p>

<p><strong>Thứ năm — Đấu tranh với tội phạm mạng và lừa đảo trực tuyến:</strong> Tăng cường phối hợp với Bộ Thông tin và Truyền thông, Ngân hàng Nhà nước phát hiện, xử lý kịp thời các trang web, ứng dụng lừa đảo; triển khai hệ thống cảnh báo tự động đến người dùng. Mục tiêu: ngăn chặn, giảm thiểu thiệt hại cho người dân từ lừa đảo trực tuyến xuống dưới 2.000 tỷ đồng trong quý III/2026.</p>

<p><strong>Thứ sáu — Bảo đảm an ninh thông tin, an ninh mạng:</strong> Chủ động phát hiện, ngăn chặn các hoạt động tuyên truyền xuyên tạc, phá hoại tư tưởng trên không gian mạng. Phối hợp với các nền tảng mạng xã hội trong và ngoài nước xử lý các tài khoản đăng tải nội dung vi phạm pháp luật Việt Nam.</p>

<h2>Phát biểu chỉ đạo của Bộ trưởng</h2>

<blockquote>Mùa hè là thời điểm đặc biệt quan trọng, khi hàng triệu học sinh, sinh viên nghỉ hè, hàng triệu lượt khách du lịch di chuyển trên cả nước. Đây vừa là thời cơ cho lực lượng Công an thể hiện vai trò, trách nhiệm bảo vệ Nhân dân, nhưng cũng là thách thức lớn đòi hỏi sự nỗ lực vượt bậc của toàn lực lượng. Bộ trưởng Lương Tam Quang nhấn mạnh: "Tôi yêu cầu mỗi cán bộ, chiến sĩ Công an nhân dân phải luôn ghi nhớ lời dạy của Bác Hồ: Công an nhân dân phải thật sự là người bảo vệ của Nhân dân. Bình yên của từng gia đình, từng người dân trong mùa hè này chính là thước đo hiệu quả công tác của chúng ta."</blockquote>

<p>Bộ trưởng cũng biểu dương các đơn vị có thành tích xuất sắc trong 5 tháng đầu năm và trao Bằng khen của Bộ trưởng Bộ Công an cho 15 tập thể và 28 cá nhân có thành tích đặc biệt xuất sắc trong phong trào thi đua "Vì An ninh Tổ quốc" quý I và II năm 2026.</p>

<h2>Kết luận hội nghị</h2>

<p>Hội nghị thống nhất ban hành <strong>Nghị quyết số 12/NQ-BCA</strong> về tăng cường công tác bảo đảm an ninh, trật tự dịp hè 2026, với các chỉ tiêu cụ thể và phân công trách nhiệm rõ ràng cho từng đơn vị, địa phương. Kết quả thực hiện sẽ được báo cáo định kỳ 2 tuần/lần về Bộ, là cơ sở để đánh giá thi đua cuối năm 2026.</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 2. CHỈ ĐẠO ĐIỀU HÀNH
// ══════════════════════════════════════════════════════════════════════════════
'chi-thi-05-bca-an-toan-giao-thong-mua-he-2026' => [
'excerpt' => 'Bộ Công an ban hành Chỉ thị 05/CT-BCA ngày 2/6/2026 yêu cầu tổng kiểm soát phương tiện, xử lý nghiêm vi phạm nồng độ cồn, tốc độ, ma túy; triển khai phạt nguội 100% trên cao tốc nhằm kéo giảm tai nạn giao thông trong dịp hè.',
'content' => '<p>Thực hiện chỉ đạo của Thủ tướng Chính phủ tại Công điện số 45/CĐ-TTg ngày 28/5/2026 về tăng cường bảo đảm trật tự an toàn giao thông trong dịp hè và Nghị quyết 12/2025/NQ-HĐND, Bộ Công an đã ban hành <strong>Chỉ thị số 05/CT-BCA ngày 2/6/2026</strong> gửi Giám đốc Công an, Trưởng phòng CSGT các tỉnh, thành phố trực thuộc Trung ương về tăng cường công tác bảo đảm trật tự an toàn giao thông, phòng ngừa tai nạn giao thông nghiêm trọng trong dịp hè 2026.</p>

<h2>Bối cảnh ban hành Chỉ thị</h2>

<p>Theo thống kê của Ủy ban An toàn giao thông quốc gia, trong tháng 5/2026, toàn quốc xảy ra <strong>1.247 vụ tai nạn giao thông</strong>, làm chết <strong>512 người</strong> và bị thương <strong>986 người</strong>. Đặc biệt, số vụ tai nạn do vi phạm nồng độ cồn và ma túy khi lái xe có dấu hiệu tăng lên trong các ngày cuối tuần và dịp lễ.</p>

<p>Dịp hè 2026, lưu lượng xe cộ trên các tuyến đường cao tốc và quốc lộ dự kiến tăng 25-35% so với bình thường. Nhu cầu đi lại, du lịch tăng cao trong khi ý thức chấp hành pháp luật giao thông của một bộ phận người dân còn hạn chế đã tạo ra nguy cơ rất cao về tai nạn giao thông.</p>

<h2>Nội dung chính của Chỉ thị</h2>

<h3>I. Tổng kiểm soát phương tiện giao thông toàn quốc</h3>
<p>Chỉ thị quy định từ ngày <strong>5/6 đến 31/8/2026</strong>, lực lượng CSGT thực hiện Kế hoạch tổng kiểm soát phương tiện giao thông, tập trung vào:</p>
<ul>
<li><strong>Xe ô tô kinh doanh vận tải:</strong> Kiểm tra 100% xe khách liên tỉnh tại bến xe, thiết bị giám sát hành trình, tình trạng lái xe (giấy phép, sức khỏe, nồng độ cồn);</li>
<li><strong>Xe mô tô, gắn máy:</strong> Tập trung xử lý không đội mũ bảo hiểm, vượt đèn đỏ, đi ngược chiều, lạng lách đánh võng;</li>
<li><strong>Xe tải trọng tải lớn:</strong> Kiểm tra cân tải trọng, kiểm soát xe quá khổ, quá tải trên các tuyến quốc lộ và đường cao tốc;</li>
<li><strong>Phương tiện thủy nội địa:</strong> Phối hợp Cục Đường thủy nội địa kiểm tra phao cứu sinh, năng lực vận hành tại các bến đò, bến phà.</li>
</ul>

<h3>II. Xử lý nghiêm vi phạm nồng độ cồn và ma túy</h3>
<p>Đây là lĩnh vực được Chỉ thị đặc biệt nhấn mạnh. Theo quy định tại Nghị định 100/2025/NĐ-CP, mức phạt áp dụng:</p>
<ul>
<li>Vi phạm nồng độ cồn mức 1 (50-80mg/100ml máu): Phạt 6-8 triệu đồng, tước GPLX 11-13 tháng;</li>
<li>Vi phạm nồng độ cồn mức 2 (trên 80mg/100ml máu): Phạt 20-25 triệu đồng, tước GPLX 16-18 tháng;</li>
<li>Vi phạm nồng độ cồn mức 3 (trên 80mg/100ml máu đối với lái xe ô tô): Phạt 35-40 triệu đồng, tước GPLX 22-24 tháng;</li>
<li>Người điều khiển phương tiện có sử dụng ma túy: Bị tạm giữ phương tiện, tước GPLX vĩnh viễn và xử lý hình sự theo Điều 265 BLHS.</li>
</ul>

<h3>III. Triển khai phạt nguội trên toàn hệ thống cao tốc</h3>
<p>Từ ngày 1/7/2026, hệ thống <strong>phạt nguội tự động</strong> (Electronic Traffic Enforcement - ETE) được triển khai đồng bộ trên <strong>4.216 km đường cao tốc</strong> và <strong>12 tuyến quốc lộ trọng điểm</strong> (QL1, QL14, QL6, QL3...). Hệ thống có khả năng:</p>
<ul>
<li>Nhận diện biển số xe vi phạm tốc độ, vượt đèn đỏ, không bật đèn tín hiệu trong thời gian thực;</li>
<li>Tự động tra cứu thông tin chủ xe trong Cơ sở dữ liệu quốc gia về đăng ký xe;</li>
<li>Gửi thông báo vi phạm và quyết định xử phạt qua ứng dụng VNeID hoặc thư bảo đảm trong vòng 72 giờ;</li>
<li>Tích hợp với hệ thống ngân hàng để chủ xe nộp phạt trực tuyến không cần đến cơ quan Công an.</li>
</ul>

<h3>IV. Tuần tra liên ngành dịp hè</h3>
<p>Chỉ thị yêu cầu thành lập các tổ tuần tra liên ngành gồm: CSGT — Thanh tra giao thông — CSTT — Cảnh sát cơ động hoạt động liên tục 24/7 trên các tuyến đường huyết mạch. Riêng trên tuyến đường Hồ Chí Minh (đoạn qua Tây Nguyên) và Quốc lộ 1A đoạn từ Đà Nẵng đến Cần Thơ sẽ tăng cường thêm 50% quân số so với các tháng bình thường.</p>

<h2>Trách nhiệm của Giám đốc Công an tỉnh, thành phố</h2>
<p>Chỉ thị quy định rõ: Giám đốc Công an tỉnh, thành phố phải chịu trách nhiệm trực tiếp trước Bộ trưởng Bộ Công an và UBND tỉnh nếu để xảy ra tai nạn giao thông đặc biệt nghiêm trọng (từ 5 người chết trở lên trong một vụ) tại địa phương mình trong dịp hè 2026 do nguyên nhân chủ quan từ công tác quản lý, điều hành.</p>

<p>Báo cáo kết quả thực hiện phải được gửi về Cục CSGT (C08) vào ngày 5 hàng tuần. Kết quả triển khai Chỉ thị là tiêu chí quan trọng để đánh giá thi đua đơn vị năm 2026.</p>

<h2>Phản hồi từ cộng đồng</h2>
<p>Ngay sau khi Chỉ thị được công bố, nhiều người dân bày tỏ đồng tình trên các diễn đàn và mạng xã hội. Anh Nguyễn Thanh Bình, lái xe taxi công nghệ tại Hà Nội chia sẻ: <em>"Tôi ủng hộ việc xử lý nghiêm vi phạm nồng độ cồn, bởi đây là nguyên nhân gây ra rất nhiều vụ tai nạn thương tâm. Phạt nặng và xử lý nhất quán mới thay đổi được ý thức."</em></p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 3. AN NINH TRẬT TỰ
// ══════════════════════════════════════════════════════════════════════════════
'cong-an-ha-noi-triet-pha-danh-bac-online-bat-35-doi-tuong' => [
'excerpt' => 'Phòng Cảnh sát hình sự Công an TP. Hà Nội triệt phá đường dây đánh bạc qua mạng với tổng giao dịch hơn 420 tỷ đồng trong 6 tháng, bắt giữ 35 đối tượng, thu giữ hàng chục thiết bị điện tử và hơn 21 tỷ đồng tiền mặt và trong tài khoản.',
'content' => '<p>Ngày 2/6/2026, Phòng Cảnh sát hình sự (PC02) Công an TP. Hà Nội đã chính thức công bố kết quả triệt phá thành công đường dây tổ chức đánh bạc trực tuyến quy mô lớn, hoạt động trên địa bàn nhiều quận của thành phố và lan rộng ra một số tỉnh lân cận.</p>

<h2>Quá trình phát hiện và điều tra</h2>

<p>Tháng 12/2025, qua công tác nắm tình hình và thông tin từ quần chúng nhân dân, Phòng PC02 Công an TP. Hà Nội nhận được đầu mối về một nhóm đối tượng sử dụng nền tảng Telegram và một số ứng dụng nhắn tin mã hóa để tổ chức cờ bạc trực tuyến quy mô lớn. Ngay lập tức, Ban Giám đốc Công an Thành phố chỉ đạo PC02 phối hợp với Phòng An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao (PA05) xác lập chuyên án mang bí số <strong>CM-01/2025</strong>.</p>

<p>Trong hơn 5 tháng trinh sát kiên trì, lực lượng điều tra đã:</p>
<ul>
<li>Theo dõi, giám sát hoạt động của hơn <strong>200 tài khoản ngân hàng</strong> liên quan;</li>
<li>Thu thập dữ liệu từ hơn <strong>150 nhóm chat</strong> Telegram do đường dây vận hành với tổng cộng gần 18.000 thành viên;</li>
<li>Phân tích hơn <strong>6 triệu giao dịch tài chính</strong> trong 6 tháng với tổng giá trị hơn 420 tỷ đồng;</li>
<li>Xác định danh tính và địa chỉ của các đối tượng cầm đầu và đồng phạm.</li>
</ul>

<h2>Diễn biến bắt giữ ngày 2/6/2026</h2>

<p>Vào rạng sáng ngày 2/6/2026 (từ 4h đến 7h30), Cơ quan Cảnh sát điều tra Công an TP. Hà Nội đồng loạt triển khai 12 tổ công tác, phối hợp với Công an các quận: Hoàn Kiếm, Đống Đa, Cầu Giấy, Thanh Xuân, Hai Bà Trưng và Công an tỉnh Bắc Ninh, Hưng Yên, thực hiện lệnh bắt giữ, khám xét tại <strong>8 địa điểm</strong> trên địa bàn.</p>

<p>Kết quả bắt giữ <strong>35 đối tượng</strong> (trong đó có 3 đối tượng đang trốn tại Bắc Ninh), thu giữ:</p>
<ul>
<li>47 điện thoại thông minh các loại (iPhone, Samsung, Oppo);</li>
<li>12 máy tính xách tay và 8 máy tính bảng;</li>
<li>4 ổ cứng ngoài lưu trữ dữ liệu giao dịch;</li>
<li>3,2 tỷ đồng tiền mặt;</li>
<li>Phong tỏa, thu giữ 18,6 tỷ đồng trong 47 tài khoản ngân hàng liên quan đến vụ án.</li>
</ul>

<h2>Đường dây hoạt động như thế nào?</h2>

<p>Theo kết quả điều tra ban đầu, đường dây do <strong>Nguyễn Hữu Thanh</strong> (SN 1988, HKTT: phường Hàng Bài, quận Hoàn Kiếm) và <strong>Phạm Công Dũng</strong> (SN 1985, HKTT: phường Dịch Vọng, quận Cầu Giấy) đồng cầm đầu. Chúng phân công nhau quản lý các mảng hoạt động khác nhau:</p>

<p><strong>Nhóm thu hút người chơi:</strong> Lập các nhóm Telegram, Zalo hàng trăm đến hàng nghìn thành viên dưới dạng "cộng đồng cá cược thể thao", "dự đoán kết quả bóng đá". Mỗi ngày, nhóm này đăng 200-400 bài viết chia sẻ phân tích, nhận định để lôi kéo người chơi.</p>

<p><strong>Nhóm kế toán — giao dịch:</strong> Quản lý hệ thống "đại lý" gồm 12 đại lý cấp 1 và hơn 80 đại lý cấp 2 trải dài khắp Hà Nội và các tỉnh lân cận. Mỗi đại lý sử dụng 3-8 tài khoản ngân hàng mang tên người khác để nhận tiền cược, hạch toán thắng-thua và trả tiền thưởng.</p>

<p><strong>Nhóm chống theo dõi:</strong> Thường xuyên thay đổi số điện thoại, tài khoản ngân hàng, sử dụng VPN để che giấu địa chỉ IP; giao tiếp chỉ qua các ứng dụng nhắn tin mã hóa đầu cuối như Signal, Wickr.</p>

<h2>Hình thức cá cược đa dạng</h2>

<p>Đường dây tổ chức nhiều hình thức cá cược:</p>
<ul>
<li><strong>Cá cược bóng đá, thể thao:</strong> Tỷ lệ kèo theo sàn quốc tế nhưng có điều chỉnh về lợi nhuận cho nhà cái;</li>
<li><strong>Xổ số miền Bắc-Trung-Nam:</strong> Nhận cược từ 200 đồng đến 50 triệu đồng mỗi số, mỗi ngày;</li>
<li><strong>Casino trực tuyến:</strong> Tài xỉu, sicbo, roulette, bài Baccarat qua nền tảng streaming trực tiếp từ casino nước ngoài;</li>
<li><strong>Game bài:</strong> Phỏm, tiến lên miền Nam, mậu binh với mức cược từ 1.000 đồng/ván.</li>
</ul>

<h2>Xử lý pháp lý</h2>

<p>Cơ quan CSĐT Công an TP. Hà Nội đã ra Quyết định khởi tố vụ án hình sự, khởi tố bị can và bắt tạm giam <strong>12 đối tượng cầm đầu</strong> về tội <em>Tổ chức đánh bạc</em> theo Điều 322 Bộ luật Hình sự năm 2015, sửa đổi bổ sung 2023 — với mức hình phạt từ 2 đến 10 năm tù. <strong>23 đối tượng</strong> còn lại bị xử lý về tội <em>Đánh bạc</em> (Điều 321 BLHS). Vụ án đang được tiếp tục điều tra mở rộng để làm rõ toàn bộ đồng phạm và thu hồi số tiền do phạm tội mà có.</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 4. PHÒNG CHỐNG TỘI PHẠM
// ══════════════════════════════════════════════════════════════════════════════
'cong-an-nghe-an-triet-pha-van-chuyen-40kg-ma-tuy-tu-lao' => [
'excerpt' => 'Công an tỉnh Nghệ An phối hợp Bộ đội Biên phòng bắt quả tang 4 đối tượng vận chuyển 40kg ma túy tổng hợp gồm methamphetamine và ketamine trị giá hơn 25 tỷ đồng từ Lào qua đường mòn biên giới huyện Tương Dương.',
'content' => '<p>Đây là một trong những vụ bắt giữ ma túy lớn nhất tỉnh Nghệ An trong 6 tháng đầu năm 2026, thể hiện hiệu quả của phương thức phối hợp liên ngành giữa Công an tỉnh, Bộ đội Biên phòng và Hải quan trong đấu tranh với tội phạm ma túy xuyên quốc gia.</p>

<h2>Diễn biến vụ bắt giữ</h2>

<p>Vào lúc 23h15 ngày 1/6/2026, tại khu vực đường mòn bản Na Loi, xã Nhôn Mai, huyện Tương Dương (cách cột mốc biên giới Việt - Lào số 331 khoảng 4km), Tổ công tác đặc biệt gồm cán bộ Phòng PC04 Công an tỉnh Nghệ An, Đồn Biên phòng Nhôn Mai và Tổ kiểm soát Hải quan Cửa khẩu Nậm Cắn đã phục kích, bắt quả tang 4 đối tượng đang dùng ngựa thồ vận chuyển hàng hóa nghi là ma túy từ hướng nước CHDCND Lào vào lãnh thổ Việt Nam.</p>

<p>Khi lực lượng chức năng xuất hiện, các đối tượng có dấu hiệu bỏ chạy nhưng bị khống chế ngay tại hiện trường. Qua kiểm tra 6 gói hàng ngụy trang trong bao tải đay và can nhựa chứa mắc kẹt khô, lực lượng chức năng phát hiện và thu giữ:</p>
<ul>
<li><strong>28 kg methamphetamine dạng tinh thể</strong> (ma túy đá), được chia nhỏ trong 560 túi zip bọc nylon đen;</li>
<li><strong>12 kg ketamine</strong> dạng bột, đóng gói trong 48 gói nhỏ;</li>
<li>3 khẩu súng tự chế và 47 viên đạn các loại;</li>
<li>4 điện thoại di động và một số tài liệu, giấy tờ liên quan.</li>
</ul>
<p>Tổng giá trị tang vật ma túy ước tính hơn <strong>25 tỷ đồng</strong> theo giá thị trường.</p>

<h2>Danh tính các đối tượng</h2>

<p>Qua xác minh ban đầu, 4 đối tượng bị bắt giữ gồm:</p>
<ul>
<li><strong>Lô Văn Tư</strong> (SN 1994), dân tộc Khơ Mú, trú bản Piêng Cọ, xã Tà Cạ, huyện Kỳ Sơn, Nghệ An;</li>
<li><strong>Moong Văn Sinh</strong> (SN 1999), dân tộc Khơ Mú, trú bản Khe Kiền, xã Nhôn Mai, huyện Tương Dương;</li>
<li><strong>Vi Văn Hòa</strong> (SN 1988), dân tộc Thái, trú bản Piêng Hòa, xã Mỹ Lý, huyện Kỳ Sơn;</li>
<li><strong>Xổng A Pó</strong> (SN 2001), quốc tịch Lào, trú bản Keng Hung, huyện Viêng Thoong, tỉnh Bôlykhămxay, CHDCND Lào.</li>
</ul>

<p>Bước đầu, các đối tượng khai nhận được các đầu nậu người Lào thuê vận chuyển với mức thù lao từ <strong>50 đến 100 triệu đồng/chuyến</strong>, số ma túy sẽ được giao tại một địa điểm ở huyện Anh Sơn, tỉnh Nghệ An trước khi phân phối về các tỉnh đồng bằng.</p>

<h2>Phương thức hoạt động của đường dây</h2>

<p>Theo nhận định ban đầu của Cơ quan điều tra, đây không phải là vụ vận chuyển đơn lẻ mà thuộc về một <strong>đường dây có tổ chức</strong> với nhiều cấp từ Lào về Việt Nam. Các đối tượng bị bắt chỉ là "chân rết" cấp thấp. Cầm đầu đường dây là các trùm ma túy người Lào đang lẩn trốn tại Lào và Thái Lan.</p>

<p>Đường dây sử dụng các thủ đoạn tinh vi để qua mắt lực lượng chức năng:</p>
<ul>
<li>Chọn thời điểm vận chuyển vào ban đêm, đêm không trăng, qua các đường mòn xa xôi, hẻo lánh;</li>
<li>Dùng ngựa thồ thay vì mang vác để di chuyển nhanh và ít để lại dấu vết;</li>
<li>Ngụy trang hàng hóa trong các vật dụng thông thường như gạo, nông sản, hàng tiêu dùng;</li>
<li>Bố trí cảnh giới trên đường di chuyển và liên lạc qua bộ đàm.</li>
</ul>

<h2>Mở rộng điều tra</h2>

<p>Đại tá <strong>Nguyễn Đức Hải</strong>, Trưởng phòng PC04 Công an Nghệ An cho biết: Ngay sau khi bắt giữ, đơn vị đã phối hợp chặt chẽ với Cục Cảnh sát điều tra tội phạm về ma túy (C04) Bộ Công an, Cục Phòng chống ma túy và tội phạm Bộ đội Biên phòng để lên phương án bắt giữ các đầu mối cầm đầu đường dây trong và ngoài nước. Lực lượng chức năng đang tích cực phối hợp với Cảnh sát Lào qua kênh Interpol và Nghị định thư hợp tác giữa hai nước để truy bắt các đối tượng đang bỏ trốn.</p>

<p>Hiện Cơ quan CSĐT Công an tỉnh Nghệ An đã ra quyết định khởi tố vụ án và khởi tố bị can đối với cả 4 đối tượng về tội <em>Vận chuyển trái phép chất ma túy</em> theo Điều 250 Bộ luật Hình sự, với khung hình phạt tối đa là <strong>tử hình</strong>. Đối tượng mang quốc tịch Lào (Xổng A Pó) sẽ được xử lý theo các điều ước quốc tế song phương giữa Việt Nam và Lào.</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 5. CẢI CÁCH HÀNH CHÍNH
// ══════════════════════════════════════════════════════════════════════════════
'vneid-vuot-moc-52-trieu-tai-khoan-tich-hop-45-dich-vu-cong-thang-6-2026' => [
'excerpt' => 'Ứng dụng VNeID đạt 52,3 triệu tài khoản định danh điện tử được kích hoạt, trở thành nền tảng số quốc gia lớn nhất Việt Nam. Phiên bản 3.5 ra mắt tháng 6/2026 bổ sung ký số di động, tích hợp 45 dịch vụ công mới, mở rộng liên thông với hệ thống y tế, thuế, bảo hiểm.',
'content' => '<p>Tính đến ngày 1/6/2026, ứng dụng <strong>VNeID — Định danh điện tử quốc gia</strong> do Bộ Công an xây dựng, phát triển và quản lý đã đạt con số <strong>52,3 triệu tài khoản được kích hoạt</strong>, vượt mục tiêu đặt ra trong Kế hoạch thực hiện Đề án 06 của Chính phủ về chuyển đổi số phát triển kinh tế số, xã hội số, công dân số. Đây là cột mốc quan trọng trong lộ trình xây dựng Chính phủ số Việt Nam.</p>

<h2>Hành trình từ 0 đến 52 triệu tài khoản</h2>

<p>VNeID chính thức ra mắt ngày 23/3/2022 với chức năng cơ bản là lưu trữ Căn cước công dân điện tử. Chỉ sau 4 năm hoạt động, ứng dụng đã liên tục phát triển qua 3 thế hệ:</p>
<ul>
<li><strong>VNeID 1.0 (2022-2023):</strong> Căn cước công dân điện tử, giấy phép lái xe số, đăng ký xe số;</li>
<li><strong>VNeID 2.0 (2024-2025):</strong> Tích hợp BHXH, BHYT, giấy khai sinh, hộ khẩu số; thanh toán công trực tuyến;</li>
<li><strong>VNeID 3.0 (6/2025-nay):</strong> Nền tảng số toàn diện với hơn 180 dịch vụ công và tiện ích số.</li>
</ul>

<p>Tốc độ tăng trưởng người dùng ấn tượng: Tháng 1/2026 đạt 45 triệu; tháng 4/2026 đạt 50 triệu; tháng 6/2026 vượt 52 triệu — tương đương <strong>65% dân số trưởng thành</strong> Việt Nam đã có tài khoản VNeID kích hoạt.</p>

<h2>Phiên bản VNeID 3.5 — Ra mắt ngày 2/6/2026</h2>

<p>Phiên bản VNeID 3.5 được phát hành đồng thời trên iOS App Store và Google Play Store từ 8h00 ngày 2/6/2026 với nhiều tính năng nổi bật:</p>

<h3>Tính năng mới 1: Ký số di động (Mobile Digital Signature)</h3>
<p>Người dùng có thể ký điện tử các văn bản hành chính trực tiếp từ điện thoại mà không cần USB Token hay Smart Card. Chữ ký số trên VNeID được Bộ Thông tin và Truyền thông cấp chứng thư số, có giá trị pháp lý tương đương chữ ký tay theo Luật Giao dịch điện tử 2024.</p>

<h3>Tính năng mới 2: Cổng y tế thông minh</h3>
<p>Tích hợp đặt lịch khám tại <strong>47 bệnh viện tuyến Trung ương</strong> và <strong>312 bệnh viện tuyến tỉnh</strong>. Bệnh nhân có thể xem hồ sơ bệnh án điện tử, lịch sử khám chữa bệnh, kết quả xét nghiệm, phim X-quang, MRI... trực tiếp trong ứng dụng mà không cần đến bệnh viện lấy phiếu.</p>

<h3>Tính năng mới 3: Nộp thuế không cần đến cơ quan thuế</h3>
<p>Người nộp thuế có thể kê khai thuế thu nhập cá nhân, nộp thuế, theo dõi trạng thái hoàn thuế và nhận tiền hoàn thuế vào tài khoản ngân hàng liên kết trực tiếp trong VNeID mà không cần đến Chi cục Thuế. Dự kiến tiết kiệm khoảng <strong>50 triệu lượt đi lại</strong> của người dân mỗi năm.</p>

<h3>Tính năng mới 4: Điểm tín nhiệm số (Digital Credit Score)</h3>
<p>Tích hợp với Trung tâm thông tin tín dụng quốc gia (CIC) cho phép người dùng tra cứu điểm tín dụng miễn phí, xem lịch sử vay vốn và nhận thông báo khi có thay đổi trong hồ sơ tín dụng — góp phần phòng chống lừa đảo tín dụng trực tuyến.</p>

<h2>45 dịch vụ công mới từ tháng 6/2026</h2>

<p>Bên cạnh các tính năng mới, VNeID 3.5 tích hợp thêm 45 dịch vụ công được phân nhóm:</p>
<ul>
<li><strong>Thuế — Tài chính (12 dịch vụ):</strong> Khai thuế TNCN, quyết toán thuế, hoàn thuế, tra cứu mã số thuế, đăng ký doanh nghiệp...</li>
<li><strong>Y tế — Dược phẩm (8 dịch vụ):</strong> Cấp phép hành nghề y dược, đăng ký tiêm chủng vaccine, cấp giấy chứng nhận sức khỏe...</li>
<li><strong>Giáo dục (7 dịch vụ):</strong> Đăng ký tuyển sinh đầu cấp, tra cứu điểm thi THPT, đăng ký xét tuyển đại học theo Đề án tuyển sinh số 2026...</li>
<li><strong>Đất đai — Xây dựng (6 dịch vụ):</strong> Tra cứu quy hoạch trực tuyến, cấp phép xây dựng, chuyển đổi mục đích sử dụng đất...</li>
<li><strong>Lao động — Việc làm (5 dịch vụ):</strong> Đăng ký thất nghiệp, hưởng trợ cấp, cấp phép lao động nước ngoài...</li>
<li><strong>Môi trường — Tài nguyên (7 dịch vụ):</strong> Cấp phép khai thác khoáng sản, báo cáo môi trường định kỳ...</li>
</ul>

<h2>Mục tiêu đến 31/12/2026</h2>
<p>Bộ Công an đặt mục tiêu đến cuối năm 2026, VNeID sẽ đạt <strong>60 triệu tài khoản kích hoạt</strong>, tích hợp đủ <strong>250 dịch vụ công</strong> và trở thành "cổng vào duy nhất" cho toàn bộ giao dịch hành chính của công dân Việt Nam với cơ quan nhà nước theo tinh thần Nghị quyết 36a/NQ-CP của Chính phủ về Chính phủ điện tử.</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 6. THÔNG TIN ĐỐI NGOẠI
// ══════════════════════════════════════════════════════════════════════════════
'bo-cong-an-ky-ban-ghi-nho-hop-tac-canh-sat-nhat-ban-2026' => [
'excerpt' => 'Tại Tokyo, Thứ trưởng Lê Văn Tuyến ký Bản ghi nhớ hợp tác với Cơ quan Cảnh sát Quốc gia Nhật Bản (NPA) về phòng chống tội phạm buôn bán người, tội phạm mạng và tội phạm có tổ chức xuyên quốc gia — văn kiện thứ 52 của Bộ Công an ký kết từ đầu năm 2026.',
'content' => '<p>Ngày 2/6/2026, trong khuôn khổ chuyến thăm và làm việc tại Nhật Bản từ ngày 31/5 đến 3/6/2026, Thượng tướng <strong>Lê Văn Tuyến</strong>, Thứ trưởng Bộ Công an Việt Nam đã có cuộc hội đàm và ký kết văn kiện hợp tác quan trọng với lãnh đạo Cơ quan Cảnh sát Quốc gia Nhật Bản (National Police Agency — NPA).</p>

<h2>Bối cảnh và ý nghĩa của chuyến thăm</h2>

<p>Chuyến thăm diễn ra trong bối cảnh quan hệ Đối tác Chiến lược Toàn diện Việt Nam - Nhật Bản đang phát triển mạnh mẽ trên nhiều lĩnh vực, trong đó hợp tác an ninh - cảnh sát là một trụ cột quan trọng. Hiện có khoảng <strong>580.000 người Việt Nam</strong> đang sinh sống, học tập và làm việc tại Nhật Bản — cộng đồng người Việt lớn thứ 3 trong số các cộng đồng ngoại kiều tại Nhật (sau Trung Quốc và Hàn Quốc). Việc bảo hộ công dân, phòng chống tội phạm liên quan đến cộng đồng người Việt là yêu cầu cấp bách đặt ra cho cả hai phía.</p>

<p>Trong 5 năm qua (2021-2025), số vụ người Việt Nam vi phạm pháp luật tại Nhật Bản giảm đáng kể (từ 1.832 vụ năm 2021 xuống 1.247 vụ năm 2025), trong đó tội phạm nghiêm trọng như trộm cắp có tổ chức, buôn bán chất ma túy ngày càng bị kiểm soát hiệu quả hơn nhờ phối hợp giữa hai bên. Tuy nhiên, các hình thức tội phạm mới, đặc biệt là lừa đảo trực tuyến và buôn bán người, đang có xu hướng gia tăng và đòi hỏi cơ chế phối hợp chặt chẽ hơn.</p>

<h2>Nội dung Bản ghi nhớ hợp tác</h2>

<p>Lễ ký Bản ghi nhớ Hợp tác (Memorandum of Understanding — MOU) diễn ra trang trọng tại trụ sở Cơ quan Cảnh sát Quốc gia Nhật Bản, số 2-1-2 Kasumigaseki, Chiyoda, Tokyo, với sự chứng kiến của Đại sứ Việt Nam tại Nhật Bản <strong>Phạm Quang Hiệu</strong> và Vụ trưởng Vụ Đối ngoại NPA ông Kenji Yamada.</p>

<p>MOU có giá trị trong <strong>5 năm (2026-2031)</strong> và bao gồm 7 lĩnh vực hợp tác chính:</p>

<h3>1. Phòng chống tội phạm buôn bán người</h3>
<p>Hai bên cam kết chia sẻ thông tin về đường dây đưa người Việt Nam sang Nhật Bản trái phép, bảo vệ nạn nhân buôn bán người, hỗ trợ hồi hương các nạn nhân; hợp tác điều tra, truy tố đối tượng cầm đầu tại cả hai quốc gia theo nguyên tắc tương hỗ tư pháp.</p>

<h3>2. Phòng chống tội phạm mạng (Cybercrime)</h3>
<p>Thành lập <strong>Đường dây nóng song phương 24/7</strong> giữa Cục An ninh mạng (A05 — Bộ Công an Việt Nam) và Phòng Cybercrime NPA để trao đổi thông tin tình báo về tội phạm mạng xuyên quốc gia trong thời gian thực. Ưu tiên xử lý các vụ lừa đảo trực tuyến nhắm vào người Việt tại Nhật và người Nhật từ Việt Nam.</p>

<h3>3. Phòng chống tội phạm có tổ chức</h3>
<p>Chia sẻ thông tin về các tổ chức tội phạm xuyên quốc gia (Transnational Organized Crime — TOC) có liên quan đến cả hai quốc gia; phối hợp điều tra và truy tố theo Công ước Palermo của Liên Hợp Quốc.</p>

<h3>4. Đào tạo và trao đổi chuyên gia</h3>
<p>Hàng năm cử ít nhất <strong>20 cán bộ Công an Việt Nam</strong> sang Nhật Bản học tập kinh nghiệm; mời chuyên gia NPA sang Việt Nam tập huấn về kỹ thuật điều tra hình sự, giám định số, pháp y và quản lý giao thông thông minh.</p>

<h3>5. Công nghệ nhận dạng và truy xuất tội phạm</h3>
<p>Nhật Bản hỗ trợ Việt Nam nâng cấp hệ thống AFIS (Automated Fingerprint Identification System — Nhận dạng vân tay tự động) và CODIS (cơ sở dữ liệu DNA tội phạm). Đây là cam kết kỹ thuật quan trọng giúp nâng cao năng lực điều tra của lực lượng CSHS Việt Nam.</p>

<h3>6. Quản lý người nước ngoài</h3>
<p>Phối hợp quản lý người Việt Nam nhập cảnh, cư trú tại Nhật Bản và ngược lại; hỗ trợ lẫn nhau trong công tác trục xuất người vi phạm pháp luật về nước.</p>

<h3>7. An toàn giao thông và phòng cháy chữa cháy</h3>
<p>Chia sẻ kinh nghiệm trong lĩnh vực ATGT (Nhật Bản là quốc gia có tỷ lệ tai nạn giao thông thấp nhất thế giới) và công nghệ PCCC tiên tiến cho các đô thị cao tầng.</p>

<h2>Phát biểu tại lễ ký kết</h2>

<blockquote>Việt Nam và Nhật Bản không chỉ là đối tác chiến lược toàn diện mà còn là những người bạn chia sẻ cùng giá trị về pháp quyền và trật tự xã hội. Hợp tác Công an — Cảnh sát giữa hai nước ngày càng sâu rộng, thực chất và hiệu quả — Thượng tướng Lê Văn Tuyến phát biểu.</blockquote>

<p>Tổng Giám đốc NPA Kenji Matsumoto bày tỏ: <em>"NPA đánh giá cao mối quan hệ với Bộ Công an Việt Nam và cam kết thực hiện đầy đủ các nội dung của MOU vừa ký kết. Chúng tôi tin rằng hợp tác chặt chẽ là nền tảng để bảo vệ tốt hơn an toàn cho công dân hai nước."</em></p>

<p>Đây là MOU thứ <strong>52</strong> mà Bộ Công an Việt Nam ký kết với đối tác nước ngoài kể từ đầu năm 2026, nâng tổng số đối tác hợp tác quốc tế về an ninh — cảnh sát lên <strong>89 quốc gia và vùng lãnh thổ</strong>.</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 7. NGƯỜI TỐT VIỆC TỐT
// ══════════════════════════════════════════════════════════════════════════════
'thieu-ta-nguyen-thi-huong-cuu-nguoi-duoi-nuoc-giua-lu-cuon' => [
'excerpt' => 'Bất chấp nguy hiểm đến tính mạng, Thiếu tá Nguyễn Thị Hương, Phòng CSGT Công an Quảng Nam đã nhảy xuống dòng lũ xiết cứu em học sinh 12 tuổi đang bị cuốn trôi. Hành động anh hùng của nữ chiến sĩ thu hút hàng triệu lượt chia sẻ, cảm ơn từ cộng đồng.',
'content' => '<p>Chiều ngày 1/6/2026, trong khi trên cả nước hàng triệu gia đình đang hân hoan chào đón <strong>Ngày Quốc tế Thiếu nhi 1/6</strong>, tại ngầm suối Vu Gia thuộc địa phận huyện Đại Lộc, tỉnh Quảng Nam, một câu chuyện xúc động đã xảy ra — minh chứng sống động nhất cho tinh thần "Công an nhân dân vì nhân dân phục vụ".</p>

<h2>Giây phút sinh tử bên ngầm lũ</h2>

<p>Trận mưa lớn kéo dài từ đêm 31/5 đã khiến mực nước suối Vu Gia dâng cao đột ngột. Đến khoảng 15h30 ngày 1/6/2026, Thiếu tá <strong>Nguyễn Thị Hương</strong> (SN 1991), cán bộ Đội CSGT đường bộ số 2, Phòng Cảnh sát giao thông đường bộ — đường sắt (PC08) Công an tỉnh Quảng Nam, đang thực hiện nhiệm vụ phân luồng, cảnh báo người dân không qua ngầm vì nước chảy mạnh.</p>

<p>Đột nhiên, tiếng hét cầu cứu vang lên từ phía dưới dòng suối: em <strong>Nguyễn Đức Minh</strong> (12 tuổi, học sinh lớp 7 Trường THCS Đại Hồng), trong lúc đi chăn trâu gần bờ, đã trượt chân rơi xuống dòng nước đang chảy xiết với vận tốc ước chừng 4-5 m/giây. Em bé đang bị cuốn trôi, miệng kêu cứu trong tuyệt vọng.</p>

<p>Không một giây do dự, Thiếu tá Hương cởi phăng trang phục cảnh sát bên ngoài (giữ lại đồng phục bên trong), hét lớn báo đồng đội gọi cấp cứu, rồi lao xuống dòng lũ lạnh giá. Chị bơi ngược dòng, bám vào thân cây ven bờ để định hướng, sau khoảng 70 mét vật lộn với dòng chảy, chị đã tiếp cận và kéo được em Minh vào bờ an toàn.</p>

<h2>Khoảnh khắc được ghi lại và lan truyền chóng mặt</h2>

<p>Toàn bộ khoảnh khắc cứu người được người dân đứng trên cầu quay lại bằng điện thoại di động. Video dài 4 phút 23 giây ghi lại cảnh Thiếu tá Hương không ngần ngại lao vào dòng lũ, kiên trì bơi ngược dòng trong điều kiện vô cùng nguy hiểm để đến với em Minh.</p>

<p>Clip được đăng lên mạng xã hội lúc 17h05 cùng ngày và nhanh chóng lan truyền với tốc độ chóng mặt: sau <strong>6 giờ</strong> đã đạt hơn <strong>1,2 triệu lượt xem</strong>; đến sáng ngày 2/6/2026 đã có hơn <strong>5,8 triệu lượt xem</strong> trên Facebook và TikTok, thu hút hàng trăm nghìn bình luận, phần lớn bày tỏ sự ngưỡng mộ và biết ơn sâu sắc đối với nữ chiến sĩ Công an.</p>

<h2>Câu chuyện về người phụ nữ đằng sau chiếc áo cảnh sát</h2>

<p>Thiếu tá Nguyễn Thị Hương sinh năm 1991 tại thị trấn Ái Nghĩa, huyện Đại Lộc, tỉnh Quảng Nam — cũng chính là quê hương của dòng suối Vu Gia, nơi diễn ra sự kiện ngày hôm qua. Chị tốt nghiệp Trường Đại học Cảnh sát nhân dân năm 2013 và về công tác tại Phòng CSGT Công an tỉnh Quảng Nam từ đó đến nay.</p>

<p>Suốt 13 năm công tác, chị đã nhiều lần được khen thưởng vì thành tích xuất sắc trong phòng chống vi phạm giao thông, nhưng đây là lần đầu tiên hành động của chị thu hút sự chú ý của cả nước. Điều đặc biệt là sau khi đưa em Minh vào bờ, giao cho người dân gọi cấp cứu, chị <strong>lặng lẽ mặc lại đồng phục và tiếp tục thực hiện nhiệm vụ phân luồng giao thông</strong> — không một lời nói về việc vừa xảy ra cho đến khi đồng đội hỏi.</p>

<blockquote>"Tôi không nghĩ nhiều. Chỉ biết là có một đứa trẻ đang chết đuối, và tôi có thể bơi. Đó là tất cả. Sau đó tôi còn việc phải làm." — Thiếu tá Nguyễn Thị Hương chia sẻ với phóng viên Báo CAND.</blockquote>

<h2>Khen thưởng và ghi nhận</h2>

<p>Sáng ngày 2/6/2026, Đại tá <strong>Lê Nguyên Bình</strong>, Giám đốc Công an tỉnh Quảng Nam đã đến tận nhà thăm hỏi và trao <strong>Giấy khen đột xuất</strong> của Giám đốc Công an tỉnh cho Thiếu tá Hương vì hành động dũng cảm, sẵn sàng hy sinh vì tính mạng của người dân.</p>

<p>Bộ Công an cũng đã ra Quyết định khen thưởng cấp Bộ và đề nghị Chủ tịch nước xem xét tặng thưởng <strong>Huy chương Dũng cảm</strong> cho Thiếu tá Nguyễn Thị Hương — phần thưởng cao quý dành cho những người đã dũng cảm làm hành động nghĩa hiệp, cứu giúp người đang gặp nguy hiểm đến tính mạng.</p>

<p>Gia đình em Nguyễn Đức Minh cũng đã trực tiếp đến Phòng PC08 Công an tỉnh Quảng Nam để bày tỏ lòng biết ơn sâu sắc. Người cha của em, anh Nguyễn Văn Phú không kìm được nước mắt khi nói: <em>"Nếu không có chị Hương, hôm nay tôi đã mất đi đứa con trai duy nhất. Ơn nghĩa này, gia đình tôi mãi không bao giờ quên."</em></p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 8. VĂN BẢN PHÁP LUẬT
// ══════════════════════════════════════════════════════════════════════════════
'nghi-dinh-40-2026-ndcp-dang-ky-quan-ly-phuong-tien-giao-thong' => [
'excerpt' => 'Nghị định 40/2026/NĐ-CP chính thức có hiệu lực từ 1/6/2026, cho phép đăng ký xe trực tuyến hoàn toàn qua VNeID, sang tên xe tại bất kỳ phòng CSGT toàn quốc, tích hợp mã QR vào biển số xe mới. Tất cả những điều người dân cần biết.',
'content' => '<p>Chính phủ ban hành <strong>Nghị định số 40/2026/NĐ-CP</strong> ngày 15/4/2026 quy định về đăng ký, quản lý phương tiện giao thông cơ giới đường bộ, chính thức có hiệu lực từ ngày <strong>1/6/2026</strong>. Nghị định này thay thế Nghị định 10/2020/NĐ-CP, Nghị định 75/2022/NĐ-CP sửa đổi và các văn bản liên quan, đánh dấu bước đột phá trong cải cách thủ tục hành chính lĩnh vực đăng ký xe.</p>

<h2>Những thay đổi quan trọng người dân cần biết</h2>

<h3>1. Đăng ký xe mới 100% trực tuyến — Không cần đến cơ quan Công an</h3>
<p>Đây là thay đổi được kỳ vọng nhất. Theo Điều 12 Nghị định 40/2026, chủ xe mới có thể thực hiện toàn bộ thủ tục đăng ký xe qua ứng dụng <strong>VNeID hoặc Cổng Dịch vụ công Quốc gia</strong> mà không cần đến trực tiếp bất kỳ phòng CSGT nào. Quy trình:</p>
<ul>
<li><strong>Bước 1:</strong> Chụp ảnh xe từ 4 góc (trước — sau — trái — phải) và chụp phiếu kiểm tra an toàn kỹ thuật xe;</li>
<li><strong>Bước 2:</strong> Upload hóa đơn mua xe (điện tử hoặc scan bản giấy), chứng minh nhân thân (CCCD/Căn cước) và hợp đồng mua bán;</li>
<li><strong>Bước 3:</strong> Thanh toán lệ phí đăng ký xe qua ví điện tử hoặc ngân hàng liên kết;</li>
<li><strong>Bước 4:</strong> Chờ phê duyệt — trong vòng <strong>3 ngày làm việc</strong> (thay vì 5-7 ngày trước đây), biển số xe điện tử sẽ được cấp trực tiếp vào VNeID, biển số vật lý sẽ được giao qua dịch vụ bưu chính.</li>
</ul>
<p><em>Lưu ý: Xe nhập khẩu, xe có xuất xứ đặc biệt, xe phục vụ an ninh — quốc phòng vẫn áp dụng quy trình riêng theo quy định.</em></p>

<h3>2. Sang tên, di chuyển đăng ký xe — Làm được ở bất kỳ đâu trên toàn quốc</h3>
<p>Theo quy định cũ, muốn sang tên xe đăng ký tỉnh này khi mua bán ở tỉnh khác, chủ xe mới phải về tận nơi đăng ký gốc để làm thủ tục, gây mất thời gian và tốn kém. Từ 1/6/2026, theo Điều 18 Nghị định 40/2026, chủ xe có thể thực hiện sang tên, di chuyển đăng ký tại <strong>bất kỳ Phòng Cảnh sát giao thông nào trên toàn quốc</strong>. Hệ thống dữ liệu đăng ký xe quốc gia được kết nối liên thông sẽ cập nhật thông tin tức thời.</p>

<h3>3. Biển số xe mới tích hợp mã QR</h3>
<p>Từ ngày 1/6/2026, toàn bộ biển số xe cấp mới (bao gồm ô tô, xe máy, xe ba bánh...) sẽ được tích hợp <strong>mã QR code</strong> ở góc dưới bên trái. Mã QR liên kết trực tiếp đến cơ sở dữ liệu đăng ký xe quốc gia, khi quét sẽ hiển thị:</p>
<ul>
<li>Thông tin chủ sở hữu (ẩn một phần theo quy định bảo mật);</li>
<li>Lịch sử đăng ký, sang tên, thu hồi;</li>
<li>Trạng thái kiểm định an toàn kỹ thuật và kiểm định khí thải;</li>
<li>Lịch sử vi phạm giao thông (nếu có), tình trạng phạt nguội chưa nộp.</li>
</ul>
<p>Tính năng này hỗ trợ rất lớn cho lực lượng CSGT trong kiểm tra, xử lý vi phạm; đồng thời giúp người mua xe cũ kiểm tra lý lịch xe trước khi giao dịch.</p>

<h3>4. Cấp biển số xe theo yêu cầu — Đấu giá trực tuyến</h3>
<p>Kế thừa quy định tại Nghị định 73/2021/NĐ-CP, Nghị định 40/2026 mở rộng việc đấu giá biển số xe đẹp (tứ quý, ngũ quý, số đặc biệt...) qua nền tảng trực tuyến quốc gia. Tiền đấu giá biển số xe sẽ được nộp vào Quỹ Bảo đảm an toàn giao thông đường bộ quốc gia, phục vụ đầu tư hạ tầng giao thông và tuyên truyền ATGT.</p>

<h3>5. Đăng ký xe điện (EV) — Quy định riêng biệt</h3>
<p>Lần đầu tiên, Nghị định 40/2026 có một chương riêng (Chương V) quy định về đăng ký, quản lý xe điện (Electric Vehicle — EV) và xe sử dụng nhiên liệu thay thế (hydrogen, pin nhiên liệu...). Xe điện được cấp biển số màu <strong>xanh lá</strong> (thay vì màu trắng), được miễn lệ phí đăng ký lần đầu và ưu tiên đăng ký nhanh trong ngày tại các thành phố lớn.</p>

<h2>Lộ trình đổi biển số xe cũ</h2>
<p>Nhiều người dân lo ngại phải đổi biển số mới ngay. Bộ Công an khẳng định: xe đã đăng ký trước 1/6/2026 <strong>không bắt buộc phải đổi biển số</strong>. Biển số cũ vẫn có giá trị pháp lý đầy đủ. Chủ xe có thể đăng ký đổi sang biển số mới tích hợp QR code khi có nhu cầu, với mức lệ phí tượng trưng là 50.000 đồng/biển. Lộ trình cụ thể sẽ do Bộ Công an công bố trong Thông tư hướng dẫn dự kiến ban hành vào tháng 8/2026.</p>

<h2>Phản hồi từ người dân và doanh nghiệp</h2>
<p>Hầu hết ý kiến từ cộng đồng đều đánh giá tích cực những thay đổi này. Bà Trần Thị Mai, chủ doanh nghiệp kinh doanh xe máy tại Đà Nẵng nhận xét: <em>"Thủ tục đăng ký xe trực tuyến giúp tiết kiệm rất nhiều thời gian cho cả người mua lẫn đại lý. Trước đây mỗi xe đăng ký mất 1-2 ngày chờ đợi, giờ chỉ cần upload hồ sơ online là xong."</em></p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 9. CẢNH BÁO LỪA ĐẢO
// ══════════════════════════════════════════════════════════════════════════════
'canh-bao-mao-danh-can-bo-cong-an-yeu-cau-cai-app-xac-minh-thong-tin' => [
'excerpt' => 'Bộ Công an khẩn cấp cảnh báo làn sóng lừa đảo mới: Kẻ gian dùng công nghệ AI deepfake tạo video giả mạo cán bộ Công an mặc sắc phục, yêu cầu nạn nhân cài app giả để chiếm quyền điều khiển điện thoại và rút tiền ngân hàng. Đã có hàng chục nạn nhân, tổng thiệt hại hơn 12 tỷ đồng.',
'content' => '<p style="background:#fef2f2;border-left:4px solid #dc2626;padding:1rem 1.2rem;border-radius:4px;color:#7f1d1d;font-weight:600;">⚠️ KHẨN CẤP: Bộ Công an ghi nhận hơn 40 vụ lừa đảo theo thủ đoạn này chỉ trong tháng 5-6/2026, tổng thiệt hại hơn <strong>12,4 tỷ đồng</strong>. Nhiều nạn nhân bị mất trắng toàn bộ tiền tiết kiệm. Mọi người dân cần nắm rõ để tự bảo vệ bản thân và gia đình.</p>

<h2>Thủ đoạn lừa đảo chi tiết từng bước</h2>

<h3>Giai đoạn 1: Tạo áp lực tâm lý ban đầu</h3>
<p>Kẻ lừa đảo gọi điện thoại (thường từ số lạ hoặc số giả mạo đầu số cơ quan Nhà nước như 069, 113...) đến nạn nhân. Chúng tự xưng là:</p>
<ul>
<li>Điều tra viên/Kiểm sát viên (kèm số hiệu cán bộ giả);</li>
<li>Cán bộ Cục Cảnh sát điều tra tội phạm về tham nhũng, kinh tế (C03);</li>
<li>Cán bộ Viện Kiểm sát Nhân dân Tối cao;</li>
<li>Nhân viên Ngân hàng Nhà nước hoặc Bộ Tài chính.</li>
</ul>
<p>Nội dung thông báo thường gây sốc: tài khoản ngân hàng của nạn nhân bị sử dụng để rửa tiền, mua bán ma túy, hoặc nạn nhân đang bị điều tra về tội tham nhũng/trốn thuế/buôn người... Những thông tin này hoàn toàn bịa đặt nhưng được chúng chuẩn bị kỹ lưỡng, có vẻ rất thuyết phục với số vụ án giả, cáo trạng giả.</p>

<h3>Giai đoạn 2: Giả mạo bằng công nghệ AI deepfake</h3>
<p>Sau khi gây hoang mang cho nạn nhân, kẻ lừa đảo chuyển sang <strong>cuộc gọi video</strong> (qua Zalo, Viber hoặc WhatsApp). Đây là bước then chốt của thủ đoạn mới: thay vì gọi điện thông thường, chúng sử dụng <strong>phần mềm AI deepfake thời gian thực</strong> để tạo ra hình ảnh "cán bộ mặc sắc phục Công an" trên màn hình video call. Hình ảnh trông cực kỳ chân thực với:</p>
<ul>
<li>Bộ sắc phục Công an nhân dân đúng chuẩn;</li>
<li>Phù hiệu, quân hàm đúng mã màu và thiết kế;</li>
<li>Phông nền giả là "phòng làm việc cơ quan Công an" với quốc kỳ, ảnh Bác Hồ;</li>
<li>Biểu cảm khuôn mặt di động tự nhiên theo khuôn mặt thật của kẻ gian bên dưới.</li>
</ul>
<p>Công nghệ deepfake hiện đại có thể tạo ra video giả với độ trễ chỉ 200ms — đủ để xem là "video thời gian thực" qua cuộc gọi. Đây là lý do nhiều nạn nhân — kể cả những người có hiểu biết — bị đánh lừa hoàn toàn.</p>

<h3>Giai đoạn 3: Cài phần mềm gián điệp vào điện thoại</h3>
<p>"Cán bộ Công an giả" yêu cầu nạn nhân cài ứng dụng có tên như: <em>Cổng Xác Minh Bộ Công An</em>, <em>BCA Secure</em>, <em>iDinhDanhCA</em>, <em>VN-Security Portal</em>... — tên gọi được chọn lọc để trông giống ứng dụng chính thức. Đường link cài đặt gửi qua tin nhắn thường là file APK (Android) hoặc link TestFlight (iOS) — <strong>KHÔNG có trên Google Play hay App Store chính thức</strong>.</p>
<p>Sau khi cài đặt, ứng dụng yêu cầu cấp toàn bộ quyền truy cập hệ thống, bao gồm:</p>
<ul>
<li>Quyền đọc SMS (để đọc OTP ngân hàng);</li>
<li>Quyền truy cập danh bạ, tin nhắn, ảnh;</li>
<li>Quyền điều khiển màn hình từ xa (Remote Screen Control);</li>
<li>Quyền chạy nền liên tục (không bị tắt khi khóa máy).</li>
</ul>
<p>Kẻ gian sau đó chiếm quyền điều khiển điện thoại nạn nhân từ xa, mở ứng dụng ngân hàng, lấy OTP từ SMS và chuyển tiền đi trong khi nạn nhân không hay biết.</p>

<h3>Giai đoạn 4: Chiếm đoạt tài sản</h3>
<p>Trong một số trường hợp, kẻ gian còn yêu cầu nạn nhân:</p>
<ul>
<li>Rút tiền mặt để "gửi về kho bạc bảo quản trong khi điều tra";</li>
<li>Chuyển tiền vào tài khoản "phong tỏa tạm thời" (thực chất là tài khoản của kẻ lừa đảo);</li>
<li>Mua vàng, tiền điện tử để "tránh bị tịch thu" trong khi chờ xử lý vụ án giả.</li>
</ul>

<h2>Các nạn nhân điển hình</h2>

<p><strong>Trường hợp 1:</strong> Bà <strong>N.T.L</strong> (67 tuổi, Hà Nội), cựu giáo viên về hưu, bị mất <strong>860 triệu đồng</strong> tiền tiết kiệm sau khi bị "Kiểm sát viên giả" gọi điện thông báo tài khoản của bà liên quan đến đường dây rửa tiền quốc tế. Bà đã tự nguyện chuyển tiền sang "tài khoản tạm giữ" theo hướng dẫn.</p>

<p><strong>Trường hợp 2:</strong> Anh <strong>P.M.T</strong> (42 tuổi, TP. HCM), giám đốc doanh nghiệp nhỏ, bị mất <strong>2,1 tỷ đồng</strong> sau khi cài ứng dụng "BCA Secure" theo yêu cầu của "điều tra viên". Kẻ gian chiếm quyền điều khiển điện thoại và thực hiện 17 giao dịch chuyển tiền trong vòng 23 phút.</p>

<h2>Bộ Công an khẳng định: Tuyệt đối không làm những điều này</h2>

<p>Thượng tướng <strong>Lê Văn Tuyến</strong>, Thứ trưởng Bộ Công an khẳng định trước báo chí:</p>
<blockquote>Cơ quan Công an KHÔNG BAO GIỜ làm việc qua điện thoại, Zalo, video call hay bất kỳ hình thức trực tuyến nào để thông báo điều tra, yêu cầu nộp tiền hay cài ứng dụng. Khi cần làm việc với công dân, chúng tôi gửi giấy triệu tập chính thức đến địa chỉ thường trú và người dân làm việc trực tiếp tại trụ sở cơ quan Công an.</blockquote>

<h2>Hướng dẫn phòng tránh cụ thể</h2>
<ul>
<li><strong>Nhận cuộc gọi lạ tự xưng Công an:</strong> Cúp máy ngay. Sau đó gọi đến số đường dây nóng chính thức 113 để xác minh;</li>
<li><strong>Nhận yêu cầu cài ứng dụng qua đường link lạ:</strong> Từ chối tuyệt đối. Chỉ tải app từ App Store và Google Play;</li>
<li><strong>Bị áp lực chuyển tiền:</strong> Dừng lại ngay. Hỏi ý kiến người thân, liên hệ ngân hàng để đóng băng tài khoản nếu nghi ngờ đã bị xâm nhập;</li>
<li><strong>Đã lỡ cài app lạ:</strong> Ngay lập tức tắt 4G/WiFi, bật chế độ máy bay, reset điện thoại về mặc định gốc và liên hệ ngân hàng đổi mật khẩu khẩn cấp;</li>
<li><strong>Tố giác:</strong> Gọi 113 hoặc gửi báo cáo online tại <em>canhbao.ncsc.gov.vn</em> — Cổng cảnh báo an toàn thông tin mạng quốc gia.</li>
</ul>

<p><strong>Đường dây tiếp nhận tố giác lừa đảo công nghệ cao:</strong> 0692.345.679 (Cục An ninh mạng A05, hoạt động 24/7)</p>',
],

// ══════════════════════════════════════════════════════════════════════════════
// 10. HƯỚNG DẪN PHÒNG CHỐNG TỘI PHẠM
// ══════════════════════════════════════════════════════════════════════════════
'7-cach-nhan-biet-bao-ve-tai-san-dau-tu-tai-chinh-lua-dao-qua-mang' => [
'excerpt' => 'Trong 5 tháng đầu năm 2026, hơn 12.400 người bị lừa đảo đầu tư tài chính qua mạng, thiệt hại hơn 4.200 tỷ đồng. Bộ Công an phát hành cẩm nang chi tiết 7 dấu hiệu nhận biết và hướng dẫn bảo vệ tài sản trước các chiêu trò đầu tư giả mạo ngày càng tinh vi.',
'content' => '<p>Lừa đảo đầu tư tài chính qua mạng xã hội đang là một trong những loại tội phạm phát triển nhanh và gây thiệt hại lớn nhất tại Việt Nam. Theo số liệu của Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao (A05) — Bộ Công an: Chỉ trong <strong>5 tháng đầu năm 2026</strong>, cơ quan Công an đã tiếp nhận <strong>12.418 vụ tố cáo</strong> liên quan đến lừa đảo đầu tư tài chính trực tuyến, với tổng số tiền bị chiếm đoạt ước tính hơn <strong>4.200 tỷ đồng</strong>. Con số thực tế có thể cao hơn do nhiều nạn nhân xấu hổ, không dám trình báo.</p>

<p>Dưới đây là cẩm nang đầy đủ giúp người dân nhận diện và phòng tránh:</p>

<h2>Dấu hiệu nhận biết 1: Hứa hẹn lợi nhuận "không tưởng" và "bảo đảm không lỗ"</h2>
<p>Đây là dấu hiệu cổ điển nhất nhưng vẫn là bẫy hiệu quả nhất. Các nền tảng lừa đảo thường quảng cáo:</p>
<ul>
<li>Lợi nhuận hàng ngày 3-5%, hàng tháng 30-150% — Con số phi thực tế hoàn toàn;</li>
<li>"Chỉ cần bỏ vốn, hệ thống AI/robot tự giao dịch, không cần kinh nghiệm";</li>
<li>"Cam kết hoàn vốn 100% nếu thua lỗ" — Không có tổ chức tài chính hợp pháp nào đưa ra cam kết này;</li>
<li>"Đã có 50.000 nhà đầu tư thành công, rút tiền thành công" kèm hàng trăm ảnh chụp màn hình "bằng chứng rút tiền" — Những ảnh này đều bị làm giả hoặc dùng AI tạo ra.</li>
</ul>
<p><strong>Nguyên tắc bất biến:</strong> Lợi nhuận và rủi ro luôn tỷ lệ thuận. Lợi nhuận càng cao, rủi ro càng lớn. Không có khoản đầu tư nào "chắc chắn sinh lời".</p>

<h2>Dấu hiệu nhận biết 2: Tuyển dụng qua mạng xã hội, không có cơ sở pháp lý</h2>
<p>Các đường dây lừa đảo thường lấy khách hàng qua:</p>
<ul>
<li>Quảng cáo bằng hình ảnh/video của người nổi tiếng, chính khách bị cắt ghép (Elon Musk, Warren Buffett, hoặc các lãnh đạo Việt Nam) tự xưng "đầu tư vào sàn XYZ";</li>
<li>Tạo các hội nhóm Facebook, Telegram với tên như "Câu lạc bộ đầu tư chứng khoán VN2026", "Hội forex thành công", có hàng nghìn thành viên nhưng thực chất là tài khoản ảo;</li>
<li>Người quen, bạn bè giới thiệu — nhưng chính người giới thiệu cũng là nạn nhân chưa biết, hoặc đã bị mua chuộc.</li>
</ul>
<p><strong>Cách kiểm tra:</strong> Tìm kiếm tên sàn đầu tư trên website Ủy ban Chứng khoán Nhà nước (<em>ssc.gov.vn</em>), Ngân hàng Nhà nước (<em>sbv.gov.vn</em>) hoặc Bộ Tài chính. Nếu không có trong danh sách cấp phép — đó là hoạt động bất hợp pháp.</p>

<h2>Dấu hiệu nhận biết 3: Mô hình đa cấp tài chính (Ponzi/Pyramid)</h2>
<p>Bạn nhận được hoa hồng, tiền thưởng khi giới thiệu người mới tham gia — đây là dấu hiệu điển hình của mô hình tài chính đa cấp (Multi-Level Marketing Finance), hay còn gọi là mô hình Ponzi hoặc Kim tự tháp tài chính.</p>
<p>Cơ chế hoạt động: Tiền của nhà đầu tư sau được dùng để trả "lợi nhuận" cho nhà đầu tư trước. Mô hình này tất yếu sẽ sụp đổ khi không còn người mới tham gia. Khi sụp đổ, những người vào sau cùng sẽ mất toàn bộ.</p>

<h2>Dấu hiệu nhận biết 4: Cho nạp tiền dễ nhưng rút tiền gần như không thể</h2>
<p>Đây là kỹ thuật tâm lý quan trọng nhất của kẻ lừa đảo. Họ cho bạn thấy "lợi nhuận" tích lũy trên bảng điều khiển, nhưng khi muốn rút, bạn liên tục bị yêu cầu:</p>
<ul>
<li>"Nộp thêm phí giải phóng lệnh" — từ vài triệu đến hàng chục triệu;</li>
<li>"Nộp thuế lợi nhuận 15-20% cho cơ quan thuế trước khi rút" — hoàn toàn bịa đặt;</li>
<li>"Tài khoản bị khóa do giao dịch nghi ngờ, cần xác minh bằng cách nộp thêm 50 triệu";</li>
<li>"Hệ thống đang bảo trì, chờ thêm 2 tuần" — rồi lại 2 tuần, rồi 2 tháng...</li>
</ul>
<p><strong>Nguyên tắc:</strong> Bất kỳ nền tảng đầu tư uy tín nào cũng cho phép rút tiền (trong thời gian chuẩn 1-3 ngày làm việc) mà không yêu cầu nộp thêm phí trước khi rút.</p>

<h2>Dấu hiệu nhận biết 5: Chỉ nhận tiền qua tài khoản cá nhân, ví điện tử hoặc tiền điện tử</h2>
<p>Tổ chức tài chính hợp pháp LUÔN có tài khoản ngân hàng mang tên pháp nhân doanh nghiệp, được đăng ký với cơ quan thuế và có thể kiểm tra được. Nếu bạn được yêu cầu chuyển tiền vào:</p>
<ul>
<li>Tài khoản ngân hàng mang tên cá nhân (không phải công ty);</li>
<li>Ví điện tử (MoMo, ZaloPay, VNPay...);</li>
<li>Tiền điện tử (USDT, Bitcoin, Ethereum...) vào địa chỉ ví cá nhân;</li>
<li>Thẻ cào điện thoại.</li>
</ul>
<p>— Đây là 100% dấu hiệu lừa đảo. Hãy dừng lại ngay.</p>

<h2>Dấu hiệu nhận biết 6: Công ty "ma", địa chỉ ảo, giấy phép giả mạo</h2>
<p>Trước khi đầu tư, hãy kiểm tra:</p>
<ul>
<li>Tra cứu tên doanh nghiệp tại Cổng thông tin quốc gia về đăng ký doanh nghiệp (<em>dangkykinhdoanh.gov.vn</em>);</li>
<li>Kiểm tra giấy phép hoạt động tài chính tại website SSC, NHNN;</li>
<li>Tìm kiếm trụ sở văn phòng thực tế (nếu không có địa chỉ thực hoặc địa chỉ trống/ảo — cẩn thận);</li>
<li>Tìm kiếm tên công ty + từ khóa "lừa đảo", "scam", "cảnh báo" trên Google.</li>
</ul>

<h2>Dấu hiệu nhận biết 7: Tạo áp lực "đầu tư ngay hôm nay hoặc mất cơ hội"</h2>
<p>Kẻ lừa đảo luôn tạo cảm giác khẩn cấp giả tạo: "Slot đầu tư chỉ còn 10 suất", "Khuyến mãi kết thúc sau 24 giờ", "Nếu không nạp tiền hôm nay, lãi suất sẽ về 0%". Đây là thủ thuật tâm lý buộc bạn ra quyết định vội vàng mà không có thời gian suy nghĩ và kiểm tra. <strong>Đầu tư hợp pháp không bao giờ cần sự "gấp gáp"</strong>.</p>

<h2>Nếu đã bị lừa — 5 bước cần làm ngay</h2>
<ol>
<li><strong>Dừng mọi giao dịch:</strong> Không nộp thêm tiền với bất kỳ lý do nào ("phí cứu tài khoản", "thuế rút tiền"...);</li>
<li><strong>Lưu bằng chứng:</strong> Chụp ảnh màn hình toàn bộ cuộc trò chuyện, giao dịch, thông tin liên lạc của đối tượng;</li>
<li><strong>Thông báo ngân hàng:</strong> Gọi hotline ngân hàng yêu cầu tạm phong tỏa tài khoản nếu nghi bị lấy thông tin, đổi mật khẩu và mã PIN;</li>
<li><strong>Trình báo Công an:</strong> Đến ngay Công an cấp phường, xã hoặc gọi 113. Mang theo toàn bộ bằng chứng đã lưu;</li>
<li><strong>Cảnh báo người thân:</strong> Thông báo cho gia đình, bạn bè để tránh thêm nạn nhân mới từ cùng đường dây.</li>
</ol>

<p><strong>Các kênh tố giác chính thức:</strong></p>
<ul>
<li>Đường dây nóng 113 (24/7);</li>
<li>Cổng cảnh báo an toàn thông tin mạng: <em>canhbao.ncsc.gov.vn</em>;</li>
<li>Cục An ninh mạng A05 — Bộ Công an: <em>0692.345.679</em>;</li>
<li>Tổng đài hỗ trợ lừa đảo trực tuyến (mới vận hành từ 1/6/2026): <strong>1900.0116</strong> (miễn phí, 6h-22h hàng ngày).</li>
</ul>',
],

        ]; // end return array
    }
}
