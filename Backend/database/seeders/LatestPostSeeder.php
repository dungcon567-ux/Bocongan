<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class LatestPostSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => Category::where('slug', $slug)->value('id');

        $posts = [
            // ====================================================================
            // BÀI 1 — HỆ THỐNG PAI
            // ====================================================================
            [
                'category' => 'hoat-dong-bo-cong-an',
                'title' => 'Cục Quản lý xuất nhập cảnh triển khai Hệ thống thông tin trước chuyến đi (API/PNR/PAI) tại các cửa khẩu hàng không quốc tế',
                'excerpt' => 'Hệ thống PAI (Pre-Arrival Information) được triển khai thí điểm tại sân bay quốc tế Tân Sơn Nhất từ ngày 15/4/2026, dự kiến mở rộng toàn quốc trong năm 2026 nhằm tăng cường an ninh hàng không, rút ngắn thời gian xử lý thủ tục nhập cảnh và tạo thuận lợi cho hành khách.',
                'content' => <<<'HTML'
<p>Ngày 11/5/2026, tại Hà Nội, Cục Quản lý xuất nhập cảnh (A08) – Bộ Công an đã chính thức công bố tiến độ triển khai <strong>Hệ thống thông tin trước chuyến đi</strong> (PAI – Pre-Arrival Information). Đây là bước đi quan trọng nhằm hiện đại hoá công tác quản lý xuất nhập cảnh, phù hợp với khuyến nghị của Tổ chức Hàng không dân dụng quốc tế (ICAO) và yêu cầu hội nhập của Việt Nam.</p>

<h2>1. Quá trình triển khai</h2>
<p>Hệ thống PAI được bắt đầu chạy thí điểm tại <strong>Cảng hàng không quốc tế Tân Sơn Nhất</strong> từ ngày 15/4/2026. Sau gần một tháng vận hành, hệ thống đã xử lý dữ liệu của hơn <strong>180.000 lượt hành khách</strong> đến từ 47 quốc gia, vùng lãnh thổ.</p>
<p>Đại tá Nguyễn Bá Quân, Phó Cục trưởng Cục A08 cho biết: "Hệ thống PAI hoạt động theo cơ chế các hãng hàng không tự động gửi thông tin hành khách (API – Advance Passenger Information) và thông tin đặt chỗ (PNR – Passenger Name Record) đến Cục Quản lý xuất nhập cảnh trước thời điểm máy bay cất cánh từ sân bay xuất phát. Hệ thống sẽ tự động đối chiếu, phân tích rủi ro và phân loại hành khách thành các nhóm khác nhau."</p>

<h2>2. Lợi ích cho hành khách và cơ quan quản lý</h2>
<p>Sau gần một tháng vận hành, hệ thống đã mang lại những lợi ích thiết thực:</p>
<ul>
    <li><strong>Rút ngắn thời gian xử lý thủ tục nhập cảnh</strong> trung bình từ 8 phút xuống còn 2-3 phút/hành khách đối với luồng xanh (hành khách không thuộc diện cảnh báo).</li>
    <li>Phát hiện kịp thời <strong>17 trường hợp</strong> sử dụng giấy tờ giả, đối tượng đang bị truy nã trong nước và quốc tế ngay từ khi check-in tại sân bay đi.</li>
    <li>Tự động đối chiếu với cơ sở dữ liệu Interpol, danh sách cảnh báo của Liên Hợp Quốc và danh sách quốc gia.</li>
    <li>Tạo luồng ưu tiên (Fast Track) cho hành khách có hộ chiếu công vụ, hành khách thường xuyên đã đăng ký Trusted Traveler.</li>
</ul>

<h2>3. Kế hoạch mở rộng toàn quốc</h2>
<p>Theo lộ trình đã được Bộ trưởng Bộ Công an phê duyệt, sau 6 tháng thử nghiệm tại Tân Sơn Nhất:</p>
<ul>
    <li><strong>Tháng 7/2026:</strong> Mở rộng đến Cảng hàng không quốc tế Nội Bài (Hà Nội) và Đà Nẵng.</li>
    <li><strong>Tháng 9/2026:</strong> Triển khai tại Cam Ranh, Phú Quốc, Vân Đồn, Cần Thơ.</li>
    <li><strong>Tháng 12/2026:</strong> Hoàn thiện kết nối tại toàn bộ 22 cửa khẩu hàng không quốc tế trên cả nước.</li>
    <li><strong>Năm 2027:</strong> Mở rộng tới các cửa khẩu đường bộ và đường thuỷ.</li>
</ul>

<h2>4. Đảm bảo bảo mật dữ liệu cá nhân</h2>
<p>Trả lời quan ngại về bảo mật, Đại tá Nguyễn Bá Quân khẳng định: "Toàn bộ dữ liệu hành khách được mã hoá đầu cuối, lưu trữ trên hệ thống của Bộ Công an theo tiêu chuẩn an ninh quốc gia. Dữ liệu chỉ được sử dụng cho mục đích bảo đảm an ninh quốc gia, trật tự an toàn xã hội theo đúng quy định của Luật An ninh mạng và Luật Bảo vệ dữ liệu cá nhân."</p>

<blockquote>"PAI là một bước tiến quan trọng trong việc hiện đại hoá công tác quản lý xuất nhập cảnh, đáp ứng yêu cầu hội nhập quốc tế, đồng thời bảo vệ an ninh quốc gia trong tình hình mới. Việt Nam là quốc gia thứ 6 trong khu vực Đông Nam Á triển khai hệ thống này, sau Singapore, Thái Lan, Malaysia, Indonesia và Philippines." — Đại tá Nguyễn Bá Quân, Phó Cục trưởng Cục A08.</blockquote>

<h2>5. Hành khách cần lưu ý gì?</h2>
<p>Cục A08 khuyến cáo công dân Việt Nam và người nước ngoài có kế hoạch nhập cảnh Việt Nam:</p>
<ul>
    <li>Khai báo thông tin chính xác khi mua vé máy bay (họ tên, số hộ chiếu, ngày sinh, quốc tịch).</li>
    <li>Đảm bảo hộ chiếu còn hạn ít nhất 6 tháng và không bị hư hỏng.</li>
    <li>Có thể đăng ký <strong>tài khoản Trusted Traveler</strong> qua app VNeID để được hưởng luồng nhập cảnh ưu tiên.</li>
    <li>Liên hệ đường dây nóng <strong>069.2342593</strong> hoặc email <code>bandoc@mps.gov.vn</code> nếu có vướng mắc.</li>
</ul>
HTML,
                'thumbnail' => '/images/posts/news-13.jpg',
                'is_featured' => true, 'is_hot' => true,
                'published_at' => '2026-05-11 08:30:00',
                'author' => 'Cục Quản lý xuất nhập cảnh (A08)',
            ],

            // ====================================================================
            // BÀI 2 — LAI CHÂU THU HỒI SÚNG
            // ====================================================================
            [
                'category' => 'an-ninh-trat-tu',
                'title' => 'Lai Châu: Công an xã Khổng Lào vận động thu hồi 11 khẩu súng tự chế từ Nhân dân, góp phần đảm bảo an ninh biên giới',
                'excerpt' => 'Trong tháng 4 và đầu tháng 5/2026, Công an xã Khổng Lào (huyện Phong Thổ, Lai Châu) đã vận động thành công 11 hộ dân tự giác giao nộp 11 khẩu súng tự chế các loại, góp phần đảm bảo an ninh trật tự vùng biên giới phía Bắc.',
                'content' => <<<'HTML'
<p>Ngày 11/5/2026, Công an xã Khổng Lào, huyện Phong Thổ, tỉnh Lai Châu chính thức công bố kết quả đợt vận động thu hồi vũ khí tự chế trong cộng đồng dân cư trong tháng 4 và đầu tháng 5 năm 2026. Tổng cộng <strong>11 khẩu súng kíp, súng săn tự chế</strong> đã được người dân tự nguyện giao nộp.</p>

<h2>1. Bối cảnh và đặc thù địa bàn</h2>
<p>Xã Khổng Lào là xã vùng cao biên giới của huyện Phong Thổ, có đường biên giới dài 12km giáp tỉnh Vân Nam (Trung Quốc). Toàn xã có 7 bản, hơn 4.200 nhân khẩu, chủ yếu là đồng bào dân tộc Mông, Dao, Thái sinh sống. Trong nhiều năm qua, do phong tục tập quán săn bắn, một số hộ dân vẫn tự chế và sử dụng súng kíp, súng săn cá nhân.</p>

<h2>2. Phương thức vận động</h2>
<p>Thực hiện Chỉ thị 38-CT/TW của Bộ Chính trị và Chỉ thị số 02/CT-BCA của Bộ trưởng Bộ Công an về tăng cường công tác quản lý, sử dụng vũ khí, vật liệu nổ, công cụ hỗ trợ; Công an xã Khổng Lào đã chủ động:</p>
<ul>
    <li>Tổ chức <strong>18 buổi họp dân</strong> tại các bản: Hô Bon, Pa Cheo, Lao Chải, Sàng Cải, Tả Phình, Pa Vây Sử và Khổng Lào.</li>
    <li>Phát <strong>2.300 tờ rơi</strong> tuyên truyền pháp luật về quản lý vũ khí, vật liệu nổ, công cụ hỗ trợ bằng cả tiếng phổ thông và tiếng Mông.</li>
    <li>Phối hợp với các già làng, trưởng bản, người có uy tín trong cộng đồng để vận động trực tiếp từng hộ.</li>
    <li>Cam kết <strong>không truy cứu trách nhiệm hình sự</strong> đối với người tự nguyện giao nộp vũ khí trong thời gian vận động.</li>
    <li>Hỗ trợ một phần kinh phí (300.000 đồng/khẩu súng giao nộp) để khuyến khích.</li>
</ul>

<h2>3. Kết quả cụ thể</h2>
<p>Sau 6 tuần triển khai (từ 25/3 đến 10/5/2026), Công an xã Khổng Lào đã tiếp nhận và xử lý:</p>
<ul>
    <li><strong>11 khẩu súng kíp tự chế</strong> còn sử dụng được</li>
    <li><strong>3 khẩu súng săn tự chế</strong> đã hư hỏng một phần</li>
    <li><strong>Hơn 50 viên đạn các loại</strong> và 1,2kg thuốc súng đen</li>
    <li><strong>4 con dao găm</strong> tự chế bằng thép quân dụng</li>
</ul>
<p>Toàn bộ tang vật đã được niêm phong, lập biên bản và bàn giao cho Phòng Cảnh sát quản lý hành chính về trật tự xã hội Công an tỉnh Lai Châu để tiêu huỷ theo đúng quy định.</p>

<h2>4. Đánh giá và bài học kinh nghiệm</h2>
<p>Trung tá Lò Văn Thái, Trưởng Công an xã Khổng Lào cho biết: <em>"Kết quả này có được nhờ sự đồng thuận, ủng hộ cao của bà con. Quan trọng nhất là cách tiếp cận thân thiện, tôn trọng phong tục, dùng tiếng mẹ đẻ giải thích và đặc biệt là sự cam kết minh bạch về việc không truy cứu trách nhiệm với người tự giác giao nộp."</em></p>

<blockquote>"Vận động thu hồi vũ khí không chỉ là nhiệm vụ pháp lý mà còn là bảo vệ chính cuộc sống của bà con. Chỉ trong năm 2025, cả nước đã xảy ra 23 vụ chết người do súng tự chế gây ra — hầu hết là tai nạn trong gia đình." — Đại tá Mua A Chính, Phó Giám đốc Công an tỉnh Lai Châu.</blockquote>

<h2>5. Tiếp tục mở rộng đợt vận động</h2>
<p>Trên cơ sở thành công ban đầu, Công an tỉnh Lai Châu đã quyết định mở rộng đợt vận động ra toàn bộ <strong>8 huyện biên giới</strong>: Phong Thổ, Sìn Hồ, Mường Tè, Nậm Nhùn, Tân Uyên, Tam Đường, Than Uyên và TP. Lai Châu. Mục tiêu đến hết quý III/2026 sẽ thu hồi cơ bản toàn bộ vũ khí tự chế trong cộng đồng dân cư.</p>

<p>Người dân có vũ khí, vật liệu nổ, công cụ hỗ trợ trái phép có thể liên hệ trực tiếp Công an xã, phường, thị trấn nơi cư trú để được hướng dẫn giao nộp. Đường dây nóng Công an tỉnh Lai Châu: <strong>069.2389.113</strong>.</p>
HTML,
                'thumbnail' => '/images/posts/news-14.jpg',
                'published_at' => '2026-05-11 14:00:00',
                'author' => 'Công an tỉnh Lai Châu',
            ],

            // ====================================================================
            // BÀI 3 — HIẾN MÁU CSCĐ
            // ====================================================================
            [
                'category' => 'nguoi-tot-viec-tot',
                'title' => 'Lan toả nghĩa cử cao đẹp: Ngày hội hiến máu nhân đạo "Giọt hồng nghĩa tình – Vì cuộc sống bình yên" của Cảnh sát cơ động',
                'excerpt' => 'Hơn 500 cán bộ, chiến sĩ thuộc Bộ Tư lệnh Cảnh sát cơ động (K02) tham gia hiến máu, đóng góp gần 600 đơn vị máu cho ngân hàng máu phục vụ cấp cứu, điều trị bệnh nhân tại các bệnh viện trung ương và bệnh viện CAND.',
                'content' => <<<'HTML'
<p>Sáng 11/5/2026, tại trụ sở Bộ Tư lệnh Cảnh sát cơ động (số 47 Phạm Văn Đồng, Hà Nội), Ngày hội hiến máu tình nguyện "Giọt hồng nghĩa tình – Vì cuộc sống bình yên" đã được tổ chức trọng thể với sự tham gia của hơn <strong>500 cán bộ, chiến sĩ</strong> thuộc các đơn vị Cảnh sát cơ động.</p>

<h2>1. Quy mô và đối tác tổ chức</h2>
<p>Đây là chương trình thường niên do Bộ Tư lệnh Cảnh sát cơ động (K02) phối hợp với <strong>Viện Huyết học – Truyền máu Trung ương</strong> tổ chức, với mục tiêu góp phần giải quyết tình trạng thiếu máu phục vụ cấp cứu và điều trị bệnh nhân, đặc biệt là tại các bệnh viện trung ương trên địa bàn Hà Nội.</p>
<p>Đến tham dự và động viên có Trung tướng Phạm Quốc Hùng – Phó Tư lệnh Bộ Tư lệnh Cảnh sát cơ động; PGS.TS Trần Thị Anh Hồng – Phó Viện trưởng Viện Huyết học – Truyền máu Trung ương; đại diện Tổng cục Chính trị CAND và Đoàn Thanh niên Cộng sản Hồ Chí Minh CAND.</p>

<h2>2. Kết quả hiến máu</h2>
<p>Sau 4 giờ tổ chức (từ 7h30 đến 11h30), kết quả thu được rất khả quan:</p>
<ul>
    <li><strong>517 cán bộ, chiến sĩ</strong> đăng ký tham gia (vượt chỉ tiêu 17%)</li>
    <li><strong>492 người</strong> đủ điều kiện hiến máu sau khám sàng lọc</li>
    <li>Thu được <strong>596 đơn vị máu</strong> (trong đó 80% là túi 350ml, 20% là túi 250ml)</li>
    <li>Đặc biệt có <strong>23 chiến sĩ</strong> đã hiến máu trên 10 lần, được trao Kỷ niệm chương "Vì sự nghiệp nhân đạo"</li>
</ul>
<p>Toàn bộ số máu thu được sẽ được chuyển ngay đến Bệnh viện Bạch Mai, Việt Đức, K Trung ương, Bệnh viện 198 và 19-8 (bệnh viện CAND).</p>

<h2>3. Tinh thần phục vụ Nhân dân</h2>
<p>Trung tướng Phạm Quốc Hùng phát biểu khai mạc:</p>
<blockquote>"Mỗi giọt máu cho đi, một cuộc đời ở lại. Đây không chỉ là nghĩa cử nhân văn cao đẹp mà còn thể hiện tinh thần phục vụ Nhân dân vô điều kiện của người chiến sĩ Công an nhân dân. Truyền thống 'Vì Nhân dân phục vụ' của chúng ta không chỉ được thể hiện qua công tác bảo vệ an ninh, mà còn qua những hành động thiết thực, gần gũi như hôm nay."</blockquote>

<p>Trung uý <strong>Nguyễn Văn Đạt</strong>, Tiểu đoàn 1, Trung đoàn CSCĐ thủ đô — người hiến máu lần thứ 12 chia sẻ: <em>"Lần đầu tôi hiến máu năm 2018, khi còn là học viên Học viện CSND. Đến nay đã 12 lần, mỗi lần đều thấy hạnh phúc vì mình đã đóng góp được điều gì đó cho cộng đồng. Mỗi đơn vị máu có thể cứu được 3 người – tôi đã gián tiếp cứu sống 36 người. Đây là phần thưởng lớn nhất mà nghề Công an mang lại cho tôi."</em></p>

<h2>4. Hoạt động nhân đạo thường niên</h2>
<p>Trong giai đoạn 2021-2025, Bộ Tư lệnh CSCĐ đã tổ chức 15 đợt hiến máu, thu được <strong>hơn 7.800 đơn vị máu</strong>, đóng góp tích cực vào việc giải quyết tình trạng thiếu máu của ngành y tế. Bộ Tư lệnh K02 đã 3 lần được Trung ương Hội Chữ thập đỏ Việt Nam tặng Bằng khen.</p>

<h2>5. Người dân có thể tham gia hiến máu thế nào?</h2>
<p>Theo PGS.TS Trần Thị Anh Hồng, Việt Nam cần khoảng <strong>2,5 triệu đơn vị máu mỗi năm</strong> để đáp ứng nhu cầu cấp cứu và điều trị, nhưng hiện chỉ mới đáp ứng được khoảng 85%. Người dân có thể tham gia hiến máu tự nguyện tại Viện Huyết học – Truyền máu Trung ương (số 5 Phạm Văn Bạch, Cầu Giấy, Hà Nội), Trung tâm Truyền máu Chợ Rẫy (TP.HCM), các Trung tâm Huyết học 63 tỉnh thành, hoặc đăng ký lịch qua app "Hiến máu" và hotline <strong>0961.224.488</strong>.</p>
HTML,
                'thumbnail' => '/images/posts/news-15.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-11 11:00:00',
                'author' => 'Bộ Tư lệnh Cảnh sát cơ động (K02)',
            ],

            // ====================================================================
            // BÀI 4 — CẢNH BÁO LỪA ĐẢO TUYÊN QUANG
            // ====================================================================
            [
                'category' => 'canh-bao-lua-dao',
                'title' => 'Tuyên Quang cảnh báo thủ đoạn "nhờ chuyển tiền hộ" lừa đảo chiếm đoạt hàng tỷ đồng — Cẩm nang nhận diện và phòng tránh',
                'excerpt' => 'Cơ quan Công an tỉnh Tuyên Quang cảnh báo người dân về thủ đoạn lừa đảo mới: đối tượng giả là người quen, đồng nghiệp nhờ chuyển tiền hộ vào tài khoản "đối tác". Đã có 7 nạn nhân trình báo bị chiếm đoạt 850 triệu đồng chỉ trong 2 tuần.',
                'content' => <<<'HTML'
<p>Ngày 11/5/2026, Cơ quan Cảnh sát điều tra Công an tỉnh Tuyên Quang đã ra cảnh báo khẩn cấp về thủ đoạn lừa đảo "nhờ chuyển tiền hộ" đang gia tăng đáng báo động trên địa bàn. Chỉ trong 2 tuần đầu tháng 5/2026, đã có <strong>7 nạn nhân</strong> trình báo bị chiếm đoạt tổng cộng hơn <strong>850 triệu đồng</strong> bằng phương thức này.</p>

<h2>1. Cách thức lừa đảo tinh vi</h2>
<p>Qua điều tra ban đầu, lực lượng An ninh mạng Công an tỉnh Tuyên Quang xác định các đối tượng lừa đảo hoạt động theo quy trình bài bản, có sự phân công vai trò:</p>

<h3>Bước 1: Thu thập thông tin nạn nhân</h3>
<p>Đối tượng đánh cắp ảnh đại diện, thông tin cá nhân từ Facebook, Zalo của người dân — tập trung vào những người có quan hệ rộng (chủ doanh nghiệp, viên chức, người làm trong ngành tài chính).</p>

<h3>Bước 2: Tạo tài khoản giả mạo</h3>
<p>Đối tượng lập tài khoản Zalo/Facebook giả với:</p>
<ul>
    <li>Ảnh đại diện giống hệt người thật</li>
    <li>Tên đầy đủ giống hệt (chỉ thêm/bớt dấu chấm hoặc khoảng trắng)</li>
    <li>Profile có vài bài viết "cũ" để tạo độ tin cậy</li>
    <li>Thêm các bạn chung của nạn nhân để làm tăng tin tưởng</li>
</ul>

<h3>Bước 3: Tiếp cận và lừa đảo</h3>
<ol>
    <li>Mở đầu thân mật "Lâu rồi không gặp", "Còn nhớ tao không?"</li>
    <li>Kể chuyện đang ở nước ngoài hoặc đang trong cuộc họp quan trọng, không tiện chuyển khoản trực tiếp</li>
    <li>Nhờ "chuyển hộ 50-200 triệu vào tài khoản đối tác", hứa sẽ chuyển trả ngay</li>
    <li>Cung cấp số tài khoản đích (thường là tài khoản đã được mua/thuê người đứng tên)</li>
    <li>Nếu nạn nhân do dự, đối tượng gọi video qua app, nhưng cố tình "lag" hoặc cắt sớm</li>
    <li>Sau khi nhận được tiền → cắt liên lạc, xoá tài khoản</li>
</ol>

<h2>2. Các vụ điển hình tại Tuyên Quang</h2>
<ul>
    <li><strong>Vụ 1 (29/4/2026):</strong> Anh L.T.H (43 tuổi, TP. Tuyên Quang) bị mất 350 triệu khi "bạn cũ" nhờ chuyển hộ tiền hàng.</li>
    <li><strong>Vụ 2 (3/5/2026):</strong> Chị N.T.M (38 tuổi, huyện Yên Sơn) bị mất 180 triệu, đối tượng giả mạo em chồng đang ở Nhật Bản.</li>
    <li><strong>Vụ 3 (5/5/2026):</strong> Ông T.V.T (52 tuổi, huyện Sơn Dương) bị mất 120 triệu, đối tượng giả mạo bạn học cũ đại học.</li>
    <li>Các vụ còn lại từ 50-100 triệu đồng/vụ.</li>
</ul>
<p>Đáng chú ý, các vụ đều có điểm chung: đối tượng đều tự xưng đang ở nước ngoài (Nhật Bản, Hàn Quốc, Đài Loan) và "không tiện dùng banking quốc tế".</p>

<h2>3. Dấu hiệu nhận biết</h2>
<p>Trung tá Nguyễn Đình Cường, Đội trưởng Đội An ninh mạng Công an tỉnh Tuyên Quang lưu ý:</p>
<blockquote>"Tất cả các trường hợp đều có chung 4 dấu hiệu: <strong>(1)</strong> Tin nhắn từ tài khoản 'lạ' nhưng tên giống người quen; <strong>(2)</strong> Yêu cầu chuyển tiền gấp, có sức ép thời gian; <strong>(3)</strong> Số tài khoản nhận tiền không trùng tên người gửi; <strong>(4)</strong> Không gọi điện thoại trực tiếp được mà chỉ nhắn tin."</blockquote>

<h2>4. Khuyến cáo của cơ quan Công an</h2>
<ul>
    <li><strong>LUÔN gọi điện trực tiếp xác minh</strong> khi có yêu cầu chuyển tiền, kể cả từ người thân quen — gọi vào số đã lưu trong danh bạ, KHÔNG gọi vào số mới gửi qua tin nhắn.</li>
    <li><strong>Không chuyển tiền</strong> cho tài khoản không trùng tên người yêu cầu (ví dụ: bạn tên Nguyễn Văn A nhưng số tài khoản đề tên Trần Thị B).</li>
    <li><strong>Hỏi câu hỏi riêng tư</strong> chỉ người thật biết (ví dụ: "Lần cuối chúng mình gặp nhau ở đâu?")</li>
    <li>Cảnh giác với <strong>các yêu cầu gấp gáp</strong> — kẻ lừa đảo luôn tạo áp lực thời gian.</li>
    <li>Đăng ký <strong>tài khoản VNeID</strong> để tăng xác thực khi giao dịch.</li>
</ul>

<h2>5. Nếu đã chuyển tiền, làm gì ngay?</h2>
<p>Trong vòng <strong>30 phút đầu tiên</strong> sau khi chuyển nhầm:</p>
<ol>
    <li>Gọi ngay đường dây nóng ngân hàng yêu cầu <strong>tạm khoá giao dịch</strong> phía tài khoản nhận.</li>
    <li>Đến trụ sở Công an gần nhất trình báo và lập biên bản.</li>
    <li>Cung cấp đầy đủ chứng cứ: chụp màn hình tin nhắn, sao kê giao dịch, ảnh tài khoản đối tượng.</li>
    <li>Báo qua hotline An ninh mạng Bộ Công an: <strong>069.2348560</strong></li>
    <li>Gọi <strong>113</strong> nếu cần can thiệp khẩn cấp.</li>
</ol>
<p>Cơ quan Công an khẳng định sẽ phối hợp chặt chẽ với các ngân hàng và đơn vị nghiệp vụ để truy vết, thu hồi tài sản cho người dân nếu được trình báo sớm.</p>
HTML,
                'thumbnail' => '/images/posts/news-16.png',
                'is_hot' => true,
                'published_at' => '2026-05-11 16:30:00',
                'author' => 'Công an tỉnh Tuyên Quang',
            ],

            // ====================================================================
            // BÀI 5 — QUẢNG NINH KHỞI TỐ 3 LỪA ĐẢO
            // ====================================================================
            [
                'category' => 'phong-chong-toi-pham',
                'title' => 'Quảng Ninh: Khởi tố 3 đối tượng cầm đầu đường dây lừa đảo chiếm đoạt tài sản trên không gian mạng, gần 45 tỷ đồng',
                'excerpt' => 'Phòng An ninh mạng và Phòng chống tội phạm sử dụng công nghệ cao Công an tỉnh Quảng Ninh đã khởi tố bị can đối với 3 đối tượng cầm đầu đường dây lừa đảo qua hình thức "đầu tư chứng khoán quốc tế", chiếm đoạt 45 tỷ đồng từ 120 nạn nhân tại 18 tỉnh.',
                'content' => <<<'HTML'
<p>Ngày 9/5/2026, Cơ quan Cảnh sát điều tra Công an tỉnh Quảng Ninh đã tống đạt các quyết định khởi tố bị can, lệnh tạm giam đối với <strong>3 đối tượng</strong> cầm đầu một đường dây lừa đảo chiếm đoạt tài sản quy mô lớn trên không gian mạng. Bước đầu xác định nhóm này đã chiếm đoạt gần <strong>45 tỷ đồng</strong> từ ít nhất <strong>120 nạn nhân</strong> tại 18 tỉnh, thành phố trong cả nước.</p>

<h2>1. Các đối tượng bị khởi tố</h2>
<ul>
    <li><strong>Nguyễn V.T</strong> (32 tuổi, trú phường Bãi Cháy, TP. Hạ Long) — Cầm đầu, vai trò tổng chỉ huy</li>
    <li><strong>Lê T.H</strong> (28 tuổi, trú Bãi Cháy, TP. Hạ Long) — Quản trị hệ thống IT, lập trình các sàn giả</li>
    <li><strong>Phạm M.D</strong> (35 tuổi, trú TP. Cẩm Phả) — Phụ trách đội ngũ "chuyên gia tư vấn" dụ dỗ nạn nhân</li>
</ul>
<p>Cả 3 đối tượng bị khởi tố về tội "Lừa đảo chiếm đoạt tài sản" theo Điều 174 và "Sử dụng mạng máy tính, mạng viễn thông để thực hiện hành vi chiếm đoạt tài sản" theo Điều 290 Bộ luật Hình sự năm 2015 (sửa đổi 2017).</p>

<h2>2. Quá trình triệt phá</h2>
<p>Đại tá Lê Quang Hùng, Trưởng Phòng An ninh mạng và Phòng chống tội phạm sử dụng công nghệ cao Công an tỉnh Quảng Ninh cho biết, vụ án bắt đầu từ đơn trình báo của ông T.V.M (54 tuổi, TP. Hạ Long) vào cuối tháng 2/2026 — nạn nhân bị mất 2,8 tỷ đồng sau 3 tháng "đầu tư" trên một sàn forex giả mạo.</p>
<p>Sau hơn 2 tháng điều tra, lực lượng đã:</p>
<ul>
    <li>Truy vết, phân tích <strong>3 máy chủ đặt tại Hồng Kông và Singapore</strong> mà các đối tượng thuê để vận hành các sàn giả.</li>
    <li>Phối hợp với 14 ngân hàng để lần ra dòng tiền qua hơn <strong>200 tài khoản trung gian</strong>.</li>
    <li>Khám xét 5 địa điểm tại Quảng Ninh, Hà Nội, TP. HCM.</li>
    <li>Thu giữ tang vật trị giá lớn (xem mục 4).</li>
</ul>

<h2>3. Phương thức hoạt động của đường dây</h2>
<p>Theo điều tra, nhóm đã thiết lập <strong>3 sàn giao dịch chứng khoán/forex quốc tế giả mạo</strong>: "GoldenTrade Pro", "AsiaFX Premium", "SmartInvest VIP".</p>

<h3>Quy trình dụ dỗ nạn nhân</h3>
<ol>
    <li><strong>Quảng cáo trên Facebook, TikTok, YouTube:</strong> đăng hình ảnh cuộc sống xa hoa, lái xe sang, biệt thự — gắn caption "Tôi đã đổi đời nhờ đầu tư forex".</li>
    <li><strong>Tạo nhóm Telegram/Zalo</strong> "Cộng đồng nhà đầu tư VIP" có hàng nghìn thành viên (chủ yếu tài khoản ảo).</li>
    <li>"Chuyên gia" hướng dẫn nạn nhân tạo tài khoản trên sàn giả, nạp 5-10 triệu để "thử nghiệm".</li>
    <li>Hệ thống <strong>cho thắng liên tục</strong> ở các giao dịch đầu, lợi nhuận 15-30%/ngày.</li>
    <li>Sau 1-2 tuần, dụ dỗ nạn nhân nạp <strong>500 triệu – vài tỷ đồng</strong> để "đầu tư lớn".</li>
    <li>Khi nạn nhân muốn rút tiền: hệ thống báo "lỗi xác thực KYC", yêu cầu nạp thêm 30% giá trị tài khoản để "kích hoạt".</li>
    <li>Nạn nhân càng nạp, hệ thống càng "đóng băng" — đến khi cạn tiền, các đối tượng cắt liên lạc.</li>
</ol>

<h2>4. Tang vật thu giữ</h2>
<ul>
    <li><strong>2,8 tỷ đồng tiền mặt</strong></li>
    <li><strong>6 ô tô hạng sang</strong> trị giá hơn 35 tỷ đồng (Mercedes G63, Lexus LX600, Porsche Cayenne, BMW X7, Range Rover, Audi Q8)</li>
    <li>Hơn <strong>3kg vàng miếng SJC</strong> (tương đương ~6 tỷ đồng)</li>
    <li>Sổ đỏ <strong>4 căn nhà</strong> tại Hạ Long và Hà Nội (tổng giá trị ~40 tỷ đồng)</li>
    <li>15 máy tính chứa dữ liệu khách hàng</li>
    <li>Hơn 80 điện thoại các loại đang sử dụng để giao tiếp với nạn nhân</li>
</ul>
<p>Tổng giá trị tang vật ước tính trên <strong>85 tỷ đồng</strong> — đã được kê biên để phục vụ điều tra và thu hồi cho các bị hại.</p>

<h2>5. Khuyến cáo của cơ quan Công an</h2>
<blockquote>"Bộ Công an khẳng định <strong>CHƯA cấp phép cho bất kỳ sàn forex, sàn chứng khoán quốc tế nào</strong> hoạt động tại Việt Nam. Mọi sàn quảng cáo về 'đầu tư forex', 'binary option', 'tiền điện tử với lãi suất cam kết' đều có dấu hiệu lừa đảo. Đề nghị Nhân dân tuyệt đối cảnh giác, không tham gia." — Đại tá Lê Quang Hùng.</blockquote>

<p>Các dấu hiệu lừa đảo cần đặc biệt cảnh giác:</p>
<ul>
    <li>Cam kết lợi nhuận trên <strong>15%/năm</strong> (lãi suất ngân hàng cao nhất ~6-7%/năm)</li>
    <li>"Chuyên gia" trẻ tuổi nhưng "thành công sớm" với tài sản khủng</li>
    <li>Mời gọi qua Telegram, Zalo "nhóm VIP"</li>
    <li>Yêu cầu nạp thêm tiền để "rút" lợi nhuận</li>
    <li>Sàn không có giấy phép của Uỷ ban Chứng khoán Nhà nước Việt Nam</li>
</ul>

<h2>6. Trình báo và đầu mối hỗ trợ</h2>
<p>Người dân nghi ngờ là nạn nhân hoặc có thông tin về đường dây này, vui lòng liên hệ:</p>
<ul>
    <li>Phòng An ninh mạng Công an tỉnh Quảng Ninh: <strong>0203.382.0113</strong></li>
    <li>Cục An ninh mạng (A05) Bộ Công an: <strong>069.2348560</strong></li>
    <li>Đường dây nóng 113 (toàn quốc)</li>
    <li>Email: <code>bandoc@mps.gov.vn</code></li>
</ul>
HTML,
                'thumbnail' => '/images/posts/news-17.png',
                'is_featured' => true, 'is_hot' => true,
                'published_at' => '2026-05-09 19:00:00',
                'author' => 'Công an tỉnh Quảng Ninh',
            ],

            // ====================================================================
            // BÀI 6 — THỨ TRƯỞNG LONG KIỂM TRA TRƯỜNG PA TẦN
            // ====================================================================
            [
                'category' => 'hoat-dong-bo-cong-an',
                'title' => 'Thượng tướng Nguyễn Văn Long kiểm tra tiến độ xây dựng Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần — Công trình 85 tỷ đồng phục vụ học sinh vùng cao Lai Châu',
                'excerpt' => 'Sáng 9/5/2026, Đoàn công tác Bộ Công an do Thượng tướng Nguyễn Văn Long, Thứ trưởng dẫn đầu đã đến kiểm tra tiến độ xây dựng Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần, huyện Sìn Hồ, tỉnh Lai Châu — công trình do Bộ Công an hỗ trợ xây dựng.',
                'content' => <<<'HTML'
<p>Sáng 9/5/2026, Đoàn công tác Bộ Công an do Thượng tướng <strong>Nguyễn Văn Long</strong>, Uỷ viên Trung ương Đảng, Uỷ viên Ban Thường vụ Đảng uỷ Công an Trung ương, Thứ trưởng Bộ Công an dẫn đầu đã đến kiểm tra tiến độ xây dựng <strong>Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần</strong>, xã Pa Tần, huyện Sìn Hồ, tỉnh Lai Châu.</p>
<p>Cùng đi có Trung tướng Phạm Văn Sỹ — Cục trưởng Cục Công tác Đảng và Công tác chính trị; lãnh đạo Cục Hậu cần; đại diện Tỉnh uỷ, UBND tỉnh Lai Châu; lãnh đạo Công an tỉnh Lai Châu và Sở Giáo dục và Đào tạo tỉnh.</p>

<h2>1. Quy mô và mục tiêu của công trình</h2>
<p>Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần được khởi công ngày 15/8/2025, do Bộ Công an hỗ trợ kinh phí xây dựng <strong>gần 85 tỷ đồng</strong> từ nguồn xã hội hoá và ngân sách phối hợp. Đây là một trong 12 công trình giáo dục thuộc Chương trình "Bộ Công an đồng hành cùng vùng cao" giai đoạn 2021-2026.</p>

<h3>Quy mô đầu tư</h3>
<ul>
    <li><strong>Diện tích:</strong> 4,2 hecta tại trung tâm xã Pa Tần</li>
    <li><strong>Quy mô:</strong> 24 lớp học (12 lớp tiểu học + 8 lớp THCS + 4 lớp THPT)</li>
    <li><strong>Sức chứa:</strong> 600 học sinh nội trú</li>
    <li><strong>Cấu trúc:</strong> 1 nhà học 3 tầng, 2 khu ký túc xá 4 tầng (nam/nữ), 1 nhà ăn 800 chỗ, 1 sân thể thao đa năng, 1 sân vận động 7.000m²</li>
    <li><strong>Trang thiết bị:</strong> 8 phòng thí nghiệm, 2 phòng máy tính (60 máy), thư viện 5.000 đầu sách</li>
</ul>

<h2>2. Tiến độ thi công hiện tại</h2>
<p>Sau 9 tháng thi công, đến nay công trình đã hoàn thành <strong>65% khối lượng</strong>:</p>
<ul>
    <li>✅ Nhà học chính: hoàn thành phần thô, đang trát tường, lắp cửa (đạt 80%)</li>
    <li>✅ Khu ký túc xá nam: hoàn thành phần thô (đạt 75%)</li>
    <li>🔄 Khu ký túc xá nữ: đang đổ sàn tầng 3 (đạt 55%)</li>
    <li>🔄 Nhà ăn: đang xây tường (đạt 45%)</li>
    <li>🔄 Sân thể thao: đang san nền (đạt 30%)</li>
    <li>⏳ Hệ thống cấp thoát nước, điện: dự kiến hoàn thành trong tháng 7-8/2026</li>
</ul>

<h2>3. Chỉ đạo của Thứ trưởng</h2>
<p>Sau khi nghe báo cáo, Thứ trưởng Nguyễn Văn Long đã trực tiếp đi kiểm tra từng hạng mục công trình, kiểm tra chất lượng bê tông, gạch xây và các vật liệu khác.</p>
<blockquote>"Đây là công trình mang ý nghĩa nhân văn sâu sắc — không chỉ là một ngôi trường mà còn là biểu tượng cam kết của Bộ Công an với đồng bào các dân tộc thiểu số vùng biên giới. Tôi yêu cầu đơn vị thi công <strong>tuyệt đối đảm bảo chất lượng</strong>, không vì áp lực tiến độ mà bớt xén. Mỗi đứa trẻ học ở đây phải được học trong môi trường an toàn, hiện đại, đầy đủ tiện nghi nhất." — Thượng tướng Nguyễn Văn Long.</blockquote>

<p>Thứ trưởng đặt ra 5 yêu cầu cụ thể:</p>
<ol>
    <li><strong>Đảm bảo chất lượng:</strong> tuân thủ nghiêm tiêu chuẩn xây dựng, kiểm tra vật liệu đầu vào.</li>
    <li><strong>Đảm bảo tiến độ:</strong> phấn đấu khánh thành vào ngày 5/9/2026 (khai giảng năm học mới).</li>
    <li><strong>Đảm bảo an toàn lao động:</strong> không để xảy ra tai nạn lao động.</li>
    <li><strong>Phối hợp địa phương:</strong> Công an tỉnh Lai Châu hỗ trợ đảm bảo an ninh khu vực công trường.</li>
    <li><strong>Chuẩn bị nhân lực giáo viên:</strong> Sở GD&ĐT chuẩn bị 45 giáo viên đảm bảo chất lượng giảng dạy.</li>
</ol>

<h2>4. Ý nghĩa với đồng bào vùng cao</h2>
<p>Xã Pa Tần là xã đặc biệt khó khăn, có 95% dân số là đồng bào dân tộc Mông, Dao, Hà Nhì. Trước đây, học sinh phải đi 25-40km đến trường ở trung tâm huyện Sìn Hồ — nhiều em phải nghỉ học vì khoảng cách quá xa.</p>

<p>Em <strong>Lò Văn Páo</strong>, học sinh lớp 7, dân tộc Mông, hiện đang học tại trường tạm với điều kiện thiếu thốn, chia sẻ: <em>"Em rất vui khi sắp có trường mới to đẹp ngay tại xã. Em sẽ không phải ở nhờ nhà người quen ở thị trấn, không phải xa bố mẹ. Em hứa sẽ học thật giỏi để không phụ lòng các chú công an."</em></p>

<p>Ông <strong>Mua A Sáng</strong>, Bí thư Đảng uỷ xã Pa Tần xúc động: <em>"Bà con dân tộc chúng tôi rất biết ơn các đồng chí Công an. Nhiều năm qua, đường được trải nhựa, có điện lưới, có sóng điện thoại — đều nhờ Bộ Công an và Chính phủ hỗ trợ. Nay có thêm ngôi trường này, con em chúng tôi sẽ được học hành tử tế, sẽ có tương lai sáng lạn hơn."</em></p>

<h2>5. Chương trình "Bộ Công an đồng hành cùng vùng cao"</h2>
<p>Tính đến tháng 5/2026, Chương trình đã hỗ trợ xây dựng/nâng cấp:</p>
<ul>
    <li><strong>12 trường học</strong> tại Lai Châu, Sơn La, Điện Biên, Cao Bằng, Hà Giang, Quảng Trị, Đắk Lắk, Đắk Nông, Kon Tum, Gia Lai, Lâm Đồng, Bình Phước</li>
    <li><strong>8 trạm y tế xã</strong></li>
    <li><strong>45km đường liên thôn</strong> bằng bê tông</li>
    <li><strong>18 cây cầu</strong> bê tông vĩnh cửu</li>
    <li>Tổng kinh phí huy động <strong>hơn 850 tỷ đồng</strong></li>
</ul>
<p>Chương trình sẽ tiếp tục được triển khai trong giai đoạn 2026-2031 với mục tiêu hỗ trợ thêm 20 trường học, 15 trạm y tế và các hạng mục hạ tầng thiết yếu tại các xã đặc biệt khó khăn.</p>
HTML,
                'thumbnail' => '/images/posts/news-18.jpg',
                'is_featured' => true,
                'published_at' => '2026-05-09 16:00:00',
                'author' => 'Cổng TTĐT Bộ Công an',
            ],

            // ====================================================================
            // BÀI 7 — HÀ NỘI CỨU NGƯỜI CẦU NHẬT TÂN
            // ====================================================================
            [
                'category' => 'nguoi-tot-viec-tot',
                'title' => 'Hà Nội: Lực lượng Công an kịp thời cứu nam thanh niên có ý định tự tử trên cầu Nhật Tân — Câu chuyện 40 phút thuyết phục cứu sống một sinh mệnh',
                'excerpt' => 'Khoảng 22h15 ngày 8/5/2026, Tổ tuần tra Đội Cảnh sát hình sự Công an quận Tây Hồ phối hợp Công an phường Phú Thượng đã kịp thời can thiệp, cứu được một nam thanh niên 23 tuổi đang có ý định nhảy cầu Nhật Tân sau gần 40 phút thuyết phục.',
                'content' => <<<'HTML'
<p>Vào hồi 22h15 ngày 8/5/2026, Đội Cảnh sát hình sự Công an quận Tây Hồ phối hợp Công an phường Phú Thượng (Hà Nội) nhận được tin báo từ người dân về một nam thanh niên đứng trên thành cầu Nhật Tân (đoạn giữa cầu, hướng đi quận Đông Anh) có biểu hiện bất thường, có khả năng tự tử.</p>

<h2>1. Diễn biến vụ việc</h2>
<p>Ngay khi nhận tin báo, Đại uý <strong>Nguyễn Văn Thành</strong>, Đội Cảnh sát hình sự cùng Trung uý <strong>Phạm Anh Quân</strong>, Công an phường Phú Thượng và lực lượng tuần tra giao thông đã có mặt tại hiện trường sau 7 phút di chuyển.</p>
<p>Tại hiện trường, nam thanh niên N.V.M (23 tuổi, sinh viên năm cuối một trường đại học tại Hà Nội) đang đứng trên thành cầu, một chân đã đặt ra ngoài lan can, tâm trạng kích động. Khi nhìn thấy lực lượng Công an, M càng hoảng loạn và yêu cầu "không ai được lại gần".</p>

<h2>2. Quá trình thuyết phục</h2>
<p>Nhận thấy tình huống nguy hiểm, Đại uý Nguyễn Văn Thành — người từng được đào tạo về tâm lý học khủng hoảng tại Học viện CSND — đã quyết định trực tiếp tiếp cận thuyết phục.</p>
<blockquote>"Tôi để vũ khí lại cho đồng đội, gỡ áo phản quang, tiếp cận chậm rãi và giữ khoảng cách 3 mét. Việc đầu tiên là làm cho bạn ấy bình tĩnh, không cảm thấy bị uy hiếp. Tôi giới thiệu mình là 'anh Thành, có thể anh nghe em chia sẻ một chút được không?'. Suốt 40 phút, tôi không hỏi tại sao bạn ấy lên đây, chỉ kể chuyện của mình, chia sẻ về những lúc tôi cũng từng khó khăn..." — Đại uý Nguyễn Văn Thành.</blockquote>

<h3>Các giai đoạn thuyết phục</h3>
<ol>
    <li><strong>Phút 0-10:</strong> Đại uý Thành lắng nghe M nói về những áp lực: thi cuối kỳ trượt, gia đình kỳ vọng lớn, bố mẹ đầu tư rất nhiều, cảm thấy có lỗi.</li>
    <li><strong>Phút 10-20:</strong> Đại uý kể về chính bản thân — từng là một học viên cảnh sát suýt bị đuổi học vì thi rớt môn năm 2 — và đã vượt qua thế nào.</li>
    <li><strong>Phút 20-30:</strong> Khuyến khích M nghĩ về mẹ — mẹ đã sinh ra mình, nuôi dạy 23 năm, sẽ đau đớn như thế nào nếu mất con. M bắt đầu khóc.</li>
    <li><strong>Phút 30-40:</strong> Đại uý đề nghị "anh em mình ngồi xuống thành cầu, không đứng nữa, có gì cùng giải quyết". M đồng ý ngồi xuống. Sau 2 phút, lực lượng đã nhẹ nhàng đưa được M qua hàng rào bảo vệ về phía an toàn.</li>
</ol>
<p>Toàn bộ quá trình diễn ra trong gần <strong>40 phút</strong>, với sự phối hợp căng thẳng của 12 cán bộ chiến sĩ giữ trật tự giao thông, ngăn người tò mò tiếp cận, đảm bảo không gian yên tĩnh cho cuộc thuyết phục.</p>

<h2>3. Hỗ trợ tâm lý sau sự việc</h2>
<p>Sau khi đưa M về trụ sở Công an phường Phú Thượng, lực lượng đã cho M uống nước ấm, ăn mì tôm (vì M đã không ăn cả ngày); liên hệ với phụ huynh tại quê (Thanh Hoá); mời chuyên gia tâm lý từ Bệnh viện Tâm thần Hà Nội đến hỗ trợ; trao đổi với nhà trường về tình hình M.</p>
<p>Khoảng 4h sáng 9/5, bố mẹ M đã đến Hà Nội. Trong cuộc gặp đầy nước mắt, bố M — một nông dân — đã ôm con và xin lỗi vì "đặt áp lực quá lớn". M cũng đã hứa sẽ điều trị tâm lý và tiếp tục học tập.</p>

<h2>4. Lời chia sẻ của Đại uý Nguyễn Văn Thành</h2>
<blockquote>"Đây không phải lần đầu tôi gặp tình huống tương tự — đã có 4 lần trong sự nghiệp. Mỗi lần đều là một câu chuyện khác nhau, nhưng có chung một điều: bạn trẻ nào đứng ở đó cũng đang cô đơn, cảm thấy không ai hiểu mình. Lực lượng Công an không chỉ làm nhiệm vụ giữ gìn an ninh trật tự — chúng tôi còn là người lắng nghe, là chỗ dựa cho bất kỳ ai trong khoảnh khắc tăm tối nhất của cuộc đời." — Đại uý Nguyễn Văn Thành.</blockquote>

<h2>5. Khuyến cáo về sức khoẻ tâm thần</h2>
<p>Theo PGS.TS Nguyễn Văn Tuấn, Phó Giám đốc Bệnh viện Tâm thần Hà Nội, mỗi năm Việt Nam có khoảng <strong>40.000 ca tự tử</strong>, trong đó hơn 60% là người trẻ dưới 35 tuổi. Áp lực học tập, công việc, mối quan hệ xã hội là những nguyên nhân chính.</p>

<h3>Dấu hiệu cần chú ý ở người thân</h3>
<ul>
    <li>Thay đổi tâm trạng đột ngột, ít nói chuyện</li>
    <li>Mất ngủ kéo dài, mệt mỏi</li>
    <li>Nói về cái chết, "không còn ai cần đến mình"</li>
    <li>Cho đi đồ vật yêu thích, viết "lời cuối"</li>
    <li>Cô lập bản thân khỏi bạn bè, gia đình</li>
</ul>

<h3>Đường dây nóng hỗ trợ tâm lý 24/7</h3>
<ul>
    <li><strong>1900.633.733</strong> — Trung tâm Tâm lý học ứng dụng (Hà Nội)</li>
    <li><strong>1900.292.196</strong> — Đường dây nóng phòng chống tự tử (toàn quốc)</li>
    <li><strong>113</strong> — Khẩn cấp Công an</li>
    <li><strong>115</strong> — Cấp cứu y tế</li>
</ul>
<p>Khi gặp người có ý định tự tử trên cầu, trên cao, vui lòng <strong>không tiếp cận một mình</strong>, gọi ngay 113 và giữ khoảng cách an toàn cho đến khi lực lượng chuyên nghiệp đến.</p>
HTML,
                'thumbnail' => '/images/posts/news-19.png',
                'published_at' => '2026-05-09 08:00:00',
                'author' => 'Công an thành phố Hà Nội',
            ],

            // ====================================================================
            // BÀI 8 — VNeID 2.0
            // ====================================================================
            [
                'category' => 'cai-cach-hanh-chinh',
                'title' => 'VNeID 2.0: Tích hợp 47 dịch vụ công, đạt mốc 55 triệu tài khoản kích hoạt — Cổng vào thế giới số của công dân Việt Nam',
                'excerpt' => 'Ứng dụng VNeID phiên bản 2.0 chính thức ra mắt với 47 dịch vụ công tích hợp, đạt 55 triệu tài khoản định danh điện tử kích hoạt tính đến ngày 10/5/2026. Đây là nền tảng cốt lõi của Đề án 06 về phát triển ứng dụng dữ liệu dân cư quốc gia.',
                'content' => <<<'HTML'
<p>Theo thông tin từ Cục Cảnh sát quản lý hành chính về trật tự xã hội (C06) — Bộ Công an, tính đến hết ngày 10/5/2026, ứng dụng <strong>VNeID</strong> đã có hơn <strong>55 triệu tài khoản</strong> định danh điện tử được kích hoạt, đạt mức độ phổ cập cao trong dân cư trưởng thành. Đặc biệt, phiên bản VNeID 2.0 vừa được phát hành đầu tháng 5 với nhiều cải tiến đột phá.</p>

<h2>1. Bước phát triển mạnh mẽ của VNeID</h2>
<p>VNeID được Bộ Công an triển khai từ tháng 6/2022 trong khuôn khổ Đề án 06 về phát triển ứng dụng dữ liệu về dân cư, định danh và xác thực điện tử phục vụ chuyển đổi số quốc gia giai đoạn 2022-2025.</p>

<h3>Cột mốc quan trọng</h3>
<ul>
    <li><strong>30/9/2022:</strong> Phát hành phiên bản đầu tiên</li>
    <li><strong>2023:</strong> Đạt 10 triệu tài khoản</li>
    <li><strong>Cuối 2024:</strong> Đạt 30 triệu tài khoản</li>
    <li><strong>Tháng 10/2025:</strong> Đạt 50 triệu tài khoản — vượt mục tiêu Đề án 06</li>
    <li><strong>10/5/2026:</strong> Đạt 55 triệu tài khoản, ra mắt phiên bản 2.0</li>
</ul>

<h2>2. VNeID 2.0 có gì mới?</h2>
<h3>Giao diện hoàn toàn mới</h3>
<p>Phiên bản 2.0 được thiết kế lại theo nguyên tắc "User-first" với giao diện trực quan, ít chữ — dùng icon dễ hiểu; hỗ trợ chế độ Tối (Dark mode); phiên bản dành cho người cao tuổi với chữ to, icon lớn; hỗ trợ giọng đọc tiếng Việt cho người khiếm thị; Trợ lý ảo "Trợ Lý Số" hỗ trợ 24/7.</p>

<h3>47 dịch vụ công tích hợp đầy đủ</h3>
<p>So với 32 dịch vụ ở phiên bản trước, VNeID 2.0 đã tích hợp thêm 15 dịch vụ mới, chia theo lĩnh vực:</p>

<h4>Lĩnh vực Cư trú – Căn cước</h4>
<ul>
    <li>Đăng ký thường trú, tạm trú trực tuyến (5 phút)</li>
    <li>Khai báo lưu trú</li>
    <li>Cấp, đổi căn cước công dân</li>
    <li>Tra cứu thông tin cá nhân</li>
</ul>

<h4>Lĩnh vực Giao thông</h4>
<ul>
    <li>Tra cứu phạt nguội</li>
    <li>Đóng phạt vi phạm giao thông trực tuyến</li>
    <li>Cấp đổi giấy phép lái xe</li>
    <li>Đăng ký xe ô tô, mô tô (mức độ 4)</li>
    <li>Tra cứu thông tin phương tiện</li>
</ul>

<h4>Lĩnh vực Y tế</h4>
<ul>
    <li>BHYT điện tử (thay thế thẻ giấy)</li>
    <li>Đăng ký khám chữa bệnh</li>
    <li>Tra cứu lịch sử khám bệnh</li>
    <li>Sổ tiêm chủng điện tử</li>
</ul>

<h4>Lĩnh vực Tài chính</h4>
<ul>
    <li>Đăng nhập ngân hàng số (Mobile Banking) qua VNeID</li>
    <li>Xác thực giao dịch lớn (>10 triệu)</li>
    <li>Ví điện tử thanh toán dịch vụ công</li>
    <li>Tra cứu thuế cá nhân</li>
</ul>

<h2>3. Tích hợp ví điện tử và thanh toán</h2>
<p>Đây là tính năng được mong đợi nhất ở VNeID 2.0:</p>
<ul>
    <li>Tích hợp với <strong>NAPAS</strong> để thanh toán mọi dịch vụ công</li>
    <li>Liên kết với <strong>15 ngân hàng lớn</strong>: Vietcombank, BIDV, VietinBank, Agribank, Techcombank, MB, ACB, VPBank, TPBank, Sacombank, OCB, HDBank, MSB, SeABank, LPBank</li>
    <li>Phí giao dịch <strong>0 đồng</strong> cho các giao dịch dịch vụ công</li>
    <li>Hạn mức giao dịch lên đến 100 triệu/ngày sau xác thực sinh trắc học</li>
</ul>

<h2>4. Bảo mật và quyền riêng tư</h2>
<p>Đại tá Vũ Văn Tấn, Phó Cục trưởng Cục C06 cho biết:</p>
<blockquote>"VNeID 2.0 áp dụng các tiêu chuẩn bảo mật cao nhất hiện nay: mã hoá đầu cuối, xác thực đa lớp (vân tay/khuôn mặt + mã PIN + OTP), khoá tài khoản tự động sau 5 lần nhập sai. Toàn bộ dữ liệu công dân được lưu trữ tại Trung tâm Dữ liệu quốc gia thuộc Bộ Công an, không chia sẻ với bên thứ ba ngoài quy định pháp luật." — Đại tá Vũ Văn Tấn.</blockquote>

<h3>Quyền của công dân</h3>
<ul>
    <li>Quyền truy cập, xem dữ liệu cá nhân của mình bất cứ lúc nào</li>
    <li>Quyền yêu cầu chỉnh sửa thông tin sai sót</li>
    <li>Quyền biết ai đã truy cập dữ liệu của mình (audit log)</li>
    <li>Quyền yêu cầu tạm khoá tài khoản khi mất điện thoại</li>
</ul>

<h2>5. Hướng dẫn nâng cấp lên VNeID 2.0</h2>
<ol>
    <li>Mở app VNeID hiện tại</li>
    <li>Vào "Cài đặt" → "Cập nhật ứng dụng"</li>
    <li>Tải bản mới từ App Store (iOS) hoặc Google Play (Android)</li>
    <li>Đăng nhập lại bằng tài khoản cũ (không cần đăng ký mới)</li>
    <li>Dữ liệu cá nhân được giữ nguyên</li>
</ol>

<h2>6. Đăng ký mới cho người chưa có VNeID</h2>
<h3>Cách 1: Tự đăng ký trên điện thoại (mức độ 1)</h3>
<ol>
    <li>Tải app VNeID từ App Store / Google Play</li>
    <li>Nhập số CCCD/CMND và số điện thoại</li>
    <li>Chụp ảnh chân dung và CCCD</li>
    <li>Xác thực qua SMS</li>
    <li>Tài khoản mức 1 — sử dụng được các dịch vụ cơ bản</li>
</ol>

<h3>Cách 2: Đến Công an xã/phường (mức độ 2)</h3>
<ol>
    <li>Mang CCCD đến Công an cấp xã nơi cư trú</li>
    <li>Cán bộ thu nhận sinh trắc học (vân tay, ảnh mặt)</li>
    <li>Sau 1-3 ngày làm việc, nhận thông báo kích hoạt qua tin nhắn</li>
    <li>Đăng nhập app và xác thực — tài khoản mức 2 dùng được mọi dịch vụ</li>
</ol>

<h2>7. Hỗ trợ kỹ thuật</h2>
<p>Trường hợp gặp vướng mắc khi sử dụng VNeID, người dân có thể liên hệ:</p>
<ul>
    <li><strong>Hotline:</strong> 1900.0368 (miễn phí, 24/7)</li>
    <li><strong>Email:</strong> hotro@vneid.gov.vn</li>
    <li><strong>Website:</strong> <code>https://vneid.gov.vn</code></li>
    <li>Công an xã/phường nơi cư trú</li>
    <li>Trợ lý ảo "Trợ Lý Số" ngay trong app</li>
</ul>
HTML,
                'thumbnail' => '/images/posts/news-20.jpg',
                'is_featured' => true, 'is_hot' => true,
                'published_at' => '2026-05-10 09:00:00',
                'author' => 'Cục Cảnh sát QLHC về TTXH (C06)',
            ],
        ];

        foreach ($posts as $i => $data) {
            $catId = $cat($data['category']);
            if (! $catId) continue;
            $slug = Str::slug($data['title']) . '-' . ($i + 100);

            Post::updateOrCreate(['slug' => $slug], [
                'category_id' => $catId,
                'title' => $data['title'],
                'slug' => $slug,
                'thumbnail' => $data['thumbnail'] ?? null,
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'author' => $data['author'] ?? 'Cổng TTĐT Bộ Công an',
                'is_featured' => $data['is_featured'] ?? false,
                'is_hot' => $data['is_hot'] ?? false,
                'views' => random_int(2000, 50000),
                'published_at' => Carbon::parse($data['published_at']),
            ]);
        }
    }
}
