-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 02, 2026 at 02:54 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bocongan`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `description`, `image`, `cta_text`, `cta_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Vì An ninh Tổ quốc · Vì cuộc sống Bình yên của Nhân dân', 'CÔNG AN NHÂN DÂN VIỆT NAM', 'Lực lượng vũ trang trọng yếu của Đảng, Nhà nước và Nhân dân, kiên quyết, kiên trì bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.', '/images/banners/hanoi-night.jpg', 'Tìm hiểu thêm', '/gioi-thieu', 1, 1, '2026-05-10 03:10:35', '2026-05-10 04:42:29'),
(2, 'Đẩy mạnh chuyển đổi số · Phục vụ Nhân dân tốt hơn', 'DỊCH VỤ CÔNG TRỰC TUYẾN', 'Triển khai Đề án 06 - Định danh điện tử VNeID, đơn giản hoá thủ tục hành chính, kiến tạo công dân số.', '/images/banners/saigon-sunset.jpg', 'Cổng dịch vụ công', 'https://dichvucong.bocongan.gov.vn', 2, 1, '2026-05-10 03:10:35', '2026-05-10 04:42:29'),
(3, 'Chủ động phòng ngừa · Quyết liệt đấu tranh', 'PHÒNG, CHỐNG TỘI PHẠM', 'Triển khai đồng bộ các biện pháp phòng ngừa, kéo giảm các loại tội phạm, bảo đảm cuộc sống bình yên cho Nhân dân.', '/images/banners/halong-bay.jpg', 'Tin an ninh trật tự', '/tin-tuc', 3, 1, '2026-05-10 03:10:35', '2026-05-10 04:42:29');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('bo-cong-an-viet-nam-cache-global_settings_v2', 'a:11:{s:9:\"site_name\";s:24:\"Bộ Công an Việt Nam\";s:15:\"site_short_name\";s:3:\"BCA\";s:11:\"site_slogan\";s:71:\"Vì An ninh Tổ quốc - Vì cuộc sống bình yên của Nhân dân\";s:7:\"address\";s:46:\"44 Yết Kiêu, phường Cửa Nam, Hà Nội\";s:11:\"address_alt\";s:25:\"96 Nguyễn Du, Hà Nội\";s:5:\"email\";s:17:\"bandoc@mps.gov.vn\";s:12:\"website_main\";s:23:\"https://bocongan.gov.vn\";s:11:\"website_alt\";s:18:\"https://mps.gov.vn\";s:10:\"website_en\";s:26:\"https://en.bocongan.gov.vn\";s:12:\"hotline_main\";s:11:\"069.2342593\";s:9:\"copyright\";s:75:\"© 2026 Bộ Công an nước Cộng hoà Xã hội Chủ nghĩa Việt Nam\";}', 1778852773),
('bo-cong-an-viet-nam-cache-visit_summary_v2', 'a:5:{s:5:\"today\";i:1;s:4:\"week\";i:351;s:5:\"month\";i:374;s:5:\"total\";i:374;s:6:\"online\";i:1;}', 1778852773);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `color`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Hoạt động của Bộ Công an', 'hoat-dong-bo-cong-an', 'building-shield', '#dc2626', 'Tin tức về các hoạt động chỉ đạo, điều hành và sự kiện của Bộ Công an.', 1, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(2, 'Chỉ đạo điều hành', 'chi-dao-dieu-hanh', 'gavel', '#1d4ed8', 'Văn bản chỉ đạo, điều hành của lãnh đạo Bộ Công an.', 2, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(3, 'An ninh trật tự', 'an-ninh-trat-tu', 'shield-halved', '#059669', 'Tình hình an ninh, trật tự an toàn xã hội trên cả nước.', 3, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(4, 'Phòng chống tội phạm', 'phong-chong-toi-pham', 'handcuffs', '#b91c1c', 'Công tác phòng ngừa, đấu tranh, trấn áp các loại tội phạm.', 4, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(5, 'Cải cách hành chính', 'cai-cach-hanh-chinh', 'clipboard-list', '#7c3aed', 'Thông tin về cải cách thủ tục hành chính, dịch vụ công.', 5, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(6, 'Thông tin đối ngoại', 'thong-tin-doi-ngoai', 'globe', '#0891b2', 'Hợp tác quốc tế, đối ngoại trong lĩnh vực an ninh.', 6, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(7, 'Người tốt việc tốt', 'nguoi-tot-viec-tot', 'medal', '#ca8a04', 'Gương điển hình tiên tiến, người tốt việc tốt trong lực lượng Công an nhân dân.', 7, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(8, 'Văn bản pháp luật', 'van-ban-phap-luat', 'scroll', '#475569', 'Cập nhật văn bản pháp luật mới có liên quan.', 8, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35', NULL),
(9, 'Cảnh báo lừa đảo', 'canh-bao-lua-dao', 'triangle-exclamation', '#dc2626', 'Cảnh báo các thủ đoạn lừa đảo phổ biến và hướng dẫn cách phòng tránh.', 9, 1, '2026-05-10 05:43:55', '2026-05-10 05:43:55', NULL),
(10, 'Hướng dẫn phòng chống tội phạm', 'huong-dan-phong-chong', 'shield-virus', '#0891b2', 'Cẩm nang phòng chống các loại tội phạm cho người dân.', 10, 1, '2026-05-10 05:43:55', '2026-05-10 05:43:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `crime_reports`
--

CREATE TABLE `crime_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `case_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'khac',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `happened_at` datetime DEFAULT NULL,
  `reporter_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anonymous` tinyint(1) NOT NULL DEFAULT '0',
  `attachments` json DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'moi',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `short_name`, `icon`, `description`, `website`, `phone`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Cục An ninh chính trị nội bộ', 'A03', 'shield-halved', NULL, NULL, NULL, 1, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(2, 'Cục An ninh đối ngoại', 'A01', 'globe', NULL, NULL, NULL, 2, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(3, 'Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao', 'A05', 'network-wired', NULL, NULL, NULL, 3, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(4, 'Cục An ninh nội địa', 'A02', 'shield', NULL, NULL, NULL, 4, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(5, 'Cục An ninh kinh tế', 'A04', 'building-columns', NULL, NULL, NULL, 5, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(6, 'Cục Cảnh sát điều tra tội phạm về trật tự xã hội', 'C02', 'magnifying-glass', NULL, NULL, NULL, 6, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(7, 'Cục Cảnh sát điều tra tội phạm về tham nhũng, kinh tế, buôn lậu', 'C03', 'briefcase', NULL, NULL, NULL, 7, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(8, 'Cục Cảnh sát điều tra tội phạm về ma túy', 'C04', 'capsules', NULL, NULL, NULL, 8, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(9, 'Cục Cảnh sát giao thông', 'C08', 'traffic-light', NULL, NULL, NULL, 9, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(10, 'Cục Cảnh sát phòng cháy, chữa cháy và cứu nạn, cứu hộ', 'C07', 'fire-extinguisher', NULL, NULL, NULL, 10, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(11, 'Cục Cảnh sát quản lý hành chính về trật tự xã hội', 'C06', 'id-card', NULL, NULL, NULL, 11, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(12, 'Cục Cảnh sát quản lý trại giam, cơ sở giáo dục bắt buộc', 'C10', 'building-lock', NULL, NULL, NULL, 12, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(13, 'Cục Quản lý xuất nhập cảnh', 'A08', 'passport', NULL, NULL, NULL, 13, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(14, 'Cục Đối ngoại', 'V01', 'handshake', NULL, NULL, NULL, 14, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(15, 'Cục Pháp chế và cải cách hành chính, tư pháp', 'V03', 'gavel', NULL, NULL, NULL, 15, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(16, 'Cục Tổ chức cán bộ', 'X01', 'users-gear', NULL, NULL, NULL, 16, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `issuer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_date` date DEFAULT NULL,
  `effective_date` date DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hieu_luc',
  `field` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `downloads` bigint UNSIGNED NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `number`, `type`, `title`, `summary`, `issuer`, `issued_date`, `effective_date`, `status`, `field`, `file_url`, `downloads`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, '02/2025/NĐ-CP', 'nghi_dinh', 'Nghị định quy định chức năng, nhiệm vụ, quyền hạn và cơ cấu tổ chức của Bộ Công an', 'Quy định chi tiết chức năng, nhiệm vụ, quyền hạn và cơ cấu tổ chức Bộ Công an. Có hiệu lực từ ngày 01/3/2025, thay thế Nghị định 01/2018/NĐ-CP.', 'Chính phủ', '2025-02-18', '2025-03-01', 'hieu_luc', 'Tổ chức bộ máy', NULL, 2091, 1, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(2, '06/2024/QH15', 'luat', 'Luật Trật tự an toàn giao thông đường bộ', 'Quy định về quy tắc giao thông đường bộ, người và phương tiện tham gia giao thông; chỉ huy, điều khiển, tuần tra, kiểm soát giao thông; biện pháp bảo đảm trật tự, an toàn giao thông đường bộ.', 'Quốc hội', '2024-06-27', '2025-01-01', 'hieu_luc', 'Giao thông', NULL, 4898, 1, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(3, '46/2024/TT-BCA', 'thong_tu', 'Thông tư quy định về quy trình tuần tra, kiểm soát và xử lý vi phạm hành chính của Cảnh sát giao thông', 'Hướng dẫn cụ thể quy trình tuần tra, kiểm soát giao thông; xử lý vi phạm hành chính trong lĩnh vực giao thông đường bộ.', 'Bộ Công an', '2024-09-30', '2025-01-01', 'hieu_luc', 'Giao thông', NULL, 478, 0, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(4, '24/2023/QH15', 'luat', 'Luật Căn cước', 'Quy định về căn cước, cơ sở dữ liệu quốc gia về dân cư, cơ sở dữ liệu căn cước; quản lý, sử dụng thẻ căn cước, căn cước điện tử; quyền và nghĩa vụ của cơ quan, tổ chức, cá nhân có liên quan.', 'Quốc hội', '2023-11-27', '2024-07-01', 'hieu_luc', 'Căn cước, cư trú', NULL, 3537, 1, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(5, '69/2024/NĐ-CP', 'nghi_dinh', 'Nghị định quy định về định danh và xác thực điện tử', 'Quy định nguyên tắc, đối tượng, trình tự, thủ tục đăng ký tài khoản định danh điện tử; quyền và nghĩa vụ của bên sử dụng dịch vụ định danh điện tử.', 'Chính phủ', '2024-06-25', '2024-07-01', 'hieu_luc', 'Định danh điện tử', NULL, 4804, 1, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(6, '13/2023/TT-BCA', 'thong_tu', 'Thông tư quy định việc thu thập, cập nhật, điều chỉnh thông tin trong Cơ sở dữ liệu quốc gia về dân cư', 'Hướng dẫn quy trình, biểu mẫu thu thập, cập nhật thông tin công dân vào Cơ sở dữ liệu quốc gia về dân cư.', 'Bộ Công an', '2023-04-28', '2023-06-15', 'hieu_luc', 'Dân cư', NULL, 1297, 0, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(7, '178/2024/NĐ-CP', 'nghi_dinh', 'Nghị định quy định xử phạt vi phạm hành chính trong lĩnh vực giao thông đường bộ', 'Quy định mức xử phạt cụ thể đối với từng hành vi vi phạm hành chính trong lĩnh vực trật tự, an toàn giao thông đường bộ.', 'Chính phủ', '2024-12-26', '2025-01-01', 'hieu_luc', 'Xử phạt vi phạm', NULL, 4387, 1, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(8, '46/2024/QH15', 'luat', 'Luật Phòng, chống mua bán người (sửa đổi)', 'Quy định về phòng ngừa, phát hiện, xử lý hành vi mua bán người; tiếp nhận, xác minh, bảo vệ và hỗ trợ nạn nhân; hợp tác quốc tế trong phòng, chống mua bán người.', 'Quốc hội', '2024-11-28', '2025-07-01', 'hieu_luc', 'Phòng chống tội phạm', NULL, 2055, 0, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(9, 'CV-2026/01', 'cong_van', 'V/v đẩy mạnh triển khai Đề án 06 trong năm 2026', 'Yêu cầu Công an các đơn vị, địa phương đẩy mạnh triển khai Đề án phát triển ứng dụng dữ liệu dân cư, định danh và xác thực điện tử (Đề án 06).', 'Bộ Công an', '2026-01-15', NULL, 'hieu_luc', 'Chỉ đạo điều hành', NULL, 2369, 0, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(10, 'DT-2026-XL', 'thong_tu', 'Dự thảo Thông tư quy định về tuần tra, kiểm soát giao thông đường bộ', 'Đang lấy ý kiến rộng rãi của các cơ quan, tổ chức và Nhân dân. Hạn lấy ý kiến đến hết ngày 30/6/2026.', 'Bộ Công an', '2026-04-15', NULL, 'du_thao', 'Giao thông', NULL, 1478, 0, '2026-05-10 05:43:56', '2026-05-10 05:43:56'),
(11, '05/CT-BCA', 'chi_thi', 'Chỉ thị về tăng cường công tác bảo đảm an ninh, trật tự, an toàn cho kỳ thi tốt nghiệp THPT năm 2026', 'Chỉ đạo Công an các đơn vị, địa phương xây dựng phương án bảo vệ tuyệt đối an toàn cho kỳ thi tốt nghiệp THPT 2026 diễn ra từ 26-28/6/2026. Tăng cường phối hợp với ngành giáo dục về bảo mật đề thi, đấu tranh phòng chống gian lận thi cử công nghệ cao.', 'Bộ Công an', '2026-05-10', '2026-05-10', 'hieu_luc', 'Chỉ đạo điều hành', NULL, 5613, 1, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(12, '12/2026/TT-BCA', 'thong_tu', 'Thông tư quy định việc triển khai Hệ thống thông tin trước chuyến đi (PAI) tại cửa khẩu hàng không quốc tế', 'Quy định chi tiết về quy trình thu thập, xử lý thông tin hành khách trước chuyến bay (Pre-Arrival Information), trách nhiệm của các hãng hàng không, lực lượng quản lý xuất nhập cảnh. Áp dụng thí điểm tại Tân Sơn Nhất từ 15/4/2026, mở rộng toàn quốc cuối năm 2026.', 'Bộ Công an', '2026-04-10', '2026-04-15', 'hieu_luc', 'Xuất nhập cảnh', NULL, 1992, 1, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(13, '08/2026/NĐ-CP', 'nghi_dinh', 'Nghị định sửa đổi, bổ sung một số điều của Nghị định 178/2024/NĐ-CP về xử phạt vi phạm hành chính trong lĩnh vực giao thông đường bộ', 'Điều chỉnh mức xử phạt đối với một số hành vi vi phạm; bổ sung quy định về xử phạt qua hệ thống camera giám sát; quy định cụ thể trình tự tước quyền sử dụng giấy phép lái xe.', 'Chính phủ', '2026-03-15', '2026-05-01', 'hieu_luc', 'Giao thông', NULL, 564, 1, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(14, '03/CT-BCA', 'chi_thi', 'Chỉ thị về đẩy mạnh đấu tranh phòng, chống tội phạm lừa đảo trên không gian mạng năm 2026', 'Yêu cầu Công an các đơn vị tăng cường nắm tình hình, phát hiện kịp thời và xử lý nghiêm các đường dây lừa đảo trực tuyến; phối hợp với các ngân hàng, nhà mạng để ngăn chặn dòng tiền bất hợp pháp; tuyên truyền nâng cao cảnh giác cho Nhân dân.', 'Bộ Công an', '2026-02-20', '2026-02-20', 'hieu_luc', 'Phòng chống tội phạm', NULL, 8148, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(15, '15/2026/TT-BCA', 'thong_tu', 'Thông tư hướng dẫn cấp, đổi, cấp lại Thẻ căn cước cho người Việt Nam dưới 14 tuổi và người gốc Việt chưa xác định được quốc tịch', 'Hướng dẫn chi tiết quy trình, hồ sơ thủ tục cấp thẻ căn cước cho trẻ em theo Luật Căn cước 2023. Áp dụng từ 01/7/2026.', 'Bộ Công an', '2026-04-25', '2026-07-01', 'hieu_luc', 'Căn cước, cư trú', NULL, 3616, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(16, '102/2026/QĐ-BCA', 'quyet_dinh', 'Quyết định ban hành Quy chế phối hợp giữa các đơn vị thuộc Bộ Công an trong xử lý tin báo, tố giác tội phạm trên không gian mạng', 'Quy định trách nhiệm phối hợp giữa Cục A05, C02, C03, C04 trong việc tiếp nhận, phân loại, xác minh và điều tra các tin báo tội phạm lừa đảo, đánh bạc, ma túy trực tuyến.', 'Bộ Công an', '2026-04-08', '2026-05-01', 'hieu_luc', 'An ninh mạng', NULL, 3000, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(17, 'KH-04-2026', 'ke_hoach', 'Kế hoạch triển khai Tháng cao điểm tấn công, trấn áp tội phạm bảo đảm an ninh, trật tự dịp Đại hội Đảng các cấp năm 2026', 'Triển khai đợt cao điểm từ 15/5 đến 15/8/2026 nhằm trấn áp tội phạm, bảo vệ tuyệt đối an toàn các sự kiện chính trị, đại hội Đảng bộ các cấp.', 'Bộ Công an', '2026-05-05', '2026-05-15', 'hieu_luc', 'Chỉ đạo điều hành', NULL, 3357, 1, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(18, 'TB-2026/05-A08', 'thong_bao', 'Thông báo về thời gian áp dụng hộ chiếu phổ thông gắn chip điện tử mới', 'Từ ngày 01/8/2026, Bộ Công an sẽ chính thức cấp hộ chiếu phổ thông gắn chip điện tử phiên bản mới với nhiều tính năng bảo mật nâng cao, tích hợp với VNeID.', 'Cục Quản lý xuất nhập cảnh', '2026-05-08', NULL, 'hieu_luc', 'Xuất nhập cảnh', NULL, 1980, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(19, 'DT-2026/06', 'thong_tu', 'Dự thảo Thông tư quy định về sử dụng dữ liệu sinh trắc học trong giao dịch ngân hàng và dịch vụ công', 'Đang lấy ý kiến rộng rãi đến hết ngày 30/7/2026. Quy định khung pháp lý về thu thập, lưu trữ, sử dụng dữ liệu sinh trắc học (vân tay, khuôn mặt, mống mắt) trong giao dịch tài chính và dịch vụ công.', 'Bộ Công an', '2026-05-02', NULL, 'du_thao', 'An ninh mạng, Dữ liệu', NULL, 3589, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(20, '47/2024/QH15', 'luat', 'Luật Phòng, chống ma tuý (sửa đổi)', 'Quy định về phòng, chống ma tuý; quản lý người sử dụng trái phép chất ma tuý; cai nghiện ma tuý; quản lý sau cai nghiện và trách nhiệm của cơ quan, tổ chức, cá nhân.', 'Quốc hội', '2024-11-22', '2025-07-01', 'hieu_luc', 'Phòng chống ma tuý', NULL, 6127, 0, '2026-05-11 02:18:34', '2026-05-11 02:18:34'),
(21, '12/2025/QH16', 'luat', 'Luật Tổ chức Chính phủ (sửa đổi)', 'Được Quốc hội khoá XVI thông qua tại kỳ họp thứ nhất, quy định về tổ chức, hoạt động của Chính phủ; nhiệm vụ, quyền hạn của Thủ tướng, các Bộ trưởng, thủ trưởng cơ quan ngang Bộ.', 'Quốc hội', '2026-04-28', '2026-07-01', 'hieu_luc', 'Tổ chức bộ máy', NULL, 8162, 1, '2026-05-11 02:18:34', '2026-05-11 05:07:10');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hotlines`
--

CREATE TABLE `hotlines` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hotlines`
--

INSERT INTO `hotlines` (`id`, `name`, `phone`, `icon`, `color`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Cảnh sát phản ứng nhanh', '113', 'shield-halved', '#dc2626', 'Tiếp nhận tin báo về tội phạm, an ninh trật tự khẩn cấp.', 1, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(2, 'Phòng cháy chữa cháy & Cứu nạn cứu hộ', '114', 'fire-extinguisher', '#ea580c', 'Tiếp nhận tin báo cháy, nổ, sự cố cần cứu nạn, cứu hộ.', 2, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(3, 'Cấp cứu y tế', '115', 'truck-medical', '#16a34a', 'Tiếp nhận yêu cầu cấp cứu y tế trên toàn quốc.', 3, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(4, 'Đường dây nóng Bộ Công an', '069.2342593', 'phone-volume', '#1d4ed8', 'Tiếp nhận phản ánh, kiến nghị của công dân, tổ chức.', 4, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(5, 'Tổng đài An ninh mạng', '069.2348560', 'shield-virus', '#7c3aed', 'Hỗ trợ phòng, chống tội phạm sử dụng công nghệ cao.', 5, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaders`
--

CREATE TABLE `leaders` (
  `id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rank` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_birth` year DEFAULT NULL,
  `hometown` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ethnicity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kinh',
  `biography` text COLLATE utf8mb4_unicode_ci,
  `party_position` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaders`
--

INSERT INTO `leaders` (`id`, `full_name`, `rank`, `position`, `avatar`, `year_of_birth`, `hometown`, `ethnicity`, `biography`, `party_position`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Lương Tam Quang', 'Đại tướng', 'Bộ trưởng Bộ Công an', '/images/leaders/luong-tam-quang.jpg', '1965', 'Xã Hiệp Cường, tỉnh Hưng Yên', 'Kinh', 'Đại tướng Lương Tam Quang được Quốc hội phê chuẩn bổ nhiệm giữ chức Bộ trưởng Bộ Công an, phụ trách lĩnh vực bảo đảm an ninh quốc gia, trật tự an toàn xã hội. Ông là Ủy viên Bộ Chính trị nhiệm kỳ 2026-2031.', 'Ủy viên Bộ Chính trị, Bí thư Đảng ủy Công an Trung ương', 1, 1, '2026-05-10 03:10:35', '2026-05-10 04:57:56'),
(2, 'Lê Quốc Hùng', 'Thượng tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/le-quoc-hung.webp', '1966', 'Phường Phong Thái, thành phố Huế', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Phó Bí thư Đảng ủy Công an Trung ương', 2, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56'),
(3, 'Lê Văn Tuyến', 'Thượng tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/le-van-tuyen.webp', '1973', 'Xã Ứng Hòa, Hà Nội', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương', 3, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56'),
(4, 'Nguyễn Văn Long', 'Thượng tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/nguyen-van-long.webp', '1974', 'Phường Đa Mai, tỉnh Bắc Ninh', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương', 4, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56'),
(5, 'Phạm Thế Tùng', 'Thượng tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/pham-the-tung.webp', '1972', 'Xã Tiên Lữ, tỉnh Hưng Yên', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương', 5, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56'),
(6, 'Nguyễn Ngọc Lâm', 'Thượng tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/nguyen-ngoc-lam.webp', '1973', 'Xã Yên Thành, tỉnh Nghệ An', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương', 6, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56'),
(7, 'Đặng Hồng Đức', 'Trung tướng', 'Thứ trưởng Bộ Công an', '/images/leaders/dang-hong-duc.webp', '1977', 'Xã Nam Ninh, tỉnh Ninh Bình', 'Kinh', NULL, 'Ủy viên Trung ương Đảng, Ủy viên Ban Thường vụ Đảng ủy Công an Trung ương', 7, 1, '2026-05-10 03:10:35', '2026-05-11 03:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_10_093327_create_personal_access_tokens_table', 1),
(5, '2026_05_10_100001_create_categories_table', 1),
(6, '2026_05_10_100002_create_posts_table', 1),
(7, '2026_05_10_100003_create_leaders_table', 1),
(8, '2026_05_10_100004_create_departments_table', 1),
(9, '2026_05_10_100005_create_services_table', 1),
(10, '2026_05_10_100006_create_hotlines_table', 1),
(11, '2026_05_10_100007_create_banners_table', 1),
(12, '2026_05_10_100008_create_site_settings_table', 1),
(13, '2026_05_10_110001_add_is_admin_to_users_table', 2),
(14, '2026_05_10_120001_create_subscribers_table', 3),
(15, '2026_05_10_120002_create_documents_table', 3),
(16, '2026_05_10_120003_create_crime_reports_table', 3),
(17, '2026_05_10_120004_create_visits_table', 3),
(18, '2026_05_10_130001_safety_softdelete_and_null_cascade', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` bigint UNSIGNED NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_hot` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `category_id`, `title`, `slug`, `thumbnail`, `excerpt`, `content`, `author`, `views`, `is_featured`, `is_hot`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Bộ trưởng Lương Tam Quang tiếp Bộ trưởng Bộ Công an Sri Lanka thăm chính thức Việt Nam', 'bo-truong-luong-tam-quang-tiep-bo-truong-bo-cong-an-sri-lanka-tham-chinh-thuc-viet-nam-1', '/images/posts/news-01.jpg', 'Đại tướng Lương Tam Quang khẳng định Việt Nam coi trọng và mong muốn thúc đẩy quan hệ hợp tác toàn diện với Sri Lanka, trong đó có hợp tác giữa Bộ Công an hai nước trên lĩnh vực thực thi pháp luật.', '<p>Đại tướng Lương Tam Quang khẳng định Việt Nam coi trọng và mong muốn thúc đẩy quan hệ hợp tác toàn diện với Sri Lanka, trong đó có hợp tác giữa Bộ Công an hai nước trên lĩnh vực thực thi pháp luật.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cổng TTĐT Bộ Công an', 11452, 1, 1, '2026-05-08 02:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(2, 1, 'Thứ trưởng Lê Quốc Hùng tiếp xúc cử tri tại phường Bình Thạnh, Thành phố Hồ Chí Minh', 'thu-truong-le-quoc-hung-tiep-xuc-cu-tri-tai-phuong-binh-thanh-thanh-pho-ho-chi-minh-2', '/images/posts/news-02.jpg', 'Thứ trưởng Lê Quốc Hùng cùng Đoàn đại biểu Quốc hội đã lắng nghe các ý kiến, kiến nghị của cử tri liên quan đến công tác bảo đảm an ninh trật tự trên địa bàn.', '<p>Thứ trưởng Lê Quốc Hùng cùng Đoàn đại biểu Quốc hội đã lắng nghe các ý kiến, kiến nghị của cử tri liên quan đến công tác bảo đảm an ninh trật tự trên địa bàn.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'PV', 3253, 1, 0, '2026-05-08 07:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(3, 1, 'Thứ trưởng Nguyễn Văn Long dự lễ khánh thành trường mầm non tại Lai Châu', 'thu-truong-nguyen-van-long-du-le-khanh-thanh-truong-mam-non-tai-lai-chau-3', '/images/posts/news-03.jpg', 'Công trình do Bộ Công an phối hợp với địa phương xây dựng nhằm hỗ trợ các xã biên giới, đặc biệt khó khăn, góp phần nâng cao đời sống đồng bào dân tộc thiểu số.', '<p>Công trình do Bộ Công an phối hợp với địa phương xây dựng nhằm hỗ trợ các xã biên giới, đặc biệt khó khăn, góp phần nâng cao đời sống đồng bào dân tộc thiểu số.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cổng TTĐT Bộ Công an', 11848, 1, 0, '2026-05-08 03:30:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(4, 6, 'Hợp tác an ninh Việt Nam - Ấn Độ: Trụ cột quan trọng trong quan hệ Đối tác Chiến lược Toàn diện', 'hop-tac-an-ninh-viet-nam-an-do-tru-cot-quan-trong-trong-quan-he-doi-tac-chien-luoc-toan-dien-4', '/images/posts/news-04.jpg', 'Bộ Công an Việt Nam và các cơ quan thực thi pháp luật Ấn Độ tiếp tục tăng cường trao đổi thông tin, phối hợp đấu tranh phòng chống tội phạm xuyên quốc gia.', '<p>Bộ Công an Việt Nam và các cơ quan thực thi pháp luật Ấn Độ tiếp tục tăng cường trao đổi thông tin, phối hợp đấu tranh phòng chống tội phạm xuyên quốc gia.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cục Đối ngoại', 9759, 1, 0, '2026-05-06 08:20:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(5, 2, 'Tăng cường sự lãnh đạo của Đảng đối với công tác phòng cháy, chữa cháy và cứu nạn, cứu hộ', 'tang-cuong-su-lanh-dao-cua-dang-doi-voi-cong-tac-phong-chay-chua-chay-va-cuu-nan-cuu-ho-5', '/images/posts/news-05.jpg', 'Bộ Chính trị tiếp tục chỉ đạo triển khai đồng bộ các giải pháp nâng cao hiệu quả công tác PCCC&CNCH, bảo đảm an toàn tính mạng, tài sản của Nhân dân.', '<p>Bộ Chính trị tiếp tục chỉ đạo triển khai đồng bộ các giải pháp nâng cao hiệu quả công tác PCCC&CNCH, bảo đảm an toàn tính mạng, tài sản của Nhân dân.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Ban Biên tập', 6630, 1, 0, '2026-05-07 01:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(6, 3, 'Đánh giá tiến độ Đề án bảo đảm an ninh, văn minh đô thị tại đặc khu Phú Quốc', 'danh-gia-tien-do-de-an-bao-dam-an-ninh-van-minh-do-thi-tai-dac-khu-phu-quoc-6', '/images/posts/news-06.jpg', 'Đoàn công tác Bộ Công an làm việc với UBND tỉnh Kiên Giang về tiến độ triển khai Đề án bảo đảm an ninh trật tự, văn minh đô thị tại đặc khu Phú Quốc.', '<p>Đoàn công tác Bộ Công an làm việc với UBND tỉnh Kiên Giang về tiến độ triển khai Đề án bảo đảm an ninh trật tự, văn minh đô thị tại đặc khu Phú Quốc.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'PV', 8266, 0, 0, '2026-05-08 09:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(7, 2, 'Triển khai công tác đặc xá năm 2026 bảo đảm chặt chẽ, công khai, minh bạch', 'trien-khai-cong-tac-dac-xa-nam-2026-bao-dam-chat-che-cong-khai-minh-bach-7', '/images/posts/news-07.jpg', 'Thứ trưởng Lê Văn Tuyến kiểm tra công tác chuẩn bị xét đặc xá tại các cơ sở giam giữ, yêu cầu thực hiện đúng quy định, đúng đối tượng, không để xảy ra tiêu cực.', '<p>Thứ trưởng Lê Văn Tuyến kiểm tra công tác chuẩn bị xét đặc xá tại các cơ sở giam giữ, yêu cầu thực hiện đúng quy định, đúng đối tượng, không để xảy ra tiêu cực.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Ban Biên tập', 479, 0, 0, '2026-05-06 04:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(8, 5, 'VNeID cán mốc hơn 50 triệu tài khoản định danh điện tử kích hoạt', 'vneid-can-moc-hon-50-trieu-tai-khoan-dinh-danh-dien-tu-kich-hoat-8', '/images/posts/news-08.jpg', 'Ứng dụng VNeID tiếp tục được mở rộng tích hợp với nhiều tiện ích, dịch vụ thiết yếu, từng bước thay thế giấy tờ vật lý trong giao dịch hành chính.', '<p>Ứng dụng VNeID tiếp tục được mở rộng tích hợp với nhiều tiện ích, dịch vụ thiết yếu, từng bước thay thế giấy tờ vật lý trong giao dịch hành chính.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cục Cảnh sát QLHC về TTXH', 7075, 0, 1, '2026-05-05 02:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(9, 4, 'Triệt phá đường dây lừa đảo chiếm đoạt tài sản trên không gian mạng quy mô lớn', 'triet-pha-duong-day-lua-dao-chiem-doat-tai-san-tren-khong-gian-mang-quy-mo-lon-9', '/images/posts/news-09.jpg', 'Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao phối hợp Công an các địa phương đấu tranh, triệt phá đường dây lừa đảo xuyên biên giới.', '<p>Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao phối hợp Công an các địa phương đấu tranh, triệt phá đường dây lừa đảo xuyên biên giới.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cục A05', 5879, 0, 1, '2026-05-04 11:30:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(10, 7, 'Cảm phục chiến sĩ Công an dũng cảm cứu người trong đám cháy lúc rạng sáng', 'cam-phuc-chien-si-cong-an-dung-cam-cuu-nguoi-trong-dam-chay-luc-rang-sang-10', '/images/posts/news-10.png', 'Tinh thần dũng cảm, sẵn sàng hy sinh vì Nhân dân của cán bộ, chiến sĩ Công an nhân dân tiếp tục được lan toả, tô thắm hình ảnh người chiến sĩ CAND vì Nhân dân phục vụ.', '<p>Tinh thần dũng cảm, sẵn sàng hy sinh vì Nhân dân của cán bộ, chiến sĩ Công an nhân dân tiếp tục được lan toả, tô thắm hình ảnh người chiến sĩ CAND vì Nhân dân phục vụ.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Báo CAND', 2820, 0, 0, '2026-05-03 00:30:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(11, 3, 'Bảo đảm tuyệt đối an toàn các hoạt động kỷ niệm Ngày Giải phóng miền Nam 30/4', 'bao-dam-tuyet-doi-an-toan-cac-hoat-dong-ky-niem-ngay-giai-phong-mien-nam-304-11', '/images/posts/news-11.jpg', 'Lực lượng Công an triển khai đồng bộ các phương án, bố trí lực lượng, phương tiện bảo vệ tuyệt đối an toàn các hoạt động kỷ niệm.', '<p>Lực lượng Công an triển khai đồng bộ các phương án, bố trí lực lượng, phương tiện bảo vệ tuyệt đối an toàn các hoạt động kỷ niệm.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cổng TTĐT Bộ Công an', 6323, 0, 0, '2026-05-01 13:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(12, 8, 'Lấy ý kiến Dự thảo Thông tư quy định về tuần tra, kiểm soát giao thông đường bộ', 'lay-y-kien-du-thao-thong-tu-quy-dinh-ve-tuan-tra-kiem-soat-giao-thong-duong-bo-12', '/images/posts/news-12.jpg', 'Bộ Công an công khai dự thảo Thông tư mới để các cơ quan, tổ chức, cá nhân tham gia ý kiến, hoàn thiện trước khi ban hành.', '<p>Bộ Công an công khai dự thảo Thông tư mới để các cơ quan, tổ chức, cá nhân tham gia ý kiến, hoàn thiện trước khi ban hành.</p><p>Thông tin chi tiết được đăng tải tại Cổng Thông tin điện tử Bộ Công an. Lực lượng Công an nhân dân tiếp tục phát huy truyền thống vẻ vang, tuyệt đối trung thành với Đảng, Tổ quốc và Nhân dân.</p>', 'Cục Pháp chế và CCHC, TP', 995, 0, 0, '2026-04-28 02:00:00', '2026-05-10 03:10:35', '2026-05-11 14:33:16', NULL),
(13, 9, 'Cảnh báo: Mạo danh cán bộ Công an gọi điện đe doạ chiếm đoạt tài sản', 'canh-bao-mao-danh-can-bo-cong-an-goi-dien-de-doa-chiem-doat-tai-san-cb1', '/images/posts/cyber-6.jpg', 'Đối tượng giả danh cán bộ Công an, Viện kiểm sát gọi điện thoại thông báo nạn nhân liên quan đến vụ án ma tuý/rửa tiền, yêu cầu chuyển tiền vào \"tài khoản an toàn\" để chứng minh trong sạch.', '<p><strong>Thủ đoạn:</strong> Đối tượng sử dụng giọng nói nghiêm túc, đầy uy lực giả danh cán bộ Công an, Viện kiểm sát hoặc Toà án, gọi đến số điện thoại nạn nhân thông báo họ liên quan đến vụ án nghiêm trọng (ma tuý, rửa tiền, mua bán người…). Để \"chứng minh trong sạch\", đối tượng yêu cầu nạn nhân chuyển toàn bộ tiền tiết kiệm vào \"tài khoản an toàn của cơ quan điều tra\".</p><h2>Cách phòng tránh</h2><ul><li>Cơ quan Công an, Viện kiểm sát, Toà án <strong>KHÔNG BAO GIỜ</strong> làm việc qua điện thoại. Mọi việc phải có giấy mời, làm việc trực tiếp tại trụ sở.</li><li>Không cung cấp thông tin cá nhân, số tài khoản, mã OTP cho người lạ.</li><li>Khi nghi ngờ, gọi ngay <strong>113</strong> hoặc đến Công an phường/xã gần nhất.</li></ul>', 'Cục An ninh mạng (A05)', 23709, 0, 1, '2026-05-09 14:33:17', '2026-05-10 05:43:55', '2026-05-11 14:33:17', NULL),
(14, 9, 'Cảnh báo lừa đảo qua tin nhắn brand name giả mạo ngân hàng, viễn thông', 'canh-bao-lua-dao-qua-tin-nhan-brand-name-gia-mao-ngan-hang-vien-thong-cb2', '/images/posts/digital-12.jpg', 'Tin nhắn SMS giả mạo brand name của ngân hàng, nhà mạng yêu cầu cập nhật thông tin, kích hoạt thẻ qua link lạ. Khi truy cập, nạn nhân bị đánh cắp tài khoản ngân hàng.', '<p><strong>Đặc điểm nhận biết:</strong> Tin nhắn xuất hiện trong cùng luồng SMS với ngân hàng/nhà mạng thật, nhưng nội dung yêu cầu nhấp link bên ngoài, đăng nhập internet banking để \"cập nhật bảo mật\".</p><h2>Cách phòng tránh</h2><ul><li>Không nhấp vào bất kỳ link nào trong SMS yêu cầu đăng nhập tài khoản ngân hàng.</li><li>Chỉ truy cập app/web ngân hàng chính thống, kiểm tra URL HTTPS.</li><li>Báo cho nhà mạng số điện thoại gửi SMS lừa đảo.</li><li>Báo cho ngân hàng nếu lỡ truy cập link và nhập thông tin.</li></ul>', 'Cục An ninh mạng (A05)', 17885, 0, 1, '2026-05-06 14:33:17', '2026-05-10 05:43:55', '2026-05-11 14:33:17', NULL),
(15, 9, 'Cảnh báo chiêu trò \"tuyển cộng tác viên online\" lừa đảo chiếm đoạt tài sản', 'canh-bao-chieu-tro-tuyen-cong-tac-vien-online-lua-dao-chiem-doat-tai-san-cb3', '/images/posts/card-11.jpg', 'Đối tượng tuyển CTV làm nhiệm vụ \"thanh toán đơn hàng online\" hứa hẹn hoa hồng cao. Sau vài lần trả tiền nhỏ, dẫn dụ nạn nhân nạp số tiền lớn rồi chiếm đoạt.', '<p>Mô hình lừa đảo phổ biến trên Telegram, Zalo, Facebook. Đối tượng tuyển dụng CTV thực hiện \"nhiệm vụ\" thanh toán hộ đơn hàng trên các sàn thương mại điện tử lớn (Shopee, Lazada, Tiki) với cam kết hoàn tiền + hoa hồng 10-30%.</p><blockquote>Lần đầu nạp 200.000đ → nhận lại 240.000đ. Lần sau nạp 5 triệu → nhận lại 6 triệu. Đến lần nạp 50-100 triệu, hệ thống báo \"lỗi đơn\", yêu cầu nạp thêm để \"giải ngân\" — và biến mất.</blockquote><h2>Khuyến cáo</h2><ul><li>Không có công việc nào trả lương \"nạp 1 triệu nhận về 1.2 triệu\" trong vài phút.</li><li>Báo Công an địa phương ngay khi phát hiện dấu hiệu lừa đảo.</li><li>Báo qua hotline <strong>069.2348560</strong> (An ninh mạng).</li></ul>', 'Cục An ninh mạng (A05)', 20052, 0, 0, '2026-05-03 14:33:17', '2026-05-10 05:43:55', '2026-05-11 14:33:17', NULL),
(16, 9, 'Hướng dẫn nhận diện và phòng tránh các thủ đoạn deepfake giả mạo người thân', 'huong-dan-nhan-dien-va-phong-tranh-cac-thu-doan-deepfake-gia-mao-nguoi-than-cb4', '/images/posts/handshake-2.jpg', 'Tội phạm sử dụng AI deepfake giả giọng nói, hình ảnh người thân để gọi video, nhắn tin yêu cầu chuyển tiền gấp. Đã có nhiều trường hợp bị mất hàng trăm triệu.', '<p><strong>Cách thức:</strong> Đối tượng thu thập video, ảnh, giọng nói của nạn nhân hoặc người thân từ mạng xã hội, dùng AI tạo video giả cuộc gọi, gửi tin nhắn \"vay tiền gấp\" qua Zalo/Messenger.</p><h2>Dấu hiệu nhận biết deepfake</h2><ul><li>Video có hiện tượng giật, không khớp khẩu hình</li><li>Cuộc gọi ngắn, đường truyền \"lag\" cố tình để che giấu</li><li>Yêu cầu chuyển tiền vào tài khoản lạ, không đúng tên người thân</li></ul><h2>Cách phòng tránh</h2><ul><li>Gọi lại bằng số điện thoại đã lưu để xác minh</li><li>Hỏi câu hỏi riêng tư mà chỉ người thân biết</li><li>Hạn chế chia sẻ video, ảnh cá nhân công khai trên MXH</li></ul>', 'Cục An ninh mạng (A05)', 10786, 1, 0, '2026-04-29 14:33:17', '2026-05-10 05:43:55', '2026-05-11 14:33:17', NULL),
(17, 9, 'Cảnh báo lừa đảo \"đầu tư tài chính\" qua các sàn giao dịch ảo', 'canh-bao-lua-dao-dau-tu-tai-chinh-qua-cac-san-giao-dich-ao-cb5', '/images/posts/law-10.jpg', 'Các sàn forex, chứng khoán quốc tế giả mạo cam kết lãi suất khủng 20-50%/tháng. Khi nạn nhân muốn rút tiền, hệ thống báo lỗi và yêu cầu nạp thêm để \"kích hoạt rút\".', '<p>Hình thức lừa đảo có tổ chức quy mô lớn, đối tượng thường tự xưng là chuyên gia tài chính, post hình ảnh xa hoa, lái xe sang để dụ dỗ nạn nhân tham gia.</p><h2>Khuyến cáo</h2><ul><li>Bộ Công an chưa cấp phép cho bất kỳ sàn forex/binary option nào tại Việt Nam.</li><li>Mọi cam kết lãi suất trên 12%/năm cần được xem xét cẩn thận.</li><li>Không tham gia các nhóm \"thầy cô\" dạy đầu tư cam kết lợi nhuận.</li></ul>', 'Cục An ninh mạng (A05)', 21357, 0, 0, '2026-04-23 14:33:17', '2026-05-10 05:43:55', '2026-05-11 14:33:17', NULL),
(25, 7, 'Cần Thơ: Công an hỗ trợ công dân nhận lại hơn 1 tỷ đồng chuyển khoản nhầm', 'can-tho-cong-an-ho-tro-cong-dan-nhan-lai-hon-1-ty-dong-chuyen-khoan-nham-107', '/images/posts/ceremony-3.jpg', 'Công an phường An Bình (quận Ninh Kiều, TP. Cần Thơ) đã giúp một công dân nhận lại hơn 1 tỷ đồng bị chuyển khoản nhầm vào tài khoản người khác.', '<p>Ngày 9/5/2026, anh L.T.A (45 tuổi, trú quận Ninh Kiều, TP. Cần Thơ) đã đến trụ sở Công an phường An Bình cảm ơn lực lượng đã hỗ trợ anh thu hồi <strong>1,07 tỷ đồng</strong> bị chuyển khoản nhầm.</p><p>Sự việc xảy ra vào ngày 6/5/2026, khi anh A thực hiện giao dịch chuyển tiền cho đối tác kinh doanh nhưng do nhập sai số tài khoản, số tiền 1,07 tỷ đồng đã chuyển sang một tài khoản khác cùng tên ngân hàng.</p><p>Tiếp nhận trình báo, Công an phường An Bình đã phối hợp với ngân hàng truy xuất chủ tài khoản, đồng thời cử cán bộ trực tiếp đến gặp người này thuyết phục. Chủ tài khoản (chị N.T.H, trú quận Cái Răng) đã tự nguyện chuyển trả toàn bộ số tiền sau khi được lực lượng Công an giải thích.</p>', 'Công an TP. Cần Thơ', 16320, 0, 0, '2026-05-09 03:30:00', '2026-05-11 02:18:34', '2026-05-11 14:39:12', NULL),
(26, 7, 'Cảnh sát giao thông Hà Nội kịp thời mở đường đưa sản phụ vỡ ối đến bệnh viện cấp cứu', 'canh-sat-giao-thong-ha-noi-kip-thoi-mo-duong-dua-san-phu-vo-oi-den-benh-vien-cap-cuu-108', '/images/posts/conference-7.jpg', 'Trong giờ cao điểm chiều 8/5/2026, Đội CSGT số 6 Công an thành phố Hà Nội đã kịp thời dẫn đường, đưa một sản phụ bị vỡ nước ối đến bệnh viện cấp cứu kịp thời sinh nở an toàn.', '<p>Vào lúc 17h30 ngày 8/5/2026, trong khi đang làm nhiệm vụ điều tiết giao thông tại nút giao Cầu Giấy – Xuân Thuỷ, Trung uý <strong>Lê Hoàng Phúc</strong>, Đội CSGT số 6 Công an TP. Hà Nội nhận được tín hiệu cầu cứu từ một xe ô tô con. Trên xe, sản phụ N.T.L (32 tuổi, trú quận Đống Đa) đã vỡ nước ối, đau bụng dữ dội.</p><p>Trong điều kiện giao thông giờ cao điểm tắc nghẽn, Trung uý Phúc đã sử dụng còi ưu tiên, kết hợp với đồng đội mở đường, dẫn xe sản phụ vượt qua quãng đường gần 4km đến Bệnh viện Phụ sản Hà Nội chỉ trong <strong>12 phút</strong>.</p><p>Sản phụ sau đó đã sinh con an toàn. Gia đình đã đến Đội CSGT số 6 gửi lời cảm ơn chân thành đến các chiến sĩ.</p>', 'Công an thành phố Hà Nội', 15259, 0, 0, '2026-05-08 11:00:00', '2026-05-11 02:18:34', '2026-05-11 14:39:12', NULL),
(27, 7, 'Lâm Đồng: Lực lượng Cảnh sát PCCC-CNCH giải cứu tài xế mắc kẹt trên cao tốc Liên Khương – Prenn', 'lam-dong-luc-luong-canh-sat-pccc-cnch-giai-cuu-tai-xe-mac-ket-tren-cao-toc-lien-khuong-prenn-109', '/images/posts/documents-5.jpg', 'Sau hơn 1 giờ tiếp cận, lực lượng Cảnh sát Phòng cháy chữa cháy và Cứu nạn cứu hộ Công an tỉnh Lâm Đồng đã giải cứu thành công tài xế mắc kẹt trong cabin xe sau vụ tai nạn giao thông.', '<p>Khoảng 14h ngày 8/5/2026, tại Km58+200 cao tốc Liên Khương – Prenn (tỉnh Lâm Đồng), xe tải biển kiểm soát 49C-128.XX do anh H.V.K (38 tuổi) điều khiển đã mất lái, đâm vào dải phân cách. Cú va đập mạnh khiến cabin biến dạng nghiêm trọng, tài xế bị kẹt cứng không thể tự thoát ra.</p><p>Nhận tin báo, Phòng Cảnh sát PCCC-CNCH Công an tỉnh Lâm Đồng đã huy động <strong>2 xe cứu hộ và 12 cán bộ chiến sĩ</strong> đến hiện trường. Sử dụng kìm thủy lực và thiết bị cắt chuyên dụng, sau <strong>hơn 1 giờ</strong> nỗ lực, lực lượng đã đưa được anh K ra ngoài an toàn, chuyển đến bệnh viện đa khoa Lâm Đồng cấp cứu.</p><p>Sau khi sơ cứu, anh K bị gãy chân phải và đa chấn thương, hiện đã qua cơn nguy kịch.</p>', 'Công an tỉnh Lâm Đồng', 6556, 0, 0, '2026-05-08 09:30:00', '2026-05-11 02:18:34', '2026-05-11 14:39:12', NULL),
(28, 6, 'Bộ trưởng Lương Tam Quang hội đàm với Bộ trưởng Bộ Công an Sri Lanka', 'bo-truong-luong-tam-quang-hoi-dam-voi-bo-truong-bo-cong-an-sri-lanka-110', '/images/posts/flag-ceremony-9.jpg', 'Chiều 8/5/2026, tại Hà Nội, Đại tướng Lương Tam Quang, Bộ trưởng Bộ Công an Việt Nam đã có cuộc hội đàm chính thức với Bộ trưởng Bộ Công an Sri Lanka trong khuôn khổ chuyến thăm chính thức Việt Nam.', '<p>Chiều 8/5/2026, tại trụ sở Bộ Công an, Đại tướng <strong>Lương Tam Quang</strong>, Ủy viên Bộ Chính trị, Bộ trưởng Bộ Công an đã chủ trì lễ đón và hội đàm với Ngài Tiran Alles, Bộ trưởng Bộ An ninh Công cộng Sri Lanka.</p><h2>Nội dung hội đàm</h2><p>Hai bên đã thông tin về tình hình an ninh, trật tự của mỗi nước và trao đổi sâu các biện pháp tăng cường hợp tác trong các lĩnh vực:</p><ul><li>Đấu tranh phòng, chống tội phạm xuyên quốc gia, đặc biệt là tội phạm ma tuý, mua bán người, lừa đảo công nghệ cao.</li><li>Trao đổi thông tin tình báo và phối hợp truy bắt đối tượng truy nã quốc tế.</li><li>Hợp tác đào tạo cán bộ, chuyển giao công nghệ trong lĩnh vực thực thi pháp luật.</li><li>Bảo đảm an toàn cho công dân hai nước.</li></ul><p>Kết thúc hội đàm, hai Bộ trưởng đã ký kết <strong>Bản ghi nhớ hợp tác (MOU)</strong> giai đoạn 2026-2031 giữa Bộ Công an Việt Nam và Bộ An ninh Công cộng Sri Lanka.</p>', 'Cục Đối ngoại', 11325, 1, 1, '2026-05-08 10:00:00', '2026-05-11 02:18:34', '2026-05-11 14:39:12', NULL),
(29, 1, 'Thứ trưởng Lê Quốc Hùng tiếp xúc cử tri sau kỳ họp thứ nhất Quốc hội khóa XVI tại phường Bình Thạnh', 'thu-truong-le-quoc-hung-tiep-xuc-cu-tri-sau-ky-hop-thu-nhat-quoc-hoi-khoa-xvi-tai-phuong-binh-thanh-111', '/images/posts/meeting-1.jpg', 'Sáng 8/5/2026, Thượng tướng Lê Quốc Hùng cùng Đoàn đại biểu Quốc hội TP. Hồ Chí Minh đã có buổi tiếp xúc cử tri tại phường Bình Thạnh để báo cáo kết quả kỳ họp thứ nhất Quốc hội khóa XVI.', '<p>Sáng 8/5/2026, tại Hội trường UBND phường Bình Thạnh, Quận Bình Thạnh, TP. HCM, Thượng tướng <strong>Lê Quốc Hùng</strong>, Ủy viên Trung ương Đảng, Phó Bí thư Đảng ủy Công an Trung ương, Thứ trưởng Bộ Công an cùng Đoàn đại biểu Quốc hội TP. HCM đơn vị bầu cử số 7 đã có buổi tiếp xúc với hơn <strong>250 cử tri</strong>.</p><p>Đoàn đã báo cáo những nội dung quan trọng tại kỳ họp thứ nhất Quốc hội khoá XVI, bao gồm:</p><ul><li>Bầu các chức danh lãnh đạo Nhà nước nhiệm kỳ 2026-2031.</li><li>Thông qua Luật Tổ chức Chính phủ (sửa đổi), Luật Tổ chức chính quyền địa phương (sửa đổi).</li><li>Phê chuẩn các Hiệp định hợp tác quốc tế.</li></ul><p>Cử tri đã nêu nhiều ý kiến, kiến nghị về tình hình an ninh trật tự tại địa phương, vấn đề ma tuý học đường, tội phạm lừa đảo công nghệ cao. Thứ trưởng Lê Quốc Hùng đã trả lời và ghi nhận đầy đủ các ý kiến.</p>', 'Cổng TTĐT Bộ Công an', 21287, 1, 0, '2026-05-08 07:30:00', '2026-05-11 02:18:34', '2026-05-11 02:18:34', NULL),
(31, 2, 'Bộ Công an ban hành Chỉ thị tăng cường công tác bảo đảm an ninh, trật tự kỳ thi tốt nghiệp THPT 2026', 'bo-cong-an-ban-hanh-chi-thi-tang-cuong-cong-tac-bao-dam-an-ninh-trat-tu-ky-thi-tot-nghiep-thpt-2026-113', '/images/posts/government-4.jpg', 'Ngày 10/5/2026, Bộ trưởng Bộ Công an đã ký ban hành Chỉ thị về tăng cường bảo đảm tuyệt đối an ninh, trật tự, an toàn cho kỳ thi tốt nghiệp THPT năm 2026 diễn ra từ 26-28/6/2026.', '<p>Ngày 10/5/2026, Bộ trưởng Bộ Công an đã ký ban hành <strong>Chỉ thị số 05/CT-BCA</strong> về tăng cường công tác bảo đảm an ninh, trật tự, an toàn cho kỳ thi tốt nghiệp Trung học phổ thông năm 2026.</p><h2>Nội dung chính</h2><ol><li>Yêu cầu Công an các đơn vị, địa phương xây dựng phương án bảo vệ chi tiết cho từng điểm thi.</li><li>Phối hợp chặt chẽ với Bộ Giáo dục và Đào tạo, Sở GD&ĐT các tỉnh trong việc bảo mật đề thi, vận chuyển đề thi.</li><li>Tăng cường tuần tra, kiểm soát giao thông quanh khu vực thi.</li><li>Đấu tranh phòng, chống các hành vi gian lận, tiêu cực, đặc biệt sử dụng thiết bị công nghệ cao.</li><li>Bảo đảm an toàn phòng cháy chữa cháy tại các điểm thi.</li></ol><p>Kỳ thi tốt nghiệp THPT năm 2026 dự kiến diễn ra từ <strong>26 đến 28/6/2026</strong> với hơn 1,1 triệu thí sinh trên toàn quốc.</p>', 'Văn phòng Bộ Công an', 5072, 0, 0, '2026-05-10 08:30:00', '2026-05-11 02:18:34', '2026-05-11 02:18:34', NULL),
(32, 10, 'Hướng dẫn phòng tránh 5 loại lừa đảo tài chính phổ biến trong giai đoạn 2026', 'huong-dan-phong-tranh-5-loai-lua-dao-tai-chinh-pho-bien-trong-giai-doan-2026-114', '/images/posts/uniform-8.jpg', 'Cục An ninh mạng và Phòng chống tội phạm sử dụng công nghệ cao (A05) công bố cẩm nang nhận diện và phòng tránh 5 thủ đoạn lừa đảo tài chính đang gia tăng trong năm 2026.', '<p>Theo thống kê của Cục A05, trong 4 tháng đầu năm 2026, cả nước ghi nhận hơn <strong>18.500 vụ lừa đảo tài chính</strong>, thiệt hại ước tính trên 4.200 tỷ đồng. Dưới đây là 5 loại lừa đảo phổ biến nhất và cách phòng tránh:</p><h2>1. Mạo danh cơ quan chức năng</h2><p>Đối tượng giả danh Công an, Viện kiểm sát, Toà án gọi điện đe doạ. <strong>Cách phòng:</strong> Cơ quan tố tụng KHÔNG làm việc qua điện thoại. Gọi 113 khi nghi ngờ.</p><h2>2. Tuyển CTV online</h2><p>\"Nhiệm vụ\" thanh toán đơn hàng hứa hẹn hoa hồng 10-30%. <strong>Cách phòng:</strong> Không có công việc nào trả lương vô lý cao như vậy.</p><h2>3. Đầu tư tài chính ảo</h2><p>Sàn forex/chứng khoán cam kết lãi 15-30%/tháng. <strong>Cách phòng:</strong> Bộ Công an chưa cấp phép sàn forex nào tại Việt Nam.</p><h2>4. Deepfake giả người thân</h2><p>Video gọi giả mạo bằng AI yêu cầu chuyển tiền gấp. <strong>Cách phòng:</strong> Gọi lại số đã lưu để xác minh.</p><h2>5. SMS brand name giả</h2><p>Tin nhắn giả ngân hàng yêu cầu cập nhật bảo mật. <strong>Cách phòng:</strong> Chỉ truy cập app/web ngân hàng chính thống.</p>', 'Cục An ninh mạng (A05)', 18329, 1, 0, '2026-05-10 04:00:00', '2026-05-11 02:18:34', '2026-05-11 14:39:12', NULL),
(33, 1, 'Cục Quản lý xuất nhập cảnh triển khai Hệ thống thông tin trước chuyến đi (API/PNR/PAI) tại các cửa khẩu hàng không quốc tế', 'cuc-quan-ly-xuat-nhap-canh-trien-khai-he-thong-thong-tin-truoc-chuyen-di-apipnrpai-tai-cac-cua-khau-hang-khong-quoc-te-100', '/images/posts/news-13.jpg', 'Hệ thống PAI (Pre-Arrival Information) được triển khai thí điểm tại sân bay quốc tế Tân Sơn Nhất từ ngày 15/4/2026, dự kiến mở rộng toàn quốc trong năm 2026 nhằm tăng cường an ninh hàng không, rút ngắn thời gian xử lý thủ tục nhập cảnh và tạo thuận lợi cho hành khách.', '<p>Ngày 11/5/2026, tại Hà Nội, Cục Quản lý xuất nhập cảnh (A08) – Bộ Công an đã chính thức công bố tiến độ triển khai <strong>Hệ thống thông tin trước chuyến đi</strong> (PAI – Pre-Arrival Information). Đây là bước đi quan trọng nhằm hiện đại hoá công tác quản lý xuất nhập cảnh, phù hợp với khuyến nghị của Tổ chức Hàng không dân dụng quốc tế (ICAO) và yêu cầu hội nhập của Việt Nam.</p>\n\n<h2>1. Quá trình triển khai</h2>\n<p>Hệ thống PAI được bắt đầu chạy thí điểm tại <strong>Cảng hàng không quốc tế Tân Sơn Nhất</strong> từ ngày 15/4/2026. Sau gần một tháng vận hành, hệ thống đã xử lý dữ liệu của hơn <strong>180.000 lượt hành khách</strong> đến từ 47 quốc gia, vùng lãnh thổ.</p>\n<p>Đại tá Nguyễn Bá Quân, Phó Cục trưởng Cục A08 cho biết: \"Hệ thống PAI hoạt động theo cơ chế các hãng hàng không tự động gửi thông tin hành khách (API – Advance Passenger Information) và thông tin đặt chỗ (PNR – Passenger Name Record) đến Cục Quản lý xuất nhập cảnh trước thời điểm máy bay cất cánh từ sân bay xuất phát. Hệ thống sẽ tự động đối chiếu, phân tích rủi ro và phân loại hành khách thành các nhóm khác nhau.\"</p>\n\n<h2>2. Lợi ích cho hành khách và cơ quan quản lý</h2>\n<p>Sau gần một tháng vận hành, hệ thống đã mang lại những lợi ích thiết thực:</p>\n<ul>\n    <li><strong>Rút ngắn thời gian xử lý thủ tục nhập cảnh</strong> trung bình từ 8 phút xuống còn 2-3 phút/hành khách đối với luồng xanh (hành khách không thuộc diện cảnh báo).</li>\n    <li>Phát hiện kịp thời <strong>17 trường hợp</strong> sử dụng giấy tờ giả, đối tượng đang bị truy nã trong nước và quốc tế ngay từ khi check-in tại sân bay đi.</li>\n    <li>Tự động đối chiếu với cơ sở dữ liệu Interpol, danh sách cảnh báo của Liên Hợp Quốc và danh sách quốc gia.</li>\n    <li>Tạo luồng ưu tiên (Fast Track) cho hành khách có hộ chiếu công vụ, hành khách thường xuyên đã đăng ký Trusted Traveler.</li>\n</ul>\n\n<h2>3. Kế hoạch mở rộng toàn quốc</h2>\n<p>Theo lộ trình đã được Bộ trưởng Bộ Công an phê duyệt, sau 6 tháng thử nghiệm tại Tân Sơn Nhất:</p>\n<ul>\n    <li><strong>Tháng 7/2026:</strong> Mở rộng đến Cảng hàng không quốc tế Nội Bài (Hà Nội) và Đà Nẵng.</li>\n    <li><strong>Tháng 9/2026:</strong> Triển khai tại Cam Ranh, Phú Quốc, Vân Đồn, Cần Thơ.</li>\n    <li><strong>Tháng 12/2026:</strong> Hoàn thiện kết nối tại toàn bộ 22 cửa khẩu hàng không quốc tế trên cả nước.</li>\n    <li><strong>Năm 2027:</strong> Mở rộng tới các cửa khẩu đường bộ và đường thuỷ.</li>\n</ul>\n\n<h2>4. Đảm bảo bảo mật dữ liệu cá nhân</h2>\n<p>Trả lời quan ngại về bảo mật, Đại tá Nguyễn Bá Quân khẳng định: \"Toàn bộ dữ liệu hành khách được mã hoá đầu cuối, lưu trữ trên hệ thống của Bộ Công an theo tiêu chuẩn an ninh quốc gia. Dữ liệu chỉ được sử dụng cho mục đích bảo đảm an ninh quốc gia, trật tự an toàn xã hội theo đúng quy định của Luật An ninh mạng và Luật Bảo vệ dữ liệu cá nhân.\"</p>\n\n<blockquote>\"PAI là một bước tiến quan trọng trong việc hiện đại hoá công tác quản lý xuất nhập cảnh, đáp ứng yêu cầu hội nhập quốc tế, đồng thời bảo vệ an ninh quốc gia trong tình hình mới. Việt Nam là quốc gia thứ 6 trong khu vực Đông Nam Á triển khai hệ thống này, sau Singapore, Thái Lan, Malaysia, Indonesia và Philippines.\" — Đại tá Nguyễn Bá Quân, Phó Cục trưởng Cục A08.</blockquote>\n\n<h2>5. Hành khách cần lưu ý gì?</h2>\n<p>Cục A08 khuyến cáo công dân Việt Nam và người nước ngoài có kế hoạch nhập cảnh Việt Nam:</p>\n<ul>\n    <li>Khai báo thông tin chính xác khi mua vé máy bay (họ tên, số hộ chiếu, ngày sinh, quốc tịch).</li>\n    <li>Đảm bảo hộ chiếu còn hạn ít nhất 6 tháng và không bị hư hỏng.</li>\n    <li>Có thể đăng ký <strong>tài khoản Trusted Traveler</strong> qua app VNeID để được hưởng luồng nhập cảnh ưu tiên.</li>\n    <li>Liên hệ đường dây nóng <strong>069.2342593</strong> hoặc email <code>bandoc@mps.gov.vn</code> nếu có vướng mắc.</li>\n</ul>', 'Cục Quản lý xuất nhập cảnh (A08)', 42523, 1, 1, '2026-05-11 01:30:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(34, 3, 'Lai Châu: Công an xã Khổng Lào vận động thu hồi 11 khẩu súng tự chế từ Nhân dân, góp phần đảm bảo an ninh biên giới', 'lai-chau-cong-an-xa-khong-lao-van-dong-thu-hoi-11-khau-sung-tu-che-tu-nhan-dan-gop-phan-dam-bao-an-ninh-bien-gioi-101', '/images/posts/news-14.jpg', 'Trong tháng 4 và đầu tháng 5/2026, Công an xã Khổng Lào (huyện Phong Thổ, Lai Châu) đã vận động thành công 11 hộ dân tự giác giao nộp 11 khẩu súng tự chế các loại, góp phần đảm bảo an ninh trật tự vùng biên giới phía Bắc.', '<p>Ngày 11/5/2026, Công an xã Khổng Lào, huyện Phong Thổ, tỉnh Lai Châu chính thức công bố kết quả đợt vận động thu hồi vũ khí tự chế trong cộng đồng dân cư trong tháng 4 và đầu tháng 5 năm 2026. Tổng cộng <strong>11 khẩu súng kíp, súng săn tự chế</strong> đã được người dân tự nguyện giao nộp.</p>\n\n<h2>1. Bối cảnh và đặc thù địa bàn</h2>\n<p>Xã Khổng Lào là xã vùng cao biên giới của huyện Phong Thổ, có đường biên giới dài 12km giáp tỉnh Vân Nam (Trung Quốc). Toàn xã có 7 bản, hơn 4.200 nhân khẩu, chủ yếu là đồng bào dân tộc Mông, Dao, Thái sinh sống. Trong nhiều năm qua, do phong tục tập quán săn bắn, một số hộ dân vẫn tự chế và sử dụng súng kíp, súng săn cá nhân.</p>\n\n<h2>2. Phương thức vận động</h2>\n<p>Thực hiện Chỉ thị 38-CT/TW của Bộ Chính trị và Chỉ thị số 02/CT-BCA của Bộ trưởng Bộ Công an về tăng cường công tác quản lý, sử dụng vũ khí, vật liệu nổ, công cụ hỗ trợ; Công an xã Khổng Lào đã chủ động:</p>\n<ul>\n    <li>Tổ chức <strong>18 buổi họp dân</strong> tại các bản: Hô Bon, Pa Cheo, Lao Chải, Sàng Cải, Tả Phình, Pa Vây Sử và Khổng Lào.</li>\n    <li>Phát <strong>2.300 tờ rơi</strong> tuyên truyền pháp luật về quản lý vũ khí, vật liệu nổ, công cụ hỗ trợ bằng cả tiếng phổ thông và tiếng Mông.</li>\n    <li>Phối hợp với các già làng, trưởng bản, người có uy tín trong cộng đồng để vận động trực tiếp từng hộ.</li>\n    <li>Cam kết <strong>không truy cứu trách nhiệm hình sự</strong> đối với người tự nguyện giao nộp vũ khí trong thời gian vận động.</li>\n    <li>Hỗ trợ một phần kinh phí (300.000 đồng/khẩu súng giao nộp) để khuyến khích.</li>\n</ul>\n\n<h2>3. Kết quả cụ thể</h2>\n<p>Sau 6 tuần triển khai (từ 25/3 đến 10/5/2026), Công an xã Khổng Lào đã tiếp nhận và xử lý:</p>\n<ul>\n    <li><strong>11 khẩu súng kíp tự chế</strong> còn sử dụng được</li>\n    <li><strong>3 khẩu súng săn tự chế</strong> đã hư hỏng một phần</li>\n    <li><strong>Hơn 50 viên đạn các loại</strong> và 1,2kg thuốc súng đen</li>\n    <li><strong>4 con dao găm</strong> tự chế bằng thép quân dụng</li>\n</ul>\n<p>Toàn bộ tang vật đã được niêm phong, lập biên bản và bàn giao cho Phòng Cảnh sát quản lý hành chính về trật tự xã hội Công an tỉnh Lai Châu để tiêu huỷ theo đúng quy định.</p>\n\n<h2>4. Đánh giá và bài học kinh nghiệm</h2>\n<p>Trung tá Lò Văn Thái, Trưởng Công an xã Khổng Lào cho biết: <em>\"Kết quả này có được nhờ sự đồng thuận, ủng hộ cao của bà con. Quan trọng nhất là cách tiếp cận thân thiện, tôn trọng phong tục, dùng tiếng mẹ đẻ giải thích và đặc biệt là sự cam kết minh bạch về việc không truy cứu trách nhiệm với người tự giác giao nộp.\"</em></p>\n\n<blockquote>\"Vận động thu hồi vũ khí không chỉ là nhiệm vụ pháp lý mà còn là bảo vệ chính cuộc sống của bà con. Chỉ trong năm 2025, cả nước đã xảy ra 23 vụ chết người do súng tự chế gây ra — hầu hết là tai nạn trong gia đình.\" — Đại tá Mua A Chính, Phó Giám đốc Công an tỉnh Lai Châu.</blockquote>\n\n<h2>5. Tiếp tục mở rộng đợt vận động</h2>\n<p>Trên cơ sở thành công ban đầu, Công an tỉnh Lai Châu đã quyết định mở rộng đợt vận động ra toàn bộ <strong>8 huyện biên giới</strong>: Phong Thổ, Sìn Hồ, Mường Tè, Nậm Nhùn, Tân Uyên, Tam Đường, Than Uyên và TP. Lai Châu. Mục tiêu đến hết quý III/2026 sẽ thu hồi cơ bản toàn bộ vũ khí tự chế trong cộng đồng dân cư.</p>\n\n<p>Người dân có vũ khí, vật liệu nổ, công cụ hỗ trợ trái phép có thể liên hệ trực tiếp Công an xã, phường, thị trấn nơi cư trú để được hướng dẫn giao nộp. Đường dây nóng Công an tỉnh Lai Châu: <strong>069.2389.113</strong>.</p>', 'Công an tỉnh Lai Châu', 35198, 0, 0, '2026-05-11 07:00:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(35, 7, 'Lan toả nghĩa cử cao đẹp: Ngày hội hiến máu nhân đạo \"Giọt hồng nghĩa tình – Vì cuộc sống bình yên\" của Cảnh sát cơ động', 'lan-toa-nghia-cu-cao-dep-ngay-hoi-hien-mau-nhan-dao-giot-hong-nghia-tinh-vi-cuoc-song-binh-yen-cua-canh-sat-co-dong-102', '/images/posts/news-15.jpg', 'Hơn 500 cán bộ, chiến sĩ thuộc Bộ Tư lệnh Cảnh sát cơ động (K02) tham gia hiến máu, đóng góp gần 600 đơn vị máu cho ngân hàng máu phục vụ cấp cứu, điều trị bệnh nhân tại các bệnh viện trung ương và bệnh viện CAND.', '<p>Sáng 11/5/2026, tại trụ sở Bộ Tư lệnh Cảnh sát cơ động (số 47 Phạm Văn Đồng, Hà Nội), Ngày hội hiến máu tình nguyện \"Giọt hồng nghĩa tình – Vì cuộc sống bình yên\" đã được tổ chức trọng thể với sự tham gia của hơn <strong>500 cán bộ, chiến sĩ</strong> thuộc các đơn vị Cảnh sát cơ động.</p>\n\n<h2>1. Quy mô và đối tác tổ chức</h2>\n<p>Đây là chương trình thường niên do Bộ Tư lệnh Cảnh sát cơ động (K02) phối hợp với <strong>Viện Huyết học – Truyền máu Trung ương</strong> tổ chức, với mục tiêu góp phần giải quyết tình trạng thiếu máu phục vụ cấp cứu và điều trị bệnh nhân, đặc biệt là tại các bệnh viện trung ương trên địa bàn Hà Nội.</p>\n<p>Đến tham dự và động viên có Trung tướng Phạm Quốc Hùng – Phó Tư lệnh Bộ Tư lệnh Cảnh sát cơ động; PGS.TS Trần Thị Anh Hồng – Phó Viện trưởng Viện Huyết học – Truyền máu Trung ương; đại diện Tổng cục Chính trị CAND và Đoàn Thanh niên Cộng sản Hồ Chí Minh CAND.</p>\n\n<h2>2. Kết quả hiến máu</h2>\n<p>Sau 4 giờ tổ chức (từ 7h30 đến 11h30), kết quả thu được rất khả quan:</p>\n<ul>\n    <li><strong>517 cán bộ, chiến sĩ</strong> đăng ký tham gia (vượt chỉ tiêu 17%)</li>\n    <li><strong>492 người</strong> đủ điều kiện hiến máu sau khám sàng lọc</li>\n    <li>Thu được <strong>596 đơn vị máu</strong> (trong đó 80% là túi 350ml, 20% là túi 250ml)</li>\n    <li>Đặc biệt có <strong>23 chiến sĩ</strong> đã hiến máu trên 10 lần, được trao Kỷ niệm chương \"Vì sự nghiệp nhân đạo\"</li>\n</ul>\n<p>Toàn bộ số máu thu được sẽ được chuyển ngay đến Bệnh viện Bạch Mai, Việt Đức, K Trung ương, Bệnh viện 198 và 19-8 (bệnh viện CAND).</p>\n\n<h2>3. Tinh thần phục vụ Nhân dân</h2>\n<p>Trung tướng Phạm Quốc Hùng phát biểu khai mạc:</p>\n<blockquote>\"Mỗi giọt máu cho đi, một cuộc đời ở lại. Đây không chỉ là nghĩa cử nhân văn cao đẹp mà còn thể hiện tinh thần phục vụ Nhân dân vô điều kiện của người chiến sĩ Công an nhân dân. Truyền thống \'Vì Nhân dân phục vụ\' của chúng ta không chỉ được thể hiện qua công tác bảo vệ an ninh, mà còn qua những hành động thiết thực, gần gũi như hôm nay.\"</blockquote>\n\n<p>Trung uý <strong>Nguyễn Văn Đạt</strong>, Tiểu đoàn 1, Trung đoàn CSCĐ thủ đô — người hiến máu lần thứ 12 chia sẻ: <em>\"Lần đầu tôi hiến máu năm 2018, khi còn là học viên Học viện CSND. Đến nay đã 12 lần, mỗi lần đều thấy hạnh phúc vì mình đã đóng góp được điều gì đó cho cộng đồng. Mỗi đơn vị máu có thể cứu được 3 người – tôi đã gián tiếp cứu sống 36 người. Đây là phần thưởng lớn nhất mà nghề Công an mang lại cho tôi.\"</em></p>\n\n<h2>4. Hoạt động nhân đạo thường niên</h2>\n<p>Trong giai đoạn 2021-2025, Bộ Tư lệnh CSCĐ đã tổ chức 15 đợt hiến máu, thu được <strong>hơn 7.800 đơn vị máu</strong>, đóng góp tích cực vào việc giải quyết tình trạng thiếu máu của ngành y tế. Bộ Tư lệnh K02 đã 3 lần được Trung ương Hội Chữ thập đỏ Việt Nam tặng Bằng khen.</p>\n\n<h2>5. Người dân có thể tham gia hiến máu thế nào?</h2>\n<p>Theo PGS.TS Trần Thị Anh Hồng, Việt Nam cần khoảng <strong>2,5 triệu đơn vị máu mỗi năm</strong> để đáp ứng nhu cầu cấp cứu và điều trị, nhưng hiện chỉ mới đáp ứng được khoảng 85%. Người dân có thể tham gia hiến máu tự nguyện tại Viện Huyết học – Truyền máu Trung ương (số 5 Phạm Văn Bạch, Cầu Giấy, Hà Nội), Trung tâm Truyền máu Chợ Rẫy (TP.HCM), các Trung tâm Huyết học 63 tỉnh thành, hoặc đăng ký lịch qua app \"Hiến máu\" và hotline <strong>0961.224.488</strong>.</p>', 'Bộ Tư lệnh Cảnh sát cơ động (K02)', 14502, 1, 0, '2026-05-11 04:00:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(36, 9, 'Tuyên Quang cảnh báo thủ đoạn \"nhờ chuyển tiền hộ\" lừa đảo chiếm đoạt hàng tỷ đồng — Cẩm nang nhận diện và phòng tránh', 'tuyen-quang-canh-bao-thu-doan-nho-chuyen-tien-ho-lua-dao-chiem-doat-hang-ty-dong-cam-nang-nhan-dien-va-phong-tranh-103', '/images/posts/news-16.png', 'Cơ quan Công an tỉnh Tuyên Quang cảnh báo người dân về thủ đoạn lừa đảo mới: đối tượng giả là người quen, đồng nghiệp nhờ chuyển tiền hộ vào tài khoản \"đối tác\". Đã có 7 nạn nhân trình báo bị chiếm đoạt 850 triệu đồng chỉ trong 2 tuần.', '<p>Ngày 11/5/2026, Cơ quan Cảnh sát điều tra Công an tỉnh Tuyên Quang đã ra cảnh báo khẩn cấp về thủ đoạn lừa đảo \"nhờ chuyển tiền hộ\" đang gia tăng đáng báo động trên địa bàn. Chỉ trong 2 tuần đầu tháng 5/2026, đã có <strong>7 nạn nhân</strong> trình báo bị chiếm đoạt tổng cộng hơn <strong>850 triệu đồng</strong> bằng phương thức này.</p>\n\n<h2>1. Cách thức lừa đảo tinh vi</h2>\n<p>Qua điều tra ban đầu, lực lượng An ninh mạng Công an tỉnh Tuyên Quang xác định các đối tượng lừa đảo hoạt động theo quy trình bài bản, có sự phân công vai trò:</p>\n\n<h3>Bước 1: Thu thập thông tin nạn nhân</h3>\n<p>Đối tượng đánh cắp ảnh đại diện, thông tin cá nhân từ Facebook, Zalo của người dân — tập trung vào những người có quan hệ rộng (chủ doanh nghiệp, viên chức, người làm trong ngành tài chính).</p>\n\n<h3>Bước 2: Tạo tài khoản giả mạo</h3>\n<p>Đối tượng lập tài khoản Zalo/Facebook giả với:</p>\n<ul>\n    <li>Ảnh đại diện giống hệt người thật</li>\n    <li>Tên đầy đủ giống hệt (chỉ thêm/bớt dấu chấm hoặc khoảng trắng)</li>\n    <li>Profile có vài bài viết \"cũ\" để tạo độ tin cậy</li>\n    <li>Thêm các bạn chung của nạn nhân để làm tăng tin tưởng</li>\n</ul>\n\n<h3>Bước 3: Tiếp cận và lừa đảo</h3>\n<ol>\n    <li>Mở đầu thân mật \"Lâu rồi không gặp\", \"Còn nhớ tao không?\"</li>\n    <li>Kể chuyện đang ở nước ngoài hoặc đang trong cuộc họp quan trọng, không tiện chuyển khoản trực tiếp</li>\n    <li>Nhờ \"chuyển hộ 50-200 triệu vào tài khoản đối tác\", hứa sẽ chuyển trả ngay</li>\n    <li>Cung cấp số tài khoản đích (thường là tài khoản đã được mua/thuê người đứng tên)</li>\n    <li>Nếu nạn nhân do dự, đối tượng gọi video qua app, nhưng cố tình \"lag\" hoặc cắt sớm</li>\n    <li>Sau khi nhận được tiền → cắt liên lạc, xoá tài khoản</li>\n</ol>\n\n<h2>2. Các vụ điển hình tại Tuyên Quang</h2>\n<ul>\n    <li><strong>Vụ 1 (29/4/2026):</strong> Anh L.T.H (43 tuổi, TP. Tuyên Quang) bị mất 350 triệu khi \"bạn cũ\" nhờ chuyển hộ tiền hàng.</li>\n    <li><strong>Vụ 2 (3/5/2026):</strong> Chị N.T.M (38 tuổi, huyện Yên Sơn) bị mất 180 triệu, đối tượng giả mạo em chồng đang ở Nhật Bản.</li>\n    <li><strong>Vụ 3 (5/5/2026):</strong> Ông T.V.T (52 tuổi, huyện Sơn Dương) bị mất 120 triệu, đối tượng giả mạo bạn học cũ đại học.</li>\n    <li>Các vụ còn lại từ 50-100 triệu đồng/vụ.</li>\n</ul>\n<p>Đáng chú ý, các vụ đều có điểm chung: đối tượng đều tự xưng đang ở nước ngoài (Nhật Bản, Hàn Quốc, Đài Loan) và \"không tiện dùng banking quốc tế\".</p>\n\n<h2>3. Dấu hiệu nhận biết</h2>\n<p>Trung tá Nguyễn Đình Cường, Đội trưởng Đội An ninh mạng Công an tỉnh Tuyên Quang lưu ý:</p>\n<blockquote>\"Tất cả các trường hợp đều có chung 4 dấu hiệu: <strong>(1)</strong> Tin nhắn từ tài khoản \'lạ\' nhưng tên giống người quen; <strong>(2)</strong> Yêu cầu chuyển tiền gấp, có sức ép thời gian; <strong>(3)</strong> Số tài khoản nhận tiền không trùng tên người gửi; <strong>(4)</strong> Không gọi điện thoại trực tiếp được mà chỉ nhắn tin.\"</blockquote>\n\n<h2>4. Khuyến cáo của cơ quan Công an</h2>\n<ul>\n    <li><strong>LUÔN gọi điện trực tiếp xác minh</strong> khi có yêu cầu chuyển tiền, kể cả từ người thân quen — gọi vào số đã lưu trong danh bạ, KHÔNG gọi vào số mới gửi qua tin nhắn.</li>\n    <li><strong>Không chuyển tiền</strong> cho tài khoản không trùng tên người yêu cầu (ví dụ: bạn tên Nguyễn Văn A nhưng số tài khoản đề tên Trần Thị B).</li>\n    <li><strong>Hỏi câu hỏi riêng tư</strong> chỉ người thật biết (ví dụ: \"Lần cuối chúng mình gặp nhau ở đâu?\")</li>\n    <li>Cảnh giác với <strong>các yêu cầu gấp gáp</strong> — kẻ lừa đảo luôn tạo áp lực thời gian.</li>\n    <li>Đăng ký <strong>tài khoản VNeID</strong> để tăng xác thực khi giao dịch.</li>\n</ul>\n\n<h2>5. Nếu đã chuyển tiền, làm gì ngay?</h2>\n<p>Trong vòng <strong>30 phút đầu tiên</strong> sau khi chuyển nhầm:</p>\n<ol>\n    <li>Gọi ngay đường dây nóng ngân hàng yêu cầu <strong>tạm khoá giao dịch</strong> phía tài khoản nhận.</li>\n    <li>Đến trụ sở Công an gần nhất trình báo và lập biên bản.</li>\n    <li>Cung cấp đầy đủ chứng cứ: chụp màn hình tin nhắn, sao kê giao dịch, ảnh tài khoản đối tượng.</li>\n    <li>Báo qua hotline An ninh mạng Bộ Công an: <strong>069.2348560</strong></li>\n    <li>Gọi <strong>113</strong> nếu cần can thiệp khẩn cấp.</li>\n</ol>\n<p>Cơ quan Công an khẳng định sẽ phối hợp chặt chẽ với các ngân hàng và đơn vị nghiệp vụ để truy vết, thu hồi tài sản cho người dân nếu được trình báo sớm.</p>', 'Công an tỉnh Tuyên Quang', 6111, 0, 1, '2026-05-11 09:30:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(37, 4, 'Quảng Ninh: Khởi tố 3 đối tượng cầm đầu đường dây lừa đảo chiếm đoạt tài sản trên không gian mạng, gần 45 tỷ đồng', 'quang-ninh-khoi-to-3-doi-tuong-cam-dau-duong-day-lua-dao-chiem-doat-tai-san-tren-khong-gian-mang-gan-45-ty-dong-104', '/images/posts/news-17.png', 'Phòng An ninh mạng và Phòng chống tội phạm sử dụng công nghệ cao Công an tỉnh Quảng Ninh đã khởi tố bị can đối với 3 đối tượng cầm đầu đường dây lừa đảo qua hình thức \"đầu tư chứng khoán quốc tế\", chiếm đoạt 45 tỷ đồng từ 120 nạn nhân tại 18 tỉnh.', '<p>Ngày 9/5/2026, Cơ quan Cảnh sát điều tra Công an tỉnh Quảng Ninh đã tống đạt các quyết định khởi tố bị can, lệnh tạm giam đối với <strong>3 đối tượng</strong> cầm đầu một đường dây lừa đảo chiếm đoạt tài sản quy mô lớn trên không gian mạng. Bước đầu xác định nhóm này đã chiếm đoạt gần <strong>45 tỷ đồng</strong> từ ít nhất <strong>120 nạn nhân</strong> tại 18 tỉnh, thành phố trong cả nước.</p>\n\n<h2>1. Các đối tượng bị khởi tố</h2>\n<ul>\n    <li><strong>Nguyễn V.T</strong> (32 tuổi, trú phường Bãi Cháy, TP. Hạ Long) — Cầm đầu, vai trò tổng chỉ huy</li>\n    <li><strong>Lê T.H</strong> (28 tuổi, trú Bãi Cháy, TP. Hạ Long) — Quản trị hệ thống IT, lập trình các sàn giả</li>\n    <li><strong>Phạm M.D</strong> (35 tuổi, trú TP. Cẩm Phả) — Phụ trách đội ngũ \"chuyên gia tư vấn\" dụ dỗ nạn nhân</li>\n</ul>\n<p>Cả 3 đối tượng bị khởi tố về tội \"Lừa đảo chiếm đoạt tài sản\" theo Điều 174 và \"Sử dụng mạng máy tính, mạng viễn thông để thực hiện hành vi chiếm đoạt tài sản\" theo Điều 290 Bộ luật Hình sự năm 2015 (sửa đổi 2017).</p>\n\n<h2>2. Quá trình triệt phá</h2>\n<p>Đại tá Lê Quang Hùng, Trưởng Phòng An ninh mạng và Phòng chống tội phạm sử dụng công nghệ cao Công an tỉnh Quảng Ninh cho biết, vụ án bắt đầu từ đơn trình báo của ông T.V.M (54 tuổi, TP. Hạ Long) vào cuối tháng 2/2026 — nạn nhân bị mất 2,8 tỷ đồng sau 3 tháng \"đầu tư\" trên một sàn forex giả mạo.</p>\n<p>Sau hơn 2 tháng điều tra, lực lượng đã:</p>\n<ul>\n    <li>Truy vết, phân tích <strong>3 máy chủ đặt tại Hồng Kông và Singapore</strong> mà các đối tượng thuê để vận hành các sàn giả.</li>\n    <li>Phối hợp với 14 ngân hàng để lần ra dòng tiền qua hơn <strong>200 tài khoản trung gian</strong>.</li>\n    <li>Khám xét 5 địa điểm tại Quảng Ninh, Hà Nội, TP. HCM.</li>\n    <li>Thu giữ tang vật trị giá lớn (xem mục 4).</li>\n</ul>\n\n<h2>3. Phương thức hoạt động của đường dây</h2>\n<p>Theo điều tra, nhóm đã thiết lập <strong>3 sàn giao dịch chứng khoán/forex quốc tế giả mạo</strong>: \"GoldenTrade Pro\", \"AsiaFX Premium\", \"SmartInvest VIP\".</p>\n\n<h3>Quy trình dụ dỗ nạn nhân</h3>\n<ol>\n    <li><strong>Quảng cáo trên Facebook, TikTok, YouTube:</strong> đăng hình ảnh cuộc sống xa hoa, lái xe sang, biệt thự — gắn caption \"Tôi đã đổi đời nhờ đầu tư forex\".</li>\n    <li><strong>Tạo nhóm Telegram/Zalo</strong> \"Cộng đồng nhà đầu tư VIP\" có hàng nghìn thành viên (chủ yếu tài khoản ảo).</li>\n    <li>\"Chuyên gia\" hướng dẫn nạn nhân tạo tài khoản trên sàn giả, nạp 5-10 triệu để \"thử nghiệm\".</li>\n    <li>Hệ thống <strong>cho thắng liên tục</strong> ở các giao dịch đầu, lợi nhuận 15-30%/ngày.</li>\n    <li>Sau 1-2 tuần, dụ dỗ nạn nhân nạp <strong>500 triệu – vài tỷ đồng</strong> để \"đầu tư lớn\".</li>\n    <li>Khi nạn nhân muốn rút tiền: hệ thống báo \"lỗi xác thực KYC\", yêu cầu nạp thêm 30% giá trị tài khoản để \"kích hoạt\".</li>\n    <li>Nạn nhân càng nạp, hệ thống càng \"đóng băng\" — đến khi cạn tiền, các đối tượng cắt liên lạc.</li>\n</ol>\n\n<h2>4. Tang vật thu giữ</h2>\n<ul>\n    <li><strong>2,8 tỷ đồng tiền mặt</strong></li>\n    <li><strong>6 ô tô hạng sang</strong> trị giá hơn 35 tỷ đồng (Mercedes G63, Lexus LX600, Porsche Cayenne, BMW X7, Range Rover, Audi Q8)</li>\n    <li>Hơn <strong>3kg vàng miếng SJC</strong> (tương đương ~6 tỷ đồng)</li>\n    <li>Sổ đỏ <strong>4 căn nhà</strong> tại Hạ Long và Hà Nội (tổng giá trị ~40 tỷ đồng)</li>\n    <li>15 máy tính chứa dữ liệu khách hàng</li>\n    <li>Hơn 80 điện thoại các loại đang sử dụng để giao tiếp với nạn nhân</li>\n</ul>\n<p>Tổng giá trị tang vật ước tính trên <strong>85 tỷ đồng</strong> — đã được kê biên để phục vụ điều tra và thu hồi cho các bị hại.</p>\n\n<h2>5. Khuyến cáo của cơ quan Công an</h2>\n<blockquote>\"Bộ Công an khẳng định <strong>CHƯA cấp phép cho bất kỳ sàn forex, sàn chứng khoán quốc tế nào</strong> hoạt động tại Việt Nam. Mọi sàn quảng cáo về \'đầu tư forex\', \'binary option\', \'tiền điện tử với lãi suất cam kết\' đều có dấu hiệu lừa đảo. Đề nghị Nhân dân tuyệt đối cảnh giác, không tham gia.\" — Đại tá Lê Quang Hùng.</blockquote>\n\n<p>Các dấu hiệu lừa đảo cần đặc biệt cảnh giác:</p>\n<ul>\n    <li>Cam kết lợi nhuận trên <strong>15%/năm</strong> (lãi suất ngân hàng cao nhất ~6-7%/năm)</li>\n    <li>\"Chuyên gia\" trẻ tuổi nhưng \"thành công sớm\" với tài sản khủng</li>\n    <li>Mời gọi qua Telegram, Zalo \"nhóm VIP\"</li>\n    <li>Yêu cầu nạp thêm tiền để \"rút\" lợi nhuận</li>\n    <li>Sàn không có giấy phép của Uỷ ban Chứng khoán Nhà nước Việt Nam</li>\n</ul>\n\n<h2>6. Trình báo và đầu mối hỗ trợ</h2>\n<p>Người dân nghi ngờ là nạn nhân hoặc có thông tin về đường dây này, vui lòng liên hệ:</p>\n<ul>\n    <li>Phòng An ninh mạng Công an tỉnh Quảng Ninh: <strong>0203.382.0113</strong></li>\n    <li>Cục An ninh mạng (A05) Bộ Công an: <strong>069.2348560</strong></li>\n    <li>Đường dây nóng 113 (toàn quốc)</li>\n    <li>Email: <code>bandoc@mps.gov.vn</code></li>\n</ul>', 'Công an tỉnh Quảng Ninh', 35458, 1, 1, '2026-05-09 12:00:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL);
INSERT INTO `posts` (`id`, `category_id`, `title`, `slug`, `thumbnail`, `excerpt`, `content`, `author`, `views`, `is_featured`, `is_hot`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(38, 1, 'Thượng tướng Nguyễn Văn Long kiểm tra tiến độ xây dựng Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần — Công trình 85 tỷ đồng phục vụ học sinh vùng cao Lai Châu', 'thuong-tuong-nguyen-van-long-kiem-tra-tien-do-xay-dung-truong-pho-thong-dan-toc-noi-tru-lien-cap-pa-tan-cong-trinh-85-ty-dong-phuc-vu-hoc-sinh-vung-cao-lai-chau-105', '/images/posts/news-18.jpg', 'Sáng 9/5/2026, Đoàn công tác Bộ Công an do Thượng tướng Nguyễn Văn Long, Thứ trưởng dẫn đầu đã đến kiểm tra tiến độ xây dựng Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần, huyện Sìn Hồ, tỉnh Lai Châu — công trình do Bộ Công an hỗ trợ xây dựng.', '<p>Sáng 9/5/2026, Đoàn công tác Bộ Công an do Thượng tướng <strong>Nguyễn Văn Long</strong>, Uỷ viên Trung ương Đảng, Uỷ viên Ban Thường vụ Đảng uỷ Công an Trung ương, Thứ trưởng Bộ Công an dẫn đầu đã đến kiểm tra tiến độ xây dựng <strong>Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần</strong>, xã Pa Tần, huyện Sìn Hồ, tỉnh Lai Châu.</p>\n<p>Cùng đi có Trung tướng Phạm Văn Sỹ — Cục trưởng Cục Công tác Đảng và Công tác chính trị; lãnh đạo Cục Hậu cần; đại diện Tỉnh uỷ, UBND tỉnh Lai Châu; lãnh đạo Công an tỉnh Lai Châu và Sở Giáo dục và Đào tạo tỉnh.</p>\n\n<h2>1. Quy mô và mục tiêu của công trình</h2>\n<p>Trường Phổ thông Dân tộc nội trú liên cấp Pa Tần được khởi công ngày 15/8/2025, do Bộ Công an hỗ trợ kinh phí xây dựng <strong>gần 85 tỷ đồng</strong> từ nguồn xã hội hoá và ngân sách phối hợp. Đây là một trong 12 công trình giáo dục thuộc Chương trình \"Bộ Công an đồng hành cùng vùng cao\" giai đoạn 2021-2026.</p>\n\n<h3>Quy mô đầu tư</h3>\n<ul>\n    <li><strong>Diện tích:</strong> 4,2 hecta tại trung tâm xã Pa Tần</li>\n    <li><strong>Quy mô:</strong> 24 lớp học (12 lớp tiểu học + 8 lớp THCS + 4 lớp THPT)</li>\n    <li><strong>Sức chứa:</strong> 600 học sinh nội trú</li>\n    <li><strong>Cấu trúc:</strong> 1 nhà học 3 tầng, 2 khu ký túc xá 4 tầng (nam/nữ), 1 nhà ăn 800 chỗ, 1 sân thể thao đa năng, 1 sân vận động 7.000m²</li>\n    <li><strong>Trang thiết bị:</strong> 8 phòng thí nghiệm, 2 phòng máy tính (60 máy), thư viện 5.000 đầu sách</li>\n</ul>\n\n<h2>2. Tiến độ thi công hiện tại</h2>\n<p>Sau 9 tháng thi công, đến nay công trình đã hoàn thành <strong>65% khối lượng</strong>:</p>\n<ul>\n    <li>✅ Nhà học chính: hoàn thành phần thô, đang trát tường, lắp cửa (đạt 80%)</li>\n    <li>✅ Khu ký túc xá nam: hoàn thành phần thô (đạt 75%)</li>\n    <li>🔄 Khu ký túc xá nữ: đang đổ sàn tầng 3 (đạt 55%)</li>\n    <li>🔄 Nhà ăn: đang xây tường (đạt 45%)</li>\n    <li>🔄 Sân thể thao: đang san nền (đạt 30%)</li>\n    <li>⏳ Hệ thống cấp thoát nước, điện: dự kiến hoàn thành trong tháng 7-8/2026</li>\n</ul>\n\n<h2>3. Chỉ đạo của Thứ trưởng</h2>\n<p>Sau khi nghe báo cáo, Thứ trưởng Nguyễn Văn Long đã trực tiếp đi kiểm tra từng hạng mục công trình, kiểm tra chất lượng bê tông, gạch xây và các vật liệu khác.</p>\n<blockquote>\"Đây là công trình mang ý nghĩa nhân văn sâu sắc — không chỉ là một ngôi trường mà còn là biểu tượng cam kết của Bộ Công an với đồng bào các dân tộc thiểu số vùng biên giới. Tôi yêu cầu đơn vị thi công <strong>tuyệt đối đảm bảo chất lượng</strong>, không vì áp lực tiến độ mà bớt xén. Mỗi đứa trẻ học ở đây phải được học trong môi trường an toàn, hiện đại, đầy đủ tiện nghi nhất.\" — Thượng tướng Nguyễn Văn Long.</blockquote>\n\n<p>Thứ trưởng đặt ra 5 yêu cầu cụ thể:</p>\n<ol>\n    <li><strong>Đảm bảo chất lượng:</strong> tuân thủ nghiêm tiêu chuẩn xây dựng, kiểm tra vật liệu đầu vào.</li>\n    <li><strong>Đảm bảo tiến độ:</strong> phấn đấu khánh thành vào ngày 5/9/2026 (khai giảng năm học mới).</li>\n    <li><strong>Đảm bảo an toàn lao động:</strong> không để xảy ra tai nạn lao động.</li>\n    <li><strong>Phối hợp địa phương:</strong> Công an tỉnh Lai Châu hỗ trợ đảm bảo an ninh khu vực công trường.</li>\n    <li><strong>Chuẩn bị nhân lực giáo viên:</strong> Sở GD&ĐT chuẩn bị 45 giáo viên đảm bảo chất lượng giảng dạy.</li>\n</ol>\n\n<h2>4. Ý nghĩa với đồng bào vùng cao</h2>\n<p>Xã Pa Tần là xã đặc biệt khó khăn, có 95% dân số là đồng bào dân tộc Mông, Dao, Hà Nhì. Trước đây, học sinh phải đi 25-40km đến trường ở trung tâm huyện Sìn Hồ — nhiều em phải nghỉ học vì khoảng cách quá xa.</p>\n\n<p>Em <strong>Lò Văn Páo</strong>, học sinh lớp 7, dân tộc Mông, hiện đang học tại trường tạm với điều kiện thiếu thốn, chia sẻ: <em>\"Em rất vui khi sắp có trường mới to đẹp ngay tại xã. Em sẽ không phải ở nhờ nhà người quen ở thị trấn, không phải xa bố mẹ. Em hứa sẽ học thật giỏi để không phụ lòng các chú công an.\"</em></p>\n\n<p>Ông <strong>Mua A Sáng</strong>, Bí thư Đảng uỷ xã Pa Tần xúc động: <em>\"Bà con dân tộc chúng tôi rất biết ơn các đồng chí Công an. Nhiều năm qua, đường được trải nhựa, có điện lưới, có sóng điện thoại — đều nhờ Bộ Công an và Chính phủ hỗ trợ. Nay có thêm ngôi trường này, con em chúng tôi sẽ được học hành tử tế, sẽ có tương lai sáng lạn hơn.\"</em></p>\n\n<h2>5. Chương trình \"Bộ Công an đồng hành cùng vùng cao\"</h2>\n<p>Tính đến tháng 5/2026, Chương trình đã hỗ trợ xây dựng/nâng cấp:</p>\n<ul>\n    <li><strong>12 trường học</strong> tại Lai Châu, Sơn La, Điện Biên, Cao Bằng, Hà Giang, Quảng Trị, Đắk Lắk, Đắk Nông, Kon Tum, Gia Lai, Lâm Đồng, Bình Phước</li>\n    <li><strong>8 trạm y tế xã</strong></li>\n    <li><strong>45km đường liên thôn</strong> bằng bê tông</li>\n    <li><strong>18 cây cầu</strong> bê tông vĩnh cửu</li>\n    <li>Tổng kinh phí huy động <strong>hơn 850 tỷ đồng</strong></li>\n</ul>\n<p>Chương trình sẽ tiếp tục được triển khai trong giai đoạn 2026-2031 với mục tiêu hỗ trợ thêm 20 trường học, 15 trạm y tế và các hạng mục hạ tầng thiết yếu tại các xã đặc biệt khó khăn.</p>', 'Cổng TTĐT Bộ Công an', 5893, 1, 0, '2026-05-09 09:00:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(39, 7, 'Hà Nội: Lực lượng Công an kịp thời cứu nam thanh niên có ý định tự tử trên cầu Nhật Tân — Câu chuyện 40 phút thuyết phục cứu sống một sinh mệnh', 'ha-noi-luc-luong-cong-an-kip-thoi-cuu-nam-thanh-nien-co-y-dinh-tu-tu-tren-cau-nhat-tan-cau-chuyen-40-phut-thuyet-phuc-cuu-song-mot-sinh-menh-106', '/images/posts/news-19.png', 'Khoảng 22h15 ngày 8/5/2026, Tổ tuần tra Đội Cảnh sát hình sự Công an quận Tây Hồ phối hợp Công an phường Phú Thượng đã kịp thời can thiệp, cứu được một nam thanh niên 23 tuổi đang có ý định nhảy cầu Nhật Tân sau gần 40 phút thuyết phục.', '<p>Vào hồi 22h15 ngày 8/5/2026, Đội Cảnh sát hình sự Công an quận Tây Hồ phối hợp Công an phường Phú Thượng (Hà Nội) nhận được tin báo từ người dân về một nam thanh niên đứng trên thành cầu Nhật Tân (đoạn giữa cầu, hướng đi quận Đông Anh) có biểu hiện bất thường, có khả năng tự tử.</p>\n\n<h2>1. Diễn biến vụ việc</h2>\n<p>Ngay khi nhận tin báo, Đại uý <strong>Nguyễn Văn Thành</strong>, Đội Cảnh sát hình sự cùng Trung uý <strong>Phạm Anh Quân</strong>, Công an phường Phú Thượng và lực lượng tuần tra giao thông đã có mặt tại hiện trường sau 7 phút di chuyển.</p>\n<p>Tại hiện trường, nam thanh niên N.V.M (23 tuổi, sinh viên năm cuối một trường đại học tại Hà Nội) đang đứng trên thành cầu, một chân đã đặt ra ngoài lan can, tâm trạng kích động. Khi nhìn thấy lực lượng Công an, M càng hoảng loạn và yêu cầu \"không ai được lại gần\".</p>\n\n<h2>2. Quá trình thuyết phục</h2>\n<p>Nhận thấy tình huống nguy hiểm, Đại uý Nguyễn Văn Thành — người từng được đào tạo về tâm lý học khủng hoảng tại Học viện CSND — đã quyết định trực tiếp tiếp cận thuyết phục.</p>\n<blockquote>\"Tôi để vũ khí lại cho đồng đội, gỡ áo phản quang, tiếp cận chậm rãi và giữ khoảng cách 3 mét. Việc đầu tiên là làm cho bạn ấy bình tĩnh, không cảm thấy bị uy hiếp. Tôi giới thiệu mình là \'anh Thành, có thể anh nghe em chia sẻ một chút được không?\'. Suốt 40 phút, tôi không hỏi tại sao bạn ấy lên đây, chỉ kể chuyện của mình, chia sẻ về những lúc tôi cũng từng khó khăn...\" — Đại uý Nguyễn Văn Thành.</blockquote>\n\n<h3>Các giai đoạn thuyết phục</h3>\n<ol>\n    <li><strong>Phút 0-10:</strong> Đại uý Thành lắng nghe M nói về những áp lực: thi cuối kỳ trượt, gia đình kỳ vọng lớn, bố mẹ đầu tư rất nhiều, cảm thấy có lỗi.</li>\n    <li><strong>Phút 10-20:</strong> Đại uý kể về chính bản thân — từng là một học viên cảnh sát suýt bị đuổi học vì thi rớt môn năm 2 — và đã vượt qua thế nào.</li>\n    <li><strong>Phút 20-30:</strong> Khuyến khích M nghĩ về mẹ — mẹ đã sinh ra mình, nuôi dạy 23 năm, sẽ đau đớn như thế nào nếu mất con. M bắt đầu khóc.</li>\n    <li><strong>Phút 30-40:</strong> Đại uý đề nghị \"anh em mình ngồi xuống thành cầu, không đứng nữa, có gì cùng giải quyết\". M đồng ý ngồi xuống. Sau 2 phút, lực lượng đã nhẹ nhàng đưa được M qua hàng rào bảo vệ về phía an toàn.</li>\n</ol>\n<p>Toàn bộ quá trình diễn ra trong gần <strong>40 phút</strong>, với sự phối hợp căng thẳng của 12 cán bộ chiến sĩ giữ trật tự giao thông, ngăn người tò mò tiếp cận, đảm bảo không gian yên tĩnh cho cuộc thuyết phục.</p>\n\n<h2>3. Hỗ trợ tâm lý sau sự việc</h2>\n<p>Sau khi đưa M về trụ sở Công an phường Phú Thượng, lực lượng đã cho M uống nước ấm, ăn mì tôm (vì M đã không ăn cả ngày); liên hệ với phụ huynh tại quê (Thanh Hoá); mời chuyên gia tâm lý từ Bệnh viện Tâm thần Hà Nội đến hỗ trợ; trao đổi với nhà trường về tình hình M.</p>\n<p>Khoảng 4h sáng 9/5, bố mẹ M đã đến Hà Nội. Trong cuộc gặp đầy nước mắt, bố M — một nông dân — đã ôm con và xin lỗi vì \"đặt áp lực quá lớn\". M cũng đã hứa sẽ điều trị tâm lý và tiếp tục học tập.</p>\n\n<h2>4. Lời chia sẻ của Đại uý Nguyễn Văn Thành</h2>\n<blockquote>\"Đây không phải lần đầu tôi gặp tình huống tương tự — đã có 4 lần trong sự nghiệp. Mỗi lần đều là một câu chuyện khác nhau, nhưng có chung một điều: bạn trẻ nào đứng ở đó cũng đang cô đơn, cảm thấy không ai hiểu mình. Lực lượng Công an không chỉ làm nhiệm vụ giữ gìn an ninh trật tự — chúng tôi còn là người lắng nghe, là chỗ dựa cho bất kỳ ai trong khoảnh khắc tăm tối nhất của cuộc đời.\" — Đại uý Nguyễn Văn Thành.</blockquote>\n\n<h2>5. Khuyến cáo về sức khoẻ tâm thần</h2>\n<p>Theo PGS.TS Nguyễn Văn Tuấn, Phó Giám đốc Bệnh viện Tâm thần Hà Nội, mỗi năm Việt Nam có khoảng <strong>40.000 ca tự tử</strong>, trong đó hơn 60% là người trẻ dưới 35 tuổi. Áp lực học tập, công việc, mối quan hệ xã hội là những nguyên nhân chính.</p>\n\n<h3>Dấu hiệu cần chú ý ở người thân</h3>\n<ul>\n    <li>Thay đổi tâm trạng đột ngột, ít nói chuyện</li>\n    <li>Mất ngủ kéo dài, mệt mỏi</li>\n    <li>Nói về cái chết, \"không còn ai cần đến mình\"</li>\n    <li>Cho đi đồ vật yêu thích, viết \"lời cuối\"</li>\n    <li>Cô lập bản thân khỏi bạn bè, gia đình</li>\n</ul>\n\n<h3>Đường dây nóng hỗ trợ tâm lý 24/7</h3>\n<ul>\n    <li><strong>1900.633.733</strong> — Trung tâm Tâm lý học ứng dụng (Hà Nội)</li>\n    <li><strong>1900.292.196</strong> — Đường dây nóng phòng chống tự tử (toàn quốc)</li>\n    <li><strong>113</strong> — Khẩn cấp Công an</li>\n    <li><strong>115</strong> — Cấp cứu y tế</li>\n</ul>\n<p>Khi gặp người có ý định tự tử trên cầu, trên cao, vui lòng <strong>không tiếp cận một mình</strong>, gọi ngay 113 và giữ khoảng cách an toàn cho đến khi lực lượng chuyên nghiệp đến.</p>', 'Công an thành phố Hà Nội', 43272, 0, 0, '2026-05-09 01:00:00', '2026-05-11 02:31:09', '2026-05-11 14:33:17', NULL),
(40, 5, 'VNeID 2.0: Tích hợp 47 dịch vụ công, đạt mốc 55 triệu tài khoản kích hoạt — Cổng vào thế giới số của công dân Việt Nam', 'vneid-20-tich-hop-47-dich-vu-cong-dat-moc-55-trieu-tai-khoan-kich-hoat-cong-vao-the-gioi-so-cua-cong-dan-viet-nam-107', '/images/posts/news-20.jpg', 'Ứng dụng VNeID phiên bản 2.0 chính thức ra mắt với 47 dịch vụ công tích hợp, đạt 55 triệu tài khoản định danh điện tử kích hoạt tính đến ngày 10/5/2026. Đây là nền tảng cốt lõi của Đề án 06 về phát triển ứng dụng dữ liệu dân cư quốc gia.', '<p>Theo thông tin từ Cục Cảnh sát quản lý hành chính về trật tự xã hội (C06) — Bộ Công an, tính đến hết ngày 10/5/2026, ứng dụng <strong>VNeID</strong> đã có hơn <strong>55 triệu tài khoản</strong> định danh điện tử được kích hoạt, đạt mức độ phổ cập cao trong dân cư trưởng thành. Đặc biệt, phiên bản VNeID 2.0 vừa được phát hành đầu tháng 5 với nhiều cải tiến đột phá.</p>\n\n<h2>1. Bước phát triển mạnh mẽ của VNeID</h2>\n<p>VNeID được Bộ Công an triển khai từ tháng 6/2022 trong khuôn khổ Đề án 06 về phát triển ứng dụng dữ liệu về dân cư, định danh và xác thực điện tử phục vụ chuyển đổi số quốc gia giai đoạn 2022-2025.</p>\n\n<h3>Cột mốc quan trọng</h3>\n<ul>\n    <li><strong>30/9/2022:</strong> Phát hành phiên bản đầu tiên</li>\n    <li><strong>2023:</strong> Đạt 10 triệu tài khoản</li>\n    <li><strong>Cuối 2024:</strong> Đạt 30 triệu tài khoản</li>\n    <li><strong>Tháng 10/2025:</strong> Đạt 50 triệu tài khoản — vượt mục tiêu Đề án 06</li>\n    <li><strong>10/5/2026:</strong> Đạt 55 triệu tài khoản, ra mắt phiên bản 2.0</li>\n</ul>\n\n<h2>2. VNeID 2.0 có gì mới?</h2>\n<h3>Giao diện hoàn toàn mới</h3>\n<p>Phiên bản 2.0 được thiết kế lại theo nguyên tắc \"User-first\" với giao diện trực quan, ít chữ — dùng icon dễ hiểu; hỗ trợ chế độ Tối (Dark mode); phiên bản dành cho người cao tuổi với chữ to, icon lớn; hỗ trợ giọng đọc tiếng Việt cho người khiếm thị; Trợ lý ảo \"Trợ Lý Số\" hỗ trợ 24/7.</p>\n\n<h3>47 dịch vụ công tích hợp đầy đủ</h3>\n<p>So với 32 dịch vụ ở phiên bản trước, VNeID 2.0 đã tích hợp thêm 15 dịch vụ mới, chia theo lĩnh vực:</p>\n\n<h4>Lĩnh vực Cư trú – Căn cước</h4>\n<ul>\n    <li>Đăng ký thường trú, tạm trú trực tuyến (5 phút)</li>\n    <li>Khai báo lưu trú</li>\n    <li>Cấp, đổi căn cước công dân</li>\n    <li>Tra cứu thông tin cá nhân</li>\n</ul>\n\n<h4>Lĩnh vực Giao thông</h4>\n<ul>\n    <li>Tra cứu phạt nguội</li>\n    <li>Đóng phạt vi phạm giao thông trực tuyến</li>\n    <li>Cấp đổi giấy phép lái xe</li>\n    <li>Đăng ký xe ô tô, mô tô (mức độ 4)</li>\n    <li>Tra cứu thông tin phương tiện</li>\n</ul>\n\n<h4>Lĩnh vực Y tế</h4>\n<ul>\n    <li>BHYT điện tử (thay thế thẻ giấy)</li>\n    <li>Đăng ký khám chữa bệnh</li>\n    <li>Tra cứu lịch sử khám bệnh</li>\n    <li>Sổ tiêm chủng điện tử</li>\n</ul>\n\n<h4>Lĩnh vực Tài chính</h4>\n<ul>\n    <li>Đăng nhập ngân hàng số (Mobile Banking) qua VNeID</li>\n    <li>Xác thực giao dịch lớn (>10 triệu)</li>\n    <li>Ví điện tử thanh toán dịch vụ công</li>\n    <li>Tra cứu thuế cá nhân</li>\n</ul>\n\n<h2>3. Tích hợp ví điện tử và thanh toán</h2>\n<p>Đây là tính năng được mong đợi nhất ở VNeID 2.0:</p>\n<ul>\n    <li>Tích hợp với <strong>NAPAS</strong> để thanh toán mọi dịch vụ công</li>\n    <li>Liên kết với <strong>15 ngân hàng lớn</strong>: Vietcombank, BIDV, VietinBank, Agribank, Techcombank, MB, ACB, VPBank, TPBank, Sacombank, OCB, HDBank, MSB, SeABank, LPBank</li>\n    <li>Phí giao dịch <strong>0 đồng</strong> cho các giao dịch dịch vụ công</li>\n    <li>Hạn mức giao dịch lên đến 100 triệu/ngày sau xác thực sinh trắc học</li>\n</ul>\n\n<h2>4. Bảo mật và quyền riêng tư</h2>\n<p>Đại tá Vũ Văn Tấn, Phó Cục trưởng Cục C06 cho biết:</p>\n<blockquote>\"VNeID 2.0 áp dụng các tiêu chuẩn bảo mật cao nhất hiện nay: mã hoá đầu cuối, xác thực đa lớp (vân tay/khuôn mặt + mã PIN + OTP), khoá tài khoản tự động sau 5 lần nhập sai. Toàn bộ dữ liệu công dân được lưu trữ tại Trung tâm Dữ liệu quốc gia thuộc Bộ Công an, không chia sẻ với bên thứ ba ngoài quy định pháp luật.\" — Đại tá Vũ Văn Tấn.</blockquote>\n\n<h3>Quyền của công dân</h3>\n<ul>\n    <li>Quyền truy cập, xem dữ liệu cá nhân của mình bất cứ lúc nào</li>\n    <li>Quyền yêu cầu chỉnh sửa thông tin sai sót</li>\n    <li>Quyền biết ai đã truy cập dữ liệu của mình (audit log)</li>\n    <li>Quyền yêu cầu tạm khoá tài khoản khi mất điện thoại</li>\n</ul>\n\n<h2>5. Hướng dẫn nâng cấp lên VNeID 2.0</h2>\n<ol>\n    <li>Mở app VNeID hiện tại</li>\n    <li>Vào \"Cài đặt\" → \"Cập nhật ứng dụng\"</li>\n    <li>Tải bản mới từ App Store (iOS) hoặc Google Play (Android)</li>\n    <li>Đăng nhập lại bằng tài khoản cũ (không cần đăng ký mới)</li>\n    <li>Dữ liệu cá nhân được giữ nguyên</li>\n</ol>\n\n<h2>6. Đăng ký mới cho người chưa có VNeID</h2>\n<h3>Cách 1: Tự đăng ký trên điện thoại (mức độ 1)</h3>\n<ol>\n    <li>Tải app VNeID từ App Store / Google Play</li>\n    <li>Nhập số CCCD/CMND và số điện thoại</li>\n    <li>Chụp ảnh chân dung và CCCD</li>\n    <li>Xác thực qua SMS</li>\n    <li>Tài khoản mức 1 — sử dụng được các dịch vụ cơ bản</li>\n</ol>\n\n<h3>Cách 2: Đến Công an xã/phường (mức độ 2)</h3>\n<ol>\n    <li>Mang CCCD đến Công an cấp xã nơi cư trú</li>\n    <li>Cán bộ thu nhận sinh trắc học (vân tay, ảnh mặt)</li>\n    <li>Sau 1-3 ngày làm việc, nhận thông báo kích hoạt qua tin nhắn</li>\n    <li>Đăng nhập app và xác thực — tài khoản mức 2 dùng được mọi dịch vụ</li>\n</ol>\n\n<h2>7. Hỗ trợ kỹ thuật</h2>\n<p>Trường hợp gặp vướng mắc khi sử dụng VNeID, người dân có thể liên hệ:</p>\n<ul>\n    <li><strong>Hotline:</strong> 1900.0368 (miễn phí, 24/7)</li>\n    <li><strong>Email:</strong> hotro@vneid.gov.vn</li>\n    <li><strong>Website:</strong> <code>https://vneid.gov.vn</code></li>\n    <li>Công an xã/phường nơi cư trú</li>\n    <li>Trợ lý ảo \"Trợ Lý Số\" ngay trong app</li>\n</ul>', 'Cục Cảnh sát QLHC về TTXH (C06)', 27599, 1, 1, '2026-05-10 02:00:00', '2026-05-11 02:31:09', '2026-05-11 15:13:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `icon`, `color`, `description`, `url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Cổng dịch vụ công Bộ Công an', 'cong-dvc', 'laptop', '#dc2626', 'Tra cứu, nộp hồ sơ trực tuyến các thủ tục hành chính do Bộ Công an thực hiện.', 'https://dichvucong.bocongan.gov.vn', 1, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(2, 'Đăng ký cấp Căn cước công dân', 'cap-can-cuoc', 'id-card', '#1d4ed8', 'Cấp, đổi, cấp lại thẻ Căn cước công dân gắn chip điện tử.', 'https://dichvucong.dancuquocgia.gov.vn', 2, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(3, 'Đăng ký cư trú trực tuyến', 'dang-ky-cu-tru', 'house-user', '#059669', 'Đăng ký thường trú, tạm trú, lưu trú thông qua VNeID/Cổng DVC.', 'https://dichvucong.dancuquocgia.gov.vn', 3, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(4, 'Cấp hộ chiếu phổ thông', 'cap-ho-chieu', 'passport', '#7c3aed', 'Đăng ký cấp hộ chiếu phổ thông gắn chip điện tử trực tuyến.', 'https://hochieu.xuatnhapcanh.gov.vn', 4, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(5, 'Đăng ký xe trực tuyến', 'dang-ky-xe', 'car', '#0891b2', 'Đăng ký, sang tên xe ô tô, mô tô, xe gắn máy mức độ 4.', 'https://dichvucong.bocongan.gov.vn', 5, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(6, 'Tố giác tội phạm', 'to-giac-toi-pham', 'bullhorn', '#b91c1c', 'Tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố trực tuyến.', '#', 6, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(7, 'Tra cứu phạt nguội', 'tra-cuu-phat-nguoi', 'magnifying-glass', '#ca8a04', 'Tra cứu vi phạm giao thông qua hình ảnh do hệ thống camera ghi nhận.', 'https://www.csgt.vn', 7, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(8, 'Định danh điện tử VNeID', 'vneid', 'mobile-screen', '#16a34a', 'Ứng dụng định danh và xác thực điện tử do Bộ Công an phát triển.', 'https://vneid.gov.vn', 8, 1, '2026-05-10 03:10:35', '2026-05-10 03:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1BPFybZ54XPswRrQ3jdZYWXk4nHkKGQYLninh2Kn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIzZXA1UzhJa1ljNDJvaE1iYjlVUnBGeE9nZ1p2VjI4anNiZDFjM2NGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502153),
('1GFCoujgy3pbRhr0PYKTyk10n9zLQzrvyFtFANhY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI1T2pvMElhaVRNSVVPazFLNjluMkUxaHlzWThEdU1rZ3gyV0FFUFUxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504788),
('1NwaenzEXJ5uAHSq0gSWphX44hVT2TyfGi2M7C8a', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJnamVRQThncmx0YjVqaFBXQkNocUlzUEpLRHBDR3hzdUxMNk9nZDlUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504633),
('2D8r7FN3PI41aYUlCAncsCU8vfNDfsBbDTMfITEG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJwMHJTanU3ZUNZN2h6TUdHdE1BTVc0SUV2REdaeEtISFpFd2FoQ3prIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1778511300),
('2U0OcRpQ8xHeyiYTyqJ1LQgjajHAFeknzDh64FHy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.119.1 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36', 'eyJfdG9rZW4iOiJGQmF3RkhXSVA2dHo5VWFFVTF6TkYzUW5JOHZZVkFsaElUYU9PZXdFIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778849173),
('3aTNpsnkXjGJa48GLto7LZ7DsKWGGDdK0RtQs0dW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJzclNqbFhQTkRoSU1Ic1dxYVRMeXk2WjJTZ3AwZHBEeW9odVg5STdpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504787),
('3cgZzouZLvUG5sujRQFkIfzxvAgMcLoBgL33NafS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJzV3lzY1RXRlhLRklIQzFad3hndVoyd1M2SlZxVVJOdmM2Wm15bjFmIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778506678),
('4aVYuwdV0tEdH0cUEplTAGSCSnDsvqw9diq6Ldy9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJIeVRnQWdFVEhiTVg1S0l5UUZJUjI0TFdUMXh4dFhTeWh0alVxOTlXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502178),
('4MP49SkiEjJs8sx1QGqPDAh07xrrfyekN7O6IOsT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJLTEJEU29KeFdsSjIwOElNVnUzV0RXZk1pUWo1ajlDdnd2a3ZzWVFvIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9jYXRlZ29yaWVzIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvYWRtaW5cL2NhdGVnb3JpZXMiLCJyb3V0ZSI6ImFkbWluLmNhdGVnb3JpZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507929),
('4UVwWiZ9MB2RpvC3yu7Z3KE3jqSMF5HDm3PpQCGk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJZWXV5aGFiVXRrWUtja1VDQXdjSkJyOXpDU3E4SDVZTnREZVBvUXE5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505941),
('5jTmiIbkLHfGVlcKJmrTksV4U3YkMZOCNwJoKPs9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJmNUx2TFJ1Qm5uRGdweGNhNzBuVFZZM0JNZDdDNk82Q2FVdnpSbnFQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501133),
('5sS2UTvdXmKe3VvlO3DZE5kLOXpjNOZpdshuN4kM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ6c24zc1laWGplM0hnRnBzRTcwbEN0a1M3TlFLU1NmZjdzMm8zRnpZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778505677),
('5WxWgZy2KqKywBhWDyYbd7bF92YLY8fpm6r46pS5', NULL, '113.168.91.118', 'WhatsApp/2', 'eyJfdG9rZW4iOiJ4cXU1TENOc3V4Y1V5alZBSDdKb3pJYWpka3lldU04c3hYc0cybm9nIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778581436),
('6glK1coARRvgaAKyHFMLVDo3T8svqN8AHvFMEtbJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJjNDdscXplRHNzT2R1RGtpWjdTWWR6OEFQNmhQdzdSeHpraUJGYld3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501737),
('7pgIQcy8pDFWidwDjQ7WkgLjjekPflYXCpt7cUXP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI0RUhQaEpZU0pOS3JZNFFjU3pyOGlaMmpRR1ZMbVBETW5xY3pIdjMzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509063),
('7QiFbM5YjE5mljsmnbhBjV3gAIOK1L0evbOvZB1x', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJCODFwdElGRXh2bVdoWmprenIxbjFMbEZRRmVORTFhRU04bjJCcXFKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778501738),
('7xzQ8zjMJiUAQjnFWgx9ojQ3X3LzjVZ6XA6l6ant', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJpV3J6ejF5dFlKVXBpOHZwVFVuRW5ndmFoUmlnTW52Z2sxOFVEVlFUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778510403),
('8EQPxFzbiX7uRxJdIhRxmbsh8AHjy8G7OgFEvFyg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJiVW1hSm9MeEJ6TVh1U0VqazB0aHlLUlY1cVlCRG1NNEFEYmc0eHFTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502400),
('9D6f2p37aMHXCIxlP02yAhHskEn7MJSeANTZmTrE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJodWowT1o5NXpCQVR6ZUhCemxzejEwNE1Rak1GQkxrUXlwZ1l0TmFRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507391),
('a0313uBg13S7MGl5PxggWkqFn5OcH5OVGvWhCrzD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIzbVN1RGFZblBUTDZ5dXdmSDJkeHY2aXB3eTNCYnlKTVpESXJ3bTA2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502697),
('aA1AQLzdFuxY6m7QyrsMQyxZ5ib53W43KVy2pwq6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3N2NqcFphRUlpc3lDc0hvWVlJSTI4VTJGTkRxaThQMUVFdjdIdW1VIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503519),
('aflbZjz4C3IfPbJmHlZ0nxHlgjMiVlDxQZaQHwFg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJUZFdtSjBqNEpJYWJOZUpqbkM0SDlFRUcxMThXem9WaEpiOFRhTVdWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2lzbGUtcmVhc29ucy1uYXRvLXBoeXMudHJ5Y2xvdWRmbGFyZS5jb20iLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778511387),
('AHZTkvIvCdrtOL0prlgexOcWTuvtns1Wqxn9il4S', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJkelQyOEI0TmhIbllQYWhYT1Z2RFphTXFleGs5ZTM1WmRkaHllZEdKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509059),
('ApQf6sya4GdvnPqx03ejGUHlR4NNZDZ8m4YsD7Bf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI1Vm1kWFpZc3VjQ0wyQXR1bGpsYk5CV2xVWTFDcWh0ell4RzIzWmx3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778501736),
('aRCwwoxEB7qLxyaOgOCfsGltCWxESFIQp6fkTyh9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJkZGJhdnl3WjNXaDFpT3lLN1BVTHdKazIzdE96OHo3ajBUZU8zVnpnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509063),
('ArqhfzjRTA6xphUnXkojHKW7bsj4GiCADsCUGWrq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJaT09HNGVKZENsNUVTb1lJTmp0eWd0WlFVQ29YeDFRdmxJYlBsMWlHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509063),
('C0RL01v1fsgG62eZVlYZwbm2jZ0zwF1Zr4RrxiRQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ1RDdNeTdOT2EweTM1VXE3YUxmNTRlS01DcGpKYk5yeW9yQ2lFRHJGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9mZWVkIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778504790),
('C2tAYkihveIqIcenEYs5i0ncviv58ZqrUWcloKUn', NULL, '2001:ee0:475e:2e40:4d20:2b2e:12cd:62d1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJrNUlrcmRXZEZRc2RPZHVORXNmMVN4djVpMTlwa0ZjckVzd1dhaE9zIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778581505),
('C7orksqAMAjsbbe0GXNnzjiJUYWrOrm6fggr6WuL', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 16; CPH2765 Build/BP2A.250605.015; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/147.0.7727.137 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJCUFdHSXNXNjd6ZTZMaUp4d2RkNUg0cmF4MXd1MVl0UGxaUWtOczhTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2lzbGUtcmVhc29ucy1uYXRvLXBoeXMudHJ5Y2xvdWRmbGFyZS5jb20iLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778511417),
('cfOAA5no0mcTuDqW7kdlGG04BKoDqFx0aDzbv0vi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJSU2U3OHRPZUZLSlZzWkY0UnBoR3M0WG5QclpabWJJd0hId0JIbE55IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503337),
('cH9jyaly2UBG8BZChCK5EJafUbfUgyyhT84ZZO6V', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3aW00bzdNOGY1dlcxWXV6V0JlbW04WU9sMmpTc25ZY01aMUFjV3VoIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9sZWFkZXJzIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvYWRtaW5cL2xlYWRlcnMiLCJyb3V0ZSI6ImFkbWluLmxlYWRlcnMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507930),
('Ck4V64UzW6TOPYPDOwqIH6BnIiZA4c1VpS7SWAjA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ6dXpyMWlUTzFwMDllNGQ1QVVmV2x1UUpWaHFpNldGVXZHVWRUdDJIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507391),
('ckq2m1RCMlnt5joQdi59Wn4lemmuPeJLk1dhpVdO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJEY0szUXRicnRlSDYzajB6RVlpZ1MzWjFtR2F5ZEhSSWRLSnJhZnBpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9zaXRlbWFwLnhtbCIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778504789),
('cKZmKEMJyoj96azmxgI0KHWVmerXjLr0NnSLh3ad', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJFVzFuT1ZqN1J4aGJ1ZVhyUEhWcG9nd3BoUm41N2U0cjJJUnJEN1hRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501063),
('djpC6N0VaxQjpyHBZNCtwsCoDOsckr895KmA7mi5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.119.0 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36', 'eyJfdG9rZW4iOiJ3OUpZMVRIVWNOcjNvd0JpRHBLcVRDRTMzUHhVeEVBbGVyb0hmUjc4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778769703),
('dUdbbN1GSmilfXdGnKCNYNb2un020WypsZeNLe5V', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJnand1RlRjRkxzbW9iajNtaFRHQllvM1hYaXFoV0c1M29hYzdjUFp4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505960),
('epsqDV0hxJg1tvqhukvl49hdMZIVlfn4Vqf011nh', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJwdE10ajZkUW1zUmxnWlRkaWtCVzZRZ2tpYXpFbEx4SlBSd29yaWRQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvZGVwYXJ0bWVudHMiLCJyb3V0ZSI6ImFkbWluLmRlcGFydG1lbnRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778508355),
('ET4xRqQPOqsbZUZ3WDhTSwawEiLvES3JWJcRKdHB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJHNnZ3b2ZralFDcTVSWXJVbUhqM2dPN2IwYWpnc1JrZnhvalZCTzVVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778505941),
('F7hyMm2SHfybCxGblDI4kpk6Bn5COSnLvGNk6Npk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJKam0xTnVYakNneFhscHBzQ0YzV0NCRkNYdVdsbFpnWkRTTU5SSUhiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504634),
('FfjdPQ5x13PFqb97jChHDUBs0axtSdZYLFC9PG9u', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJzbWJINWJUaURLd1dBajVyQktmSDV6Zlhka29ydnZyZGVvazhFcUkwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9wb3N0cyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9wb3N0cyIsInJvdXRlIjoiYWRtaW4ucG9zdHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507929),
('fGwdrb0WeMzBpH7hEQUVhiLUPl042LI3pWyOnpV4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ2Z1BxQ0JLcjVzZXZEY0FQT3kxTFIwUXo2djRTam1SaVBsUndaS21IIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778502180),
('fQ5OgjRDs9YUKrvbVE3YiYSmhY6yBGhR9RAEcdwr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIxT1h1aHlEcDJWOTlRd0pkMW9WRGV3THNEaTVrNXpDS1ZFN0xQdXA5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507389),
('FQ9HJ0YmsA888s0lBrkJyd31vhKTSSxbwp7jWvUU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI2NXRDQVFrRVBKTFlzRlhPMmNMNUs1SkhudTUwUlRuUURNNFRtVE9IIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9kb2N1bWVudHMifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvZG9jdW1lbnRzIiwicm91dGUiOiJhZG1pbi5kb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507931),
('Fw5Zys7lALhW7PQdvOEx1XhtUX2dLnMXQfmY9YlX', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJucGNoN0ozeUNlWmF2d1oyMkw1UkRhTFFCUmZDT3lUVGZhRHFCd1JnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504848),
('G0QoI7rkHHVil6HHfuh7CSN6MSivkJr9MPZDlkMy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ3bnRKdGZuWW9Na0dIOHN0dER2aDJvMFJlVFBNQkh1cW42bExEcko0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501737),
('G0VOOaLU066rbyPHvJPLEQAsUvlDH3JCu2ratQKs', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI0WUFLcGk2QVhOU2dVYVQwbUJ3Qm1aTEVlSFpsbks1cG5FVmJKTnNwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503316),
('GxYsg3en0MvJE9GNrdF7CjbZIjGldogtApwKH4xc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJlSlZJT3dZNDJNWjVQRmlCbk1kUElPemozOHk0aHBFMHZMS0ljNVpKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502180),
('h737FiGC6sUKuxows63y0W0qJbUypKyNQ2qJ20L5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJhdUFjYjZDNE9WTHBXZFNzRmlTRW9kRnhmbnNIU09xcmpOYXh5UDl6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505942),
('Hio3ZVRdpYLkarACBHcP5lDH9aE1KlCL1StaIRM6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJFUzh3SUJHSkRHbWVnZkpWSVNDTXpIZDlyU3ZvQk82MUNLSlVFcDVaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504199),
('Hjji0LONyhDQeNMiA6zFsjeb22SqMKiFQ1F54AEU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJMTHprNW1FbGtDOXN4UjA5Z2RkbmlHbG9UQ0xsdWZVeWNCTWVDUDBQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507389),
('HK6PFY0jBoeKme5eD7247SBqt9FtyVhJP8ao5XTi', NULL, '2001:ee0:475e:2e40:4d20:2b2e:12cd:62d1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJ5cm9NWjA4eUFGYjg5TE1ZZlhiVDdZaXJRRXp6NjJkTzhEb2JJYnFBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778581333),
('Igq9iCfSNrme667SsGip3A69CiSiZ3JY6HR8VV1O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJGNmlCM0FEYTZtQ3BNR3NXTWFSNktqNzQ4aGZmbk5HM2tyeW9mYlZ5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505675),
('iZ5c3v39hvf4ncW5QkAhl7G0MQK0WOxdkEfpyjXA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI5eHNadDZSeEROTnQ5cEdsM2dZb0FHZ2J0Qmw5UWZmY2xiSDRCZEdHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503131),
('j0VTYY4ZjWfM4IkoDo4mfJFOtR7s3xxRK9ZPMMBC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ0blZDc3Y5QVZQckY3RGpaSjNHZFY0ZmxoRzRUTnJPc1F0ekxhV05sIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778502827),
('j911h2ir2HSExyTGGmOjUpghPmD9nQswNiogyR29', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJISzJCc0FoTEpiRXNGUlFXSzZpSmZpbGNuMjdjbXVpUWpxMVFWRWNsIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778504788),
('jbi8widCwSitySnNWlbmoHsH95o3mcFd5lFhQNQK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJoOUM3SUN3VmNoZXNyR1d5SXJkZFNMdGc5NEJoWFhGdGlMRzBJMGNnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuP3M9MDIiLCJyb3V0ZSI6ImRvY3VtZW50cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778501134),
('JqxV85CgKA9Kox2q0fzNHKU1eLpGpzu0g3uHhtqf', NULL, '127.0.0.1', 'WhatsApp/2', 'eyJfdG9rZW4iOiJxUmlkaGVOYTRpWUk0SWVuTUtuQW45U2NUeHBoUTU1OXhTalhCNDFhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3JlZ2FsbHktcHVtaWNlLXR3aXN0YWJsZS5uZ3Jvay1mcmVlLmRldiIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778511973),
('K3nzgyS3EkuwMdzZ4rzRPdAuu7qha4d2xfTo9fZl', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3elBuUWdOVFNHN0JuRE1ubkZVYTNhMTlQVk85QUZab1RSUmlyUGVVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501133),
('kenKEf66gUtu7acNGzZxXLB6oZ0qlVIuTvFLtIWU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJBczdlcUJQU0RGYUpYNXpkSG1JVk91SWd6M2JKVHZJeUZYWDB3anVnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503316),
('KT9d7ARIuGjXgF4egrh1Y07kyyaF7QwJwa4dycFq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJBRVVvMlBnVkM3ZDBVbGVGSmhoYk0xQXIxWVdCUzBTU3VoQ1JhR2ZGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501735),
('L0q1zKsh1O4Owyj6LQK9oQzvREg4hUFd0kTrEndr', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJBdVlkRE1kdXoxNzhlQmRrV2paNlN3UjdVWU1MOG8xeW02bUVCclBYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3JlZ2FsbHktcHVtaWNlLXR3aXN0YWJsZS5uZ3Jvay1mcmVlLmRldiIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778511716),
('lbNbJkWbG1nLHcUL7TCcYhkRAWNdgScKwqAlxmAH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIyMDNGNFFSeFE3d1p3QjFOTWM4cEQ3ekhLMEc1QjFKSk1WNXlYQUdjIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778506719),
('LgmZU4FxJZBWyFfrvjjcRyQNP8jDtSc7uEXs29pk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJyR2wxNjN5MVpSeDFmTmFQUEYzc05QdjFoOGZVSEtJWDg4RTZzalViIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505672),
('LMe262piqNwh8bni6V27uB1JqyitdAG2ZiYYXejz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIxVzFoMDNGVkh6ajRNdk1Dak53U3plZWJudGtqWDhESUNpMjUyclg3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504789),
('m7UQgAnZU9Qxt3TwP5AdT8OkHAyD6zOeNGiuYItD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJTZ1JDRk1uTDdKYmlVdjRSZ0hxVnQ5T1kzYWFTd1ozRlhXTURDQkJMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuP3N0YXR1cz1oaWV1X2x1YyIsInJvdXRlIjoiZG9jdW1lbnRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501134),
('mCgPqEfm8PaAwtWBbgo60foWB1Tl0gFPupa2QKBO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJxUGdUakFjZnFQZDduVDI2dlUzbWM2TmtZTjlUS2tWbGNBNTh6VVpVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505680),
('MiBi40Fk63KvgtAJal5PxNXR819eDqRGIhoiQqqD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ2NDZya25QOXhVWkVIVloxYjRZNHJtMUJyd0hRcHVFWkVVWElsaUI3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503314),
('mlgdo6LLghkSirpFMT4O9YckBC38grSQuFULgFmK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJqc0ozRzQzeXFscHRTTFB0VTVETW5aaXhYZjNhOEkwa1hmZEFreEJEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501409),
('Mxkh6fMZKCbwxkLpJ9fkdkH6nXkR3dyVsyiHp2Ea', NULL, '14.255.173.48', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJUaUFmUHE3Mm1SekR5N3Y5bGVzd05lRXRiWVUwV01TdU55SzM1VXp6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778597171),
('NaZ48TbhPJ42cPFQqj2RYHK16j7CgGvJGno4lszJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI1MHNmNlRsQlhDS1JsRDAwTk9qVzVLa08wVGpzQzNCZkR6c0FtOU04IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507017),
('NHgARyi6FooS8ozXapGRSNobTcCvdj7T6ogar9uq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJaVjhVMk1COTZYN2JRWjZvVGN6aWM2OVo1clpjV3o1TkNXQVVnTHU3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503693),
('NiNWorydTvyOHsI26baL98VcE3uNLo7jE9kUSARh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ5MUZ2UDZ0cjMyZHNJMTFVeHRmM0tjeXN2c3BhT1l5MXhwOFVxbTVtIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505673),
('noJ7Iz4E03EFPpgtAgqtXYXCksB9Kh4dPn0ehiz0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJBSzZsRWdWaHp3TTVlVzRNaW5zZjQzV295bm5pampXVFNpTlIwRGFCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778509058),
('NpcTcQkVuSQI6FXmvcYbr6BCKZB5lB30pz9ypff3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIzQTlvSGFIaUdDaFBGaVJtUmhHNlVJZDgweFAzY2NCUXEyUExOZGcxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505678),
('O0M6ivr7TEdrSziNIJKnw2AHyselIuKwo9iALnni', NULL, '127.0.0.1', 'WhatsApp/2', 'eyJfdG9rZW4iOiIwcUhYVWtxWGtPU1IxYkdpeU81b3VuRndCRDV6M1lmNWV6ZjBPdVBlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2lzbGUtcmVhc29ucy1uYXRvLXBoeXMudHJ5Y2xvdWRmbGFyZS5jb20iLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778511310),
('OEzTc4aGNm6RY8phfjPTuvrEgUhS8QyM4zL8Mpll', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJQaXZFRDZqQUo4S1pycDVGWTRqWG1yYVI2M2x0WDd4ZnNXakhRWkVQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3JlZ2FsbHktcHVtaWNlLXR3aXN0YWJsZS5uZ3Jvay1mcmVlLmRldiIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778512088),
('okpe6LSZov5vsrsDTyOC8lIgz31gm3DQfNJI4WBB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3ZU95SktJdUpRT1U0c1NmaHR0THhIdUZsOXkza3U3eGlGdVVnV21YIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503130),
('omyiRD4sacmLlXa1YDs7xgESqQM4R6nZ1JT1GE0a', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3TW02QWVkbzFVbUF1aGpyS0JXZlUxeW9wV09kb3o4UkJ3QXRWQmZ3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501117),
('PLRafcusRbiGO4i0FxHWzQEydLXTfD06lxrpCkB0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJXdTlhRTY2c1JDbGtINXBqSnB6VmhLS1I4TWpPNmhrcDJOeDBBWFZMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501738),
('pSp0WI47z8e5KbJzRezRyBCQP2nAK3JpSBBtYkgr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJXR2hZMDVwVGl3V1JKMVBUZ0p5Q2lSN3ZxNnIzRFVkVmxRdnVsOHpUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503130),
('ptSKiPumz0bDwl7E4I4euQObsZOlIXIl2FJerdZN', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJQSFZ5ODN4Yjk1YUt0ZkNBN05qRjVLY1VQRTdUMWd5RkFDSlZubUdVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3JlZ2FsbHktcHVtaWNlLXR3aXN0YWJsZS5uZ3Jvay1mcmVlLmRldiIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778512184),
('pWcNws8D04QN54ztRQ4h8u3hpOsBwbKsAvUvy3D8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJvUk1PbXR0cjRPNUduUkd3c0JYalRpSkdPcEJvNFA1VXFzbjJQaHNwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778504787),
('qbLrBGoXnBAow7u4uZQnGfK5u9kPImf8uPtnBHiu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJNSkNDRTJNWGgwUUdQUE1NN3hGVDBqTXlZd3pmYU9XdFlya2ZEbTJVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778509057),
('qCTLQkrcuMVOT8WG795R9aFkV609SBvxvBKGOf08', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJKWDB1NjZZVXlOQ0tFTXBIS01yMXlRZFlIWlBHZXBCOTdLSmFmS0Q5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501715),
('qFOmv52Yq0VUkDZ1v9LsAaXKah58MJEptDcPPFQb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJtQVFIbGlwZG1oSUk2ejRaeHozOXptaEpEb3V0RzVRaXA3djNnZkdLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778501736),
('QHpoTuMz9M6Y4X6KHiJVDouxzbBixsoGx5YBVlan', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJrZEpuVU1VYm1iNzk0eWZiME5yQVhjNFdNQVdPbzhUUjd0SktCTTYwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778504790),
('QKqSFZsMUnv8jTL5Cc3jx1HVwvruHUwhqoM07N0J', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJEVjRBckVZQ1RHTXd0MTk2RFBMdEh4N3o5dzBzVVlRZ0pidlNqUUxOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvc2V0dGluZ3MiLCJyb3V0ZSI6ImFkbWluLnNldHRpbmdzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778508074),
('Qm7Z7AjXhv15wcLMSuEqaRC08d1oQmccDPybnYRR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJMQXdKQVdhTGNYMVpVUk13cGdwVW5GaXlxV1VZSE1oaDlYanNhMFVYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509064),
('QSkGKdsK56ARi7V2tlZr6V4XOMVAl1VjpQTP89Z4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJJc1lGSWhFOFJ2NzJ3WVZpQmhMeUpkbURiWkdGZ0JUR2pTcmRRVkNkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503132),
('r1zqen4oTc8JNrRMqtIbH2gPWUMXC2xQfamXgZFE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI2OWpQYkV3T3JwWnNPaTRPbVlxNVE0RzdmQ3pDTWxTdmJLVmtiU0E2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778501695),
('r5Pg4NicpkcApXhjsvY8WSDfmkFMt4Wkydkmah6I', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJBc0hpckswTlppNFlITGp5ZDJXc0xGcGVjOVZ2VVZGVTN3bTBxVUJ2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9zZXJ2aWNlcyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9zZXJ2aWNlcyIsInJvdXRlIjoiYWRtaW4uc2VydmljZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507930),
('rFhkxudvBXxQIDfwtS2xjKC1v2dCG8qiUo9nqcgG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJQQ25nNkFhQzU3OXNXdXBYbExnNXB4a3BwclVwS2hUT09aOE5HaGhQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503316),
('rfNwaFaJShA1uyrlzW8fF8gY2QobxiEVrt831xFg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJIT3FFckNxRmRxS1l3S3ZpbWdZUHNXcU5PckVwcEtwQUd5Y1ljN0g0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507392),
('RKZcAvnTHkqOCvwpASqthvhnRBGRNkJm2cHs2uIC', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJNMUI2ZGl6OUpQTW50alpkVWs5d3hjeDJ5aE5LMWdqaWc5emVtMFZRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcG9zdHNcLzMzXC9lZGl0Iiwicm91dGUiOiJhZG1pbi5wb3N0cy5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778508458),
('Rl7B2ZuK5WSejOGVWClcsYpUVPUyO6FN89j6mGbm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJHTzltbkVNQ0tsR0dXMHRGeUZwWFlSamExR1pBMnVUandMZUhObXVOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503129),
('rqpR3PL6A5dAK2kLaTgRCYsSnILf3em34qyGzqep', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJtWktRZm11ZDFGcnBSVkEyTVpzWUpqMGRjNXFtZ3R6SHlpck8zcVBkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778849833),
('RtPs0cPAaM28HuPWA2Ti3u5mTZVDqci1qVXPIAed', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJyV1phdFVMUTRNZGJibUlFeG9nWnMzc2ZhZlEyVUZlcXNUMldRcWd5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778509062),
('s3O1eKmNl4GrdWqa9aoqEiXfTAftVQWQQ3pqrfWM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ2cFNPREtZZmc3OUpxRlhwS3piNHpyTlNPQnVwOWh5VjJ5VHRaUk5YIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778502179),
('sC95hn3DqoEWYoSIXlUVz8fAV7oXwq8S7D46Xgtk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJxUUo3QUZZanIxbEpFb0ZrRWprbzh3WkwwWUZRYWNZWm9PWmh2ZDRJIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9ob3RsaW5lcyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluXC9ob3RsaW5lcyIsInJvdXRlIjoiYWRtaW4uaG90bGluZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507930),
('SEyhY8URpStX3VxqXLpAts5fAYu8mp1Gb0pLPD7e', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJTbGtGWmFxTlZ4eHVvZEVQcVRXQ2tPcVFrRzRYWlA1c21MbzJ5dUNmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778503315),
('SFab8VJgHrOq0nhEJNQAVv4hSo29zD23NOQ9NuPY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3Qk9OV0lxeGxReU84dmU3aTJsVFN0dWtXSHBCaUhDdGFiY0ZFa0tyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503150),
('SHT6cHKxtcb15qx1sJTK0hevvXsk6YJwCdPOBG6G', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJaM2UzcDFwZTNwTVNqVU9Ba1JaVXNPUWJwR2d5ZkRIM0dwbXpBM3hJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9saWVuLWhlIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503131),
('sIXuh3Zu37CIk8i6yPcgOug2MEPpcABGASXDNTQp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJLRTcwZ2lYeTU3ajdBaWxPM2VHMXFrZ1dvYWZ1OU1DeXNiQzdCVkJqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507416),
('SqjeBMAyqSzTJL7KrGXvnpbYfE40QgS5qyK60ch2', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJhdG9PRUpSQ01xTlllNGVqanp5SERockdXSzZVSXM1aGRLTVVzZGVCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2lzbGUtcmVhc29ucy1uYXRvLXBoeXMudHJ5Y2xvdWRmbGFyZS5jb20iLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778511185),
('SUFbNHNiTcfzuWL3i7AO1yFviRXmz1eL3UP8F117', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJPQ2RYUkZxaFNxVHlHVjdxNWE5YklpdzdpRUcwVkkxaXhBZTUzMUExIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505682),
('tHUpXe87qVEpDp3EZ58I4zzmG8CZEibTMdWxi9dA', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJTZWNxTDdyUDFja296ajBhenpYSnByQ3IxMWpveVlqczhkczUxckZRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778512088),
('tlHBvYaJ8F18B5Nabk2KNBq8sGn1eHD1GxzTc2QA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJkNmZET0VXZkhKN0JaRm9sTUZwcVI0S3JUNWVmUU1mRUtMOEV5RVczIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778510406),
('tNIuWyIlujJRO2kpiHvIeSS6b0OCgNaJT12in5SU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJWbmlMYUFSMlJ4WFk1cXV1VE55TWU1aGRTNndLRTZxQ2dGS3JmQVhNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509064),
('TX1oj2JflhlNSxEiRKmIQRXqT2YCn2TUTEWMQFDv', NULL, '113.168.91.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ3eTRNbllXOFVKZGtFbjU1SWpXcVFlUDlXUWIxMlcxWjhFRnJHdVVmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778512305),
('u0TinIVFb3Zc1YsssgbmFjwbo84gFKh1YtfoKbAW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI5akZROWxMdkFidWFyTWxVbnpaR1lZb1NPRzFXc1FUeUM2N2ZkMVQzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505939),
('u7iMPnvbWyXNx70Tnlffpi7gqZnbCs9EWeboLFWs', NULL, '113.168.91.118', 'Mozilla/5.0 (Linux; Android 16; CPH2765 Build/BP2A.250605.015; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/147.0.7727.137 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJLN3dUS1pOd1Vlb2xUY3JDTmJLMmhYU2tLbmlhbG9oaWlNU2QxT0o4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXZcL3Rpbi10dWNcL3ZuZWlkLTIwLXRpY2gtaG9wLTQ3LWRpY2gtdnUtY29uZy1kYXQtbW9jLTU1LXRyaWV1LXRhaS1raG9hbi1raWNoLWhvYXQtY29uZy12YW8tdGhlLWdpb2ktc28tY3VhLWNvbmctZGFuLXZpZXQtbmFtLTEwNyIsInJvdXRlIjoicG9zdHMuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778512391),
('ub6Gykq3tG6f029O4HfAXEopz2BxBpEawRa64Ab0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJrSFZ3SHh4d3AxNU9XQ2xKSm9Qd0t3dzc3QlBCMEJ3ZkttSmZxM0YzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503957),
('UcqpQwvZpxUUdcQiM4nTCHb6xn94Kq1nV3vcVTKl', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJNcUNtMG1talROVmdjSk9ZMkRiNFFEMXM1ZGNuZjNqeDYxUnFpc3doIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505940),
('umzM2dVNfa6u1rEbvWopwQD5eLSCALUGCwxi6LRd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ5aW5JcnVoWnU2dlh6Y0p5djNpNEI5N3BmYm5HbGJTV3F0STYzWlp4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778502179),
('Uugnt29RVI3qlHdyXszoOcAnktBeuAWx5zmrfSnU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ0ZUZUQ1Y4OWFJVmJMUVA0cWJ5UWJnZ0xseVo4TnNWb1RZYXZWUzRhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuP3R5cGU9bmdoaV9kaW5oIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778501134),
('VCYPPiSxCFTvW1u3IrCJIQOK7YudYRP1r6HaxT7D', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI0MW5PNjN0elNtSnJwVzlqSG14YzZrMXR5aHJjZlFvOVdhdEhGbDZyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504199),
('VgTMexEncnSt8GCzIqOE7sO8nlFnCM3vhwdn10S4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI1dmYydUtoUU1NeHpJUEJBU251MjhlYUtZQ0V0UEN3MGt2ZkZZRkZsIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507390),
('vpIoZVtMXdGtAZU56WQnUCCOf1jJtRFDhpZnnFYL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJsZjNTTzhGUE9HejAwc2dlVFdpM1VrUHFZY2tkMTBUMFRaaERMdmNOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507018),
('vplT5xOZdKJ1iPY5U140nXR5Q4qglHkBQthpiVDy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJtRzU1SnhwdTF1bXdSN2NiMUtJQXdXcDVhRVpkemsybURSS2x4ZDZUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778504787),
('vq0Diii1L7f0ULDgfQyRwySsPFM0N2Rv7jFLyQO1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJuRXg4bzZ3eEJWTEV2OWdmbmZrNW1WYk1ZaFJQcGtodEpZTW8yNlVyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778504789),
('WdKNNzLERi9KFnDHC12mJkI2Kc57QIH9UDNsEMxb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJweGZ2QnlyNkNhTlhuZnFiQlpVcXpxM0xob3BqTktvZURDZldyYVhxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW0ta2llbSIsInJvdXRlIjoic2VhcmNoIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504789),
('WFBNNDNo76wK7rRQukWvq9GZBEupCiNGt2C5sH5r', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJMVjA4OVNRUGVIQVU3V3NycHlMWjlyYW92NU9hNktzNktVa2ZaVWxuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509056),
('wLOqZzlra9gqe9yrl5x6yTGJtT98EBuXrtW8UApd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJpc21KMTROT25oWXZWU0lvTmlZZ24xbWZVem5hb0VWM2dzR3ZXYTU3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778503131),
('WoyMKnBjdnp95RFzaJA1A1uFPdZ9wLoa7ZfqgULu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ4c21kT0xWRmVlNnpNdGFkMkFuRVVvMmVsclJkOVFlb01hcEpQeHhJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778503314),
('wTOaBpUMJM2Ag45ZAVPt6spJ6e5eh8zwB0cKEYCc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJRRER4MTV0SzVHTjJpOHJiV3p1aE02MmlvZ3pxYmZlTnlxT3NMbTBDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778508026),
('x5Gp9fJbNGx7CkobzTU02fTT5nDqZeqEqL3IVP45', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJEcXl2cXM0NTRpSVhzbjYzS2NHRDFMZWtJckJkd2xGdThRWEdyN09sIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1778508050),
('xc8nUqVzvsa5feFOB22Em6GHBxKHyrR3ILTkN93f', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJrdFc0OVhjbmUyQTFDWjkyMHk3YkVRdDJZZDNYZUJUb290Z1JxRWZVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kb24tdmkiLCJyb3V0ZSI6ImRlcGFydG1lbnRzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504812),
('xLQPDiVlS9Jec1QQMrBrD5PiOyRCW4qphMz9dXA5', NULL, '113.168.91.118', 'curl/8.19.0', 'eyJfdG9rZW4iOiJQQjlKd1VTV1Z6R0FETFhHTDdYcWozUE4zOEozOWNkQUthZGJYVDFjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9yZWdhbGx5LXB1bWljZS10d2lzdGFibGUubmdyb2stZnJlZS5kZXYiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778512215),
('XnSzR7RJ5T6TPXSVuyd2pn7oCyMWxz2fKBlAznM1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJjb2xmQ2c2dmppb2dGcjJtckcxUXBoR05GOFNnNUp6NGFtZHNPcDVBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507388),
('XSA8jPaRpoQI0xioh0D5woa0C7xrytclM4uwzOlR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJkRW5EYnB1dHh0Q2dtQXdFWmZ2MWU5S3Jxbk80d1phNExGZWJhS1paIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778509062);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('y2VB0yincke105YjQyeO6AXQ6eF3U5BJKnG1f1DS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI3cWNtdmJPTzRnSzN2SWt4OEhMTzJ6Z05UWmNJcVVQR3NPclZ3UnBHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778505938),
('yCONX49xp7WJ2CGJ7eZEqa8opuNUHMoVOU4UyX65', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIwNkJhUDB1TElBSGFHbTExZ2xzckFXUWZEeDJaQmtXUVNxYTh4clBTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90aW4tdHVjIiwicm91dGUiOiJwb3N0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778503315),
('YCPqMTkI7rbpDbLBAxjKHdUwIkmNpol63AtBg9xQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJmdk42ckNxUXV6cDJ1REgzRGVXWnF1TWhsQVc3VHFQbGYyclUyV3R3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC90by1naWFjIiwicm91dGUiOiJjcmltZS1yZXBvcnRzLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778505943),
('YdzdFn3z9qATVvrhBOctsREhOLf3MUaedtQpAA0B', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiI1N1BwNzFUY0NPdWtLcmViQ1dqTlVyTnZMN1dvUXVieXdMcDFLSjdaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kaWNoLXZ1LWNvbmciLCJyb3V0ZSI6InNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507019),
('yeEb6LCxCMTZsgJuBNamfm0juw9wkBmwvb9X4yYT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJ4UWN3YndtVkp0R1gySXN4d2ZHWGZNYXdVRFNSSlBZSXNsWk56NDVoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778507016),
('yK6yy5ANWPKn7wFTyKf5tUBHEVKa9q647SJMCzrq', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJuWjNTSFViRGEwNmtUcnlsZjU2T3hLdUNyYjFuQ1FZZ0tpTHV4RVcxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778504848),
('yo2viSKF22UcN66ahX0coENmKdvusVneYTxqNmBk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJQUDVsN3VIZFRLcWUxRER4RXdDUEdQU0pBb3JDT1BzOG02R05lRjZaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9naW9pLXRoaWV1Iiwicm91dGUiOiJhYm91dCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778509056),
('zK4i9QSAp9o6PqW7tjqkghonu2JRcCzokToutEZ6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiJVa21ublNxRGJCUnppcElzbWxUTmVQanRPVHFad3ppZzlQRXB4TWg1IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778507927),
('zMjRH5s08cMHGDynH3CtEy85RE9mevxDyBDfZicT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8328', 'eyJfdG9rZW4iOiIzVFZMNjc2RXhzZTFqSkhsOXZsOUtyYmVhTmU2RmFXWmhmY1NHbEZ6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC92YW4tYmFuIiwicm91dGUiOiJkb2N1bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778507019);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Bộ Công an Việt Nam', 'general', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(2, 'site_short_name', 'BCA', 'general', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(3, 'site_slogan', 'Vì An ninh Tổ quốc - Vì cuộc sống bình yên của Nhân dân', 'general', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(4, 'address', '44 Yết Kiêu, phường Cửa Nam, Hà Nội', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(5, 'address_alt', '96 Nguyễn Du, Hà Nội', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(6, 'email', 'bandoc@mps.gov.vn', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(7, 'website_main', 'https://bocongan.gov.vn', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(8, 'website_alt', 'https://mps.gov.vn', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(9, 'website_en', 'https://en.bocongan.gov.vn', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(10, 'hotline_main', '069.2342593', 'contact', '2026-05-10 03:10:35', '2026-05-10 03:10:35'),
(11, 'copyright', '© 2026 Bộ Công an nước Cộng hoà Xã hội Chủ nghĩa Việt Nam', 'general', '2026-05-10 03:10:35', '2026-05-10 03:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin@bocongan.gov.vn', '2026-05-10 05:25:49', '$2y$12$hEXkAx/8rWMWqVfYue3cOeA/rFfdbTVcTx2DVNvrwYwTTtwFfwgpu', 1, NULL, NULL, '2026-05-10 05:25:49', '2026-05-10 05:25:49');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `count` bigint UNSIGNED NOT NULL DEFAULT '0',
  `unique_visitors` bigint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `date`, `count`, `unique_visitors`, `created_at`, `updated_at`) VALUES
(1, '2026-05-10', 23, 0, '2026-05-10 05:55:59', '2026-05-10 07:47:04'),
(2, '2026-05-11', 339, 0, '2026-05-11 02:12:29', '2026-05-11 15:13:10'),
(3, '2026-05-12', 9, 0, '2026-05-12 10:22:12', '2026-05-12 14:46:11'),
(4, '2026-05-14', 2, 0, '2026-05-14 14:41:40', '2026-05-14 14:41:43'),
(5, '2026-05-15', 4, 0, '2026-05-15 12:46:13', '2026-05-15 12:57:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `crime_reports`
--
ALTER TABLE `crime_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `crime_reports_case_no_unique` (`case_no`),
  ADD KEY `crime_reports_status_created_at_index` (`status`,`created_at`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_type_issued_date_index` (`type`,`issued_date`),
  ADD KEY `documents_status_issued_date_index` (`status`,`issued_date`),
  ADD KEY `documents_number_index` (`number`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hotlines`
--
ALTER TABLE `hotlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaders`
--
ALTER TABLE `leaders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_is_featured_published_at_index` (`is_featured`,`published_at`),
  ADD KEY `posts_category_id_published_at_index` (`category_id`,`published_at`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visits_date_unique` (`date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `crime_reports`
--
ALTER TABLE `crime_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotlines`
--
ALTER TABLE `hotlines`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leaders`
--
ALTER TABLE `leaders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
