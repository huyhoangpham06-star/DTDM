-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 11:42 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hoang1`
--

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `id_sp` int(11) NOT NULL,
  `ten_sp` varchar(100) CHARACTER SET utf8 NOT NULL,
  `anh_sp` varchar(100) NOT NULL,
  `gia_sp` double NOT NULL,
  `ma_sp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id_sp`, `ten_sp`, `anh_sp`, `gia_sp`, `ma_sp`) VALUES
(1, 'Tai nghe chơi game không dây Logitech PRO X 2 LIGHTSPEED Black 981-001264', 'img/sp/1.jpg', 6299000, 'TNLO0072\r\n'),
(2, 'Micro HyperX QuadCast 2 S (9A273AA)', 'img/sp/2.jpg', 5599000, 'MICR0211'),
(3, 'Webcam HIKVISION DS-U18 4K 3840 × 2160', 'img/sp/3.jpg', 2999000, 'WCHI0011'),
(4, 'PC HACOM GOLD 075 PRO ( Intel 14700F / VGA RTX 5060Ti 16GB ) POWERED BY MSI', 'img/sp/4.jpg', 46999000, 'PCGM1138'),
(5, 'Laptop MSI Katana 15 B13VFK-676VN i7-13620H - RTX 4060 - SSD 1TB - RAM 16GB - 144Hz Siêu HOT', 'img/sp/5.png', 37999000, 'LTMS0494');

-- --------------------------------------------------------

--
-- Table structure for table `tintuc`
--

CREATE TABLE `tintuc` (
  `id_tt` int(11) NOT NULL,
  `ten_tt` varchar(100) NOT NULL,
  `anh_tt` varchar(100) NOT NULL,
  `tomtat_tt` varchar(200) CHARACTER SET utf8 NOT NULL,
  `chitiet_tt` text NOT NULL,
  `tacgia_tt` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tintuc`
--

INSERT INTO `tintuc` (`id_tt`, `ten_tt`, `anh_tt`, `tomtat_tt`, `chitiet_tt`, `tacgia_tt`) VALUES
(1, 'Chính thức ngày 24.11 được nghỉ lễ, hưởng nguyên lương: Dân mạng phấn khích', 'img/tintuc/1.jpg', 'Với 466/488 đại biểu tán thành, sáng 24.4, Quốc hội đã biểu quyết thông qua luật sửa đổi, bổ sung một số điều của luật Thuế thu nhập cá nhân, luật Thuế giá trị gia tăng, luật Thuế thu nhập doanh nghiệ', '', 'hieu'),
(2, 'Quốc hội \'chốt\' bỏ ngưỡng 500 triệu đồng chịu thuế hộ kinh doanh; giao Chính phủ quy định', 'img/tintuc/2.jpg', 'Sáng 24.4, với 477/489 đại biểu tán thành, Quốc hội đã biểu quyết thông qua Nghị quyết về một số cơ chế, chính sách đột phá phát triển văn hóa Việt Nam, trong đó đồng ý ngày 24.11 hằng năm là ngày Văn', '', 'hieu'),
(3, 'Độc lạ ở TP.HCM: Quán không bán nước, chỉ bán không gian thu hút người trẻ', 'img/tintuc/3.jpg', 'Mô hình kinh doanh \"không bán nước, chỉ bán không gian\"\r\nKhông giống các quán cà phê truyền thống, nơi đồ uống và giao tiếp đóng vai trò chính, mô hình kinh doanh không bán nước, chỉ bán không gian (ở', '', 'hieu'),
(4, 'Hơn 60.000 tỉ đồng kéo dài metro Bến Thành - Suối Tiên tới sân bay Long Thành', 'img/tintuc/4.jpg', 'UBND tỉnh Đồng Nai vừa có tờ trình đề nghị Thủ tướng Chính phủ xem xét ban hành quyết định xây dựng công trình khẩn cấp đối với dự án kéo dài tuyến metro Bến Thành - Suối Tiên đến trung tâm hành chính', '', 'hieu'),
(5, 'Chủ quán phở Hà Nội kể 25 phút đón Tổng thống Hàn Quốc và phu nhân', 'img/tintuc/5.jpg', 'Đón tiếp Tổng thống Hàn Quốc Lee Jae Myung cùng phu nhân Kim Hae Kyung dùng bữa tối 23.4, chủ quán phở Lý Quốc Sư trên phố Đinh Liệt cho biết, anh rất vui sướng, tự hào khi góp phần quảng bá văn hóa ẩ', '', 'mhieu'),
(7, 'Gần 700 chiến sĩ công an cùng hàng nghìn VĐV tranh tài giải chạy ý nghĩa tại Nghệ An', 'img/tintuc/6.jpg', 'Hơn 3.000 VĐV, trong đó có gần 700 cán bộ, chiến sĩ công an đến từ 30 đơn vị trên cả nước, sẽ tham gia giải chạy \'Hành trình theo chân Bác - Vì an ninh Tổ quốc\' tại Nghệ An năm 2026.\r\nTiếp nối thành c', '', 'minhhieu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`id_sp`);

--
-- Indexes for table `tintuc`
--
ALTER TABLE `tintuc`
  ADD PRIMARY KEY (`id_tt`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `id_sp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `id_tt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
