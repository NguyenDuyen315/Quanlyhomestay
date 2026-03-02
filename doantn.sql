-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 01:38 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `doantn`
--

-- --------------------------------------------------------

--
-- Table structure for table `baocao`
--

CREATE TABLE `baocao` (
  `mabaocao` varchar(36) NOT NULL,
  `manguoidung` varchar(36) DEFAULT NULL,
  `doituongid` varchar(36) DEFAULT NULL,
  `loai` enum('danhgia','homestay','nguoidung') DEFAULT NULL,
  `lydo` text DEFAULT NULL,
  `trangthai` enum('cho','xuly','tuchoi') DEFAULT 'cho',
  `ngaytao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `baocao`
--

INSERT INTO `baocao` (`mabaocao`, `manguoidung`, `doituongid`, `loai`, `lydo`, `trangthai`, `ngaytao`) VALUES
('BC01', 'ND06', 'HS03', 'homestay', 'Nội dung không phù hợp', 'cho', '2025-12-08 16:46:05'),
('BC02', 'ND06', 'DG03', 'danhgia', 'Không đúng sự thật', 'cho', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `binhluan`
--

CREATE TABLE `binhluan` (
  `mabinhluan` varchar(36) NOT NULL,
  `madanhgia` varchar(36) DEFAULT NULL,
  `manguoidung` varchar(36) DEFAULT NULL,
  `noidung` text DEFAULT NULL,
  `ngaytao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `binhluan`
--

INSERT INTO `binhluan` (`mabinhluan`, `madanhgia`, `manguoidung`, `noidung`, `ngaytao`) VALUES
('BL01', 'DG01', 'ND03', 'Rất thích homestay này!', '2025-12-08 16:46:05'),
('BL02', 'DG02', 'ND04', 'Sẽ quay lại lần sau.', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `danhgia`
--

CREATE TABLE `danhgia` (
  `madanhgia` varchar(36) NOT NULL,
  `manguoidung` varchar(36) DEFAULT NULL,
  `mahomestay` varchar(36) DEFAULT NULL,
  `diem` int(11) DEFAULT NULL CHECK (`diem` between 1 and 5),
  `noidung` text DEFAULT NULL,
  `ngaytao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhgia`
--

INSERT INTO `danhgia` (`madanhgia`, `manguoidung`, `mahomestay`, `diem`, `noidung`, `ngaytao`) VALUES
('DG01', 'ND03', 'HS03', 5, 'Rất sạch sẽ và thoải mái', '2025-12-08 16:46:05'),
('DG02', 'ND04', 'HS03', 4, 'Nhân viên thân thiện', '2025-12-08 16:46:05'),
('DG03', 'ND05', 'HS04', 3, 'Phòng hơi nhỏ', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `datphong`
--

CREATE TABLE `datphong` (
  `madatphong` varchar(36) NOT NULL,
  `manguoidung` varchar(36) DEFAULT NULL,
  `maphong` varchar(36) DEFAULT NULL,
  `ngaynhan` date DEFAULT NULL,
  `ngaytra` date DEFAULT NULL,
  `tongtien` decimal(12,2) DEFAULT NULL,
  `trangthai` enum('cho','xacnhan','huy','hoanthanh') DEFAULT 'cho',
  `ghichu` text DEFAULT NULL,
  `tenkhach` varchar(100) DEFAULT NULL,
  `ngaytao` datetime DEFAULT current_timestamp(),
  `ngaycapnhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `datphong`
--

INSERT INTO `datphong` (`madatphong`, `manguoidung`, `maphong`, `ngaynhan`, `ngaytra`, `tongtien`, `trangthai`, `ghichu`, `tenkhach`, `ngaytao`, `ngaycapnhat`) VALUES
('DP01', 'ND03', 'P01', '2025-12-10', '2025-12-12', 1000000.00, 'cho', NULL, 'Mai Thị Thanh Nhàn', '2025-12-08 16:46:05', '2025-12-08 16:46:05'),
('DP02', 'ND04', 'P02', '2025-12-11', '2025-12-14', 2400000.00, 'xacnhan', NULL, 'Chu Thị Ngọc Mỹ', '2025-12-08 16:46:05', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `hinhdanhgia`
--

CREATE TABLE `hinhdanhgia` (
  `mahinh` varchar(36) NOT NULL,
  `madanhgia` varchar(36) DEFAULT NULL,
  `duongdan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hinhdanhgia`
--

INSERT INTO `hinhdanhgia` (`mahinh`, `madanhgia`, `duongdan`) VALUES
('H01', 'DG01', 'dg01-1.jpg'),
('H02', 'DG01', 'dg01-2.jpg'),
('H03', 'DG02', 'dg02-1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hoantien`
--

CREATE TABLE `hoantien` (
  `mahoantien` varchar(36) NOT NULL,
  `mathanhtoan` varchar(36) DEFAULT NULL,
  `lydo` text DEFAULT NULL,
  `sotienhoan` decimal(12,2) DEFAULT NULL,
  `ngayhoan` datetime DEFAULT NULL,
  `trangthai` enum('yeucau','chapnhan','tuchoi','hoanthanh') DEFAULT 'yeucau'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoantien`
--

INSERT INTO `hoantien` (`mahoantien`, `mathanhtoan`, `lydo`, `sotienhoan`, `ngayhoan`, `trangthai`) VALUES
('HT01', 'TT01', 'Khách hủy phòng', 500000.00, '2025-12-09 10:00:00', 'hoanthanh');

-- --------------------------------------------------------

--
-- Table structure for table `homestay`
--

CREATE TABLE `homestay` (
  `mahomestay` varchar(36) NOT NULL,
  `machu` varchar(36) DEFAULT NULL,
  `tenhomestay` varchar(150) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `thanhpho` varchar(100) DEFAULT NULL,
  `hinhanh` varchar(255) DEFAULT NULL,
  `trangthai` enum('hoatdong','ngunghoatdong') DEFAULT 'hoatdong',
  `ngaytao` datetime DEFAULT current_timestamp(),
  `ngaycapnhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homestay`
--

INSERT INTO `homestay` (`mahomestay`, `machu`, `tenhomestay`, `mota`, `diachi`, `thanhpho`, `hinhanh`, `trangthai`, `ngaytao`, `ngaycapnhat`) VALUES
('HS03', 'ND01', 'Nhà của Gió (Cơ sở Nha Trang)', NULL, NULL, 'Nha Trang', NULL, 'hoatdong', '2025-12-08 13:07:57', '2025-12-08 15:48:08'),
('HS04', 'ND01', 'Nhà của Gió (Cơ sở Vũng Tàu)', NULL, NULL, 'Vũng Tàu', NULL, 'hoatdong', '2025-12-08 14:21:08', '2025-12-08 14:21:08'),
('HS05', 'ND02', 'Homestay Đà Nẵng (Sơn Trà)', 'dsde', NULL, 'Vũng Tàu', NULL, 'ngunghoatdong', '2025-12-08 15:45:13', '2025-12-08 16:15:51');

-- --------------------------------------------------------

--
-- Table structure for table `lichsudatphong`
--

CREATE TABLE `lichsudatphong` (
  `malichsu` varchar(36) NOT NULL,
  `madatphong` varchar(36) DEFAULT NULL,
  `trangthaicu` varchar(50) DEFAULT NULL,
  `trangthaimoi` varchar(50) DEFAULT NULL,
  `ngaythaydoi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichsudatphong`
--

INSERT INTO `lichsudatphong` (`malichsu`, `madatphong`, `trangthaicu`, `trangthaimoi`, `ngaythaydoi`) VALUES
('LS01', 'DP01', 'cho', 'xacnhan', '2025-12-08 16:46:05'),
('LS02', 'DP02', 'cho', 'xacnhan', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `loaiphong`
--

CREATE TABLE `loaiphong` (
  `maloai` varchar(36) NOT NULL,
  `tenloai` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loaiphong`
--

INSERT INTO `loaiphong` (`maloai`, `tenloai`) VALUES
('LP01', 'Phòng đơn'),
('LP02', 'Phòng đôi');

-- --------------------------------------------------------

--
-- Table structure for table `magiamgia`
--

CREATE TABLE `magiamgia` (
  `magiam` varchar(36) NOT NULL,
  `mota` varchar(255) DEFAULT NULL,
  `phantramgiam` int(11) DEFAULT NULL,
  `solantoida` int(11) DEFAULT NULL,
  `hethan` datetime DEFAULT NULL,
  `apdung_cho` enum('all','homestay','phong','nguoidung') DEFAULT 'all',
  `doituong_id` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `magiamgia`
--

INSERT INTO `magiamgia` (`magiam`, `mota`, `phantramgiam`, `solantoida`, `hethan`, `apdung_cho`, `doituong_id`) VALUES
('MG01', 'Giảm 10% tất cả homestay', 10, 5, '2025-12-31 23:59:59', 'all', NULL),
('MG02', 'Giảm 20% phòng đôi', 20, 3, '2025-12-31 23:59:59', 'phong', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `manguoidung` varchar(36) NOT NULL,
  `hoten` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `matkhau` varchar(255) DEFAULT NULL,
  `sodienthoai` varchar(20) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `mavaitro` varchar(36) DEFAULT NULL,
  `trangthai` enum('hoatdong','khoa') DEFAULT 'hoatdong',
  `daxacthuc` tinyint(1) DEFAULT 0,
  `loai_xacthuc` enum('email','matkhau','otp') DEFAULT NULL,
  `matoken` varchar(100) DEFAULT NULL,
  `ngaytao` datetime DEFAULT current_timestamp(),
  `ngaycapnhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`manguoidung`, `hoten`, `email`, `matkhau`, `sodienthoai`, `diachi`, `mavaitro`, `trangthai`, `daxacthuc`, `loai_xacthuc`, `matoken`, `ngaytao`, `ngaycapnhat`) VALUES
('ND01', 'Nguyễn Cao Kỳ Duyên', 'nguyencaokyduyen3105@gmail.com', '$2y$10$QC09nbpv0FoGlzcG2vRwmOgr2VaSN6XBX7thoU0KnPZDmkCNlaLlK', '0333920918', NULL, 'SYS', 'hoatdong', 0, NULL, NULL, '2025-12-07 19:29:52', '2025-12-07 19:32:18'),
('ND02', 'Phạm Thị Bảo Ngân', 'ngan@gmail.com', '$2y$10$wlFfRyQYgwtqLDVBRyv0r.2Kk6vNFtTmdDMB2uH0I56cLpufNg4N6', '0333920918', NULL, 'QL', 'hoatdong', 0, NULL, NULL, '2025-12-07 19:41:15', '2025-12-08 15:08:25'),
('ND03', 'Mai Thị Thanh Nhàn', 'nhan@gmail.com', '$2y$10$ZDErLAnSzmr/.6AhbOq5r.OGc.I0H6mi8tgLnGq58maSgpTQcuZrS', '0333920918', NULL, 'NV', 'hoatdong', 0, NULL, NULL, '2025-12-08 15:05:31', '2025-12-08 15:08:36'),
('ND04', 'Chu Thị Ngọc Mỹ', 'my@gmail.com', '$2y$10$kgdbvkA8yS8CfNtpRXLV0.yOhiZ3Ifdjvzbq5CozoolOIOfXjt74y', '0333920918', NULL, NULL, 'hoatdong', 0, NULL, NULL, '2025-12-08 15:06:07', '2025-12-08 15:06:07'),
('ND05', 'Giang Gia Hân', 'han@gmail.com', '$2y$10$v9h1E71/zf2.tg5njRSNNOsMYOQwzriDIX8lmglRA.PjVVrJBJcJu', '0333920918', NULL, NULL, 'hoatdong', 0, NULL, NULL, '2025-12-08 15:06:52', '2025-12-08 15:06:52'),
('ND06', 'Lê Thị Hiền', 'hien@gmail.com', '$2y$10$aGzsS0jEoqiAIwIl2yA4KunW9cwc/Dn6mCx8Esu0VM/P5SFul6Tbu', '0333920918', NULL, NULL, 'hoatdong', 0, NULL, NULL, '2025-12-08 15:07:22', '2025-12-08 15:07:22');

-- --------------------------------------------------------

--
-- Table structure for table `phong`
--

CREATE TABLE `phong` (
  `maphong` varchar(36) NOT NULL,
  `mahomestay` varchar(36) DEFAULT NULL,
  `maloai` varchar(36) DEFAULT NULL,
  `tenphong` varchar(150) DEFAULT NULL,
  `giamoidem` decimal(12,2) DEFAULT NULL,
  `succhua` int(11) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `hinhanh` varchar(255) DEFAULT NULL,
  `trangthai` enum('trong','dat','baotri') DEFAULT 'trong',
  `ngaytao` datetime DEFAULT current_timestamp(),
  `ngaycapnhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phong`
--

INSERT INTO `phong` (`maphong`, `mahomestay`, `maloai`, `tenphong`, `giamoidem`, `succhua`, `mota`, `hinhanh`, `trangthai`, `ngaytao`, `ngaycapnhat`) VALUES
('BDB096C6D4D56F4012923D4260C195C1', 'HS04', 'LP01', '202', 7555.00, 4, '0', NULL, 'trong', '2025-12-08 18:48:35', '2025-12-08 18:48:35'),
('P01', 'HS03', 'LP01', 'Phòng đơn 101', 500000.00, 2, 'Phòng đơn tiện nghi', 'phong101.jpg', 'trong', '2025-12-08 16:46:05', '2025-12-08 16:46:05'),
('P02', 'HS03', 'LP02', 'Phòng đôi 102', 800000.00, 4, 'Phòng đôi rộng rãi', 'phong102.jpg', 'trong', '2025-12-08 16:46:05', '2025-12-08 16:46:05'),
('P03', 'HS04', 'LP01', 'Phòng đơn 201', 450000.00, 2, 'Phòng đơn nhỏ gọn', 'phong201.jpg', 'trong', '2025-12-08 16:46:05', '2025-12-08 16:46:05'),
('P04', 'HS04', 'LP02', 'Phòng đôi 202', 750000.00, 4, 'Phòng đôi thoải mái', 'phong202.jpg', 'baotri', '2025-12-08 16:46:05', '2025-12-08 16:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `phuongthucthanhtoan`
--

CREATE TABLE `phuongthucthanhtoan` (
  `maphuongthuc` varchar(36) NOT NULL,
  `tenphuongthuc` varchar(50) DEFAULT NULL,
  `nhacungcap` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phuongthucthanhtoan`
--

INSERT INTO `phuongthucthanhtoan` (`maphuongthuc`, `tenphuongthuc`, `nhacungcap`) VALUES
('PT01', 'Momo', 'MOMO'),
('PT02', 'Banking', 'Vietcombank');

-- --------------------------------------------------------

--
-- Table structure for table `thanhtoan`
--

CREATE TABLE `thanhtoan` (
  `mathanhtoan` varchar(36) NOT NULL,
  `madatphong` varchar(36) DEFAULT NULL,
  `maphuongthuc` varchar(36) DEFAULT NULL,
  `sotien` decimal(12,2) DEFAULT NULL,
  `ngaythanhtoan` datetime DEFAULT NULL,
  `trangthai` enum('cho','dathanhtoan','thatbai','hoantra') DEFAULT 'cho',
  `magiaodich` varchar(50) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thanhtoan`
--

INSERT INTO `thanhtoan` (`mathanhtoan`, `madatphong`, `maphuongthuc`, `sotien`, `ngaythanhtoan`, `trangthai`, `magiaodich`, `ghichu`) VALUES
('TT01', 'DP01', 'PT01', 500000.00, '2025-12-08 12:00:00', 'dathanhtoan', NULL, NULL),
('TT02', 'DP02', 'PT02', 2400000.00, '2025-12-08 13:00:00', 'dathanhtoan', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `thongke`
--

CREATE TABLE `thongke` (
  `mathongke` varchar(36) NOT NULL,
  `mahomestay` varchar(36) DEFAULT NULL,
  `ngay` date DEFAULT NULL,
  `tongdat` int(11) DEFAULT NULL,
  `tongdoanhthu` decimal(12,2) DEFAULT NULL,
  `diemtb` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thongke`
--

INSERT INTO `thongke` (`mathongke`, `mahomestay`, `ngay`, `tongdat`, `tongdoanhthu`, `diemtb`) VALUES
('TK01', 'HS03', '2025-12-08', 2, 3400000.00, 4.5),
('TK02', 'HS04', '2025-12-08', 1, 2400000.00, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tiennghi`
--

CREATE TABLE `tiennghi` (
  `matiennghi` int(11) NOT NULL,
  `tentiennghi` varchar(100) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiennghi`
--

INSERT INTO `tiennghi` (`matiennghi`, `tentiennghi`, `icon`) VALUES
(1, 'Wifi', 'fa-solid fa-wifi'),
(2, 'Điều hòa', 'fa-solid fa-snowflake'),
(3, 'Tivi', 'fa-solid fa-tv'),
(4, 'Bếp', 'fa-solid fa-kitchen-set'),
(5, 'Hồ bơi', 'fa-solid fa-swimming-pool');

-- --------------------------------------------------------

--
-- Table structure for table `tiennghihomestay`
--

CREATE TABLE `tiennghihomestay` (
  `mahomestay` varchar(36) NOT NULL,
  `ma_tiennghi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiennghihomestay`
--

INSERT INTO `tiennghihomestay` (`mahomestay`, `ma_tiennghi`) VALUES
('HS03', 1),
('HS03', 2),
('HS03', 3),
('HS04', 1),
('HS04', 4),
('HS04', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tiennghiphong`
--

CREATE TABLE `tiennghiphong` (
  `maphong` varchar(36) NOT NULL,
  `ma_tiennghi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiennghiphong`
--

INSERT INTO `tiennghiphong` (`maphong`, `ma_tiennghi`) VALUES
('P01', 1),
('P01', 2),
('P02', 1),
('P02', 2),
('P02', 3),
('P03', 1),
('P03', 2),
('P04', 1),
('P04', 4);

-- --------------------------------------------------------

--
-- Table structure for table `vaitro`
--

CREATE TABLE `vaitro` (
  `mavaitro` varchar(36) NOT NULL,
  `tenvaitro` varchar(50) DEFAULT NULL,
  `capdo` enum('super','quanly','nhanvien') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vaitro`
--

INSERT INTO `vaitro` (`mavaitro`, `tenvaitro`, `capdo`) VALUES
('KH', 'Khách hàng', NULL),
('NV', 'Nhân viên', 'nhanvien'),
('QL', 'Quản lý cơ sở', 'quanly'),
('SYS', 'Chủ hệ thống', 'super');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baocao`
--
ALTER TABLE `baocao`
  ADD PRIMARY KEY (`mabaocao`),
  ADD KEY `manguoidung` (`manguoidung`);

--
-- Indexes for table `binhluan`
--
ALTER TABLE `binhluan`
  ADD PRIMARY KEY (`mabinhluan`),
  ADD KEY `madanhgia` (`madanhgia`),
  ADD KEY `manguoidung` (`manguoidung`);

--
-- Indexes for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`madanhgia`),
  ADD KEY `manguoidung` (`manguoidung`),
  ADD KEY `mahomestay` (`mahomestay`);

--
-- Indexes for table `datphong`
--
ALTER TABLE `datphong`
  ADD PRIMARY KEY (`madatphong`),
  ADD KEY `manguoidung` (`manguoidung`),
  ADD KEY `maphong` (`maphong`);

--
-- Indexes for table `hinhdanhgia`
--
ALTER TABLE `hinhdanhgia`
  ADD PRIMARY KEY (`mahinh`),
  ADD KEY `madanhgia` (`madanhgia`);

--
-- Indexes for table `hoantien`
--
ALTER TABLE `hoantien`
  ADD PRIMARY KEY (`mahoantien`),
  ADD KEY `mathanhtoan` (`mathanhtoan`);

--
-- Indexes for table `homestay`
--
ALTER TABLE `homestay`
  ADD PRIMARY KEY (`mahomestay`),
  ADD KEY `machu` (`machu`);

--
-- Indexes for table `lichsudatphong`
--
ALTER TABLE `lichsudatphong`
  ADD PRIMARY KEY (`malichsu`),
  ADD KEY `madatphong` (`madatphong`);

--
-- Indexes for table `loaiphong`
--
ALTER TABLE `loaiphong`
  ADD PRIMARY KEY (`maloai`);

--
-- Indexes for table `magiamgia`
--
ALTER TABLE `magiamgia`
  ADD PRIMARY KEY (`magiam`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`manguoidung`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `mavaitro` (`mavaitro`);

--
-- Indexes for table `phong`
--
ALTER TABLE `phong`
  ADD PRIMARY KEY (`maphong`),
  ADD KEY `mahomestay` (`mahomestay`),
  ADD KEY `maloai` (`maloai`);

--
-- Indexes for table `phuongthucthanhtoan`
--
ALTER TABLE `phuongthucthanhtoan`
  ADD PRIMARY KEY (`maphuongthuc`);

--
-- Indexes for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD PRIMARY KEY (`mathanhtoan`),
  ADD KEY `madatphong` (`madatphong`),
  ADD KEY `maphuongthuc` (`maphuongthuc`);

--
-- Indexes for table `thongke`
--
ALTER TABLE `thongke`
  ADD PRIMARY KEY (`mathongke`),
  ADD KEY `mahomestay` (`mahomestay`);

--
-- Indexes for table `tiennghi`
--
ALTER TABLE `tiennghi`
  ADD PRIMARY KEY (`matiennghi`),
  ADD UNIQUE KEY `tentiennghi` (`tentiennghi`);

--
-- Indexes for table `tiennghihomestay`
--
ALTER TABLE `tiennghihomestay`
  ADD PRIMARY KEY (`mahomestay`,`ma_tiennghi`),
  ADD KEY `ma_tiennghi` (`ma_tiennghi`);

--
-- Indexes for table `tiennghiphong`
--
ALTER TABLE `tiennghiphong`
  ADD PRIMARY KEY (`maphong`,`ma_tiennghi`),
  ADD KEY `ma_tiennghi` (`ma_tiennghi`);

--
-- Indexes for table `vaitro`
--
ALTER TABLE `vaitro`
  ADD PRIMARY KEY (`mavaitro`),
  ADD UNIQUE KEY `tenvaitro` (`tenvaitro`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tiennghi`
--
ALTER TABLE `tiennghi`
  MODIFY `matiennghi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `baocao`
--
ALTER TABLE `baocao`
  ADD CONSTRAINT `baocao_ibfk_1` FOREIGN KEY (`manguoidung`) REFERENCES `nguoidung` (`manguoidung`) ON DELETE SET NULL;

--
-- Constraints for table `binhluan`
--
ALTER TABLE `binhluan`
  ADD CONSTRAINT `binhluan_ibfk_1` FOREIGN KEY (`madanhgia`) REFERENCES `danhgia` (`madanhgia`) ON DELETE CASCADE,
  ADD CONSTRAINT `binhluan_ibfk_2` FOREIGN KEY (`manguoidung`) REFERENCES `nguoidung` (`manguoidung`) ON DELETE SET NULL;

--
-- Constraints for table `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`manguoidung`) REFERENCES `nguoidung` (`manguoidung`) ON DELETE SET NULL,
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`mahomestay`) REFERENCES `homestay` (`mahomestay`) ON DELETE CASCADE;

--
-- Constraints for table `datphong`
--
ALTER TABLE `datphong`
  ADD CONSTRAINT `datphong_ibfk_1` FOREIGN KEY (`manguoidung`) REFERENCES `nguoidung` (`manguoidung`) ON DELETE SET NULL,
  ADD CONSTRAINT `datphong_ibfk_2` FOREIGN KEY (`maphong`) REFERENCES `phong` (`maphong`) ON DELETE CASCADE;

--
-- Constraints for table `hinhdanhgia`
--
ALTER TABLE `hinhdanhgia`
  ADD CONSTRAINT `hinhdanhgia_ibfk_1` FOREIGN KEY (`madanhgia`) REFERENCES `danhgia` (`madanhgia`) ON DELETE CASCADE;

--
-- Constraints for table `hoantien`
--
ALTER TABLE `hoantien`
  ADD CONSTRAINT `hoantien_ibfk_1` FOREIGN KEY (`mathanhtoan`) REFERENCES `thanhtoan` (`mathanhtoan`) ON DELETE CASCADE;

--
-- Constraints for table `homestay`
--
ALTER TABLE `homestay`
  ADD CONSTRAINT `homestay_ibfk_1` FOREIGN KEY (`machu`) REFERENCES `nguoidung` (`manguoidung`) ON DELETE SET NULL;

--
-- Constraints for table `lichsudatphong`
--
ALTER TABLE `lichsudatphong`
  ADD CONSTRAINT `lichsudatphong_ibfk_1` FOREIGN KEY (`madatphong`) REFERENCES `datphong` (`madatphong`) ON DELETE CASCADE;

--
-- Constraints for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD CONSTRAINT `nguoidung_ibfk_1` FOREIGN KEY (`mavaitro`) REFERENCES `vaitro` (`mavaitro`) ON DELETE SET NULL;

--
-- Constraints for table `phong`
--
ALTER TABLE `phong`
  ADD CONSTRAINT `phong_ibfk_1` FOREIGN KEY (`mahomestay`) REFERENCES `homestay` (`mahomestay`) ON DELETE CASCADE,
  ADD CONSTRAINT `phong_ibfk_2` FOREIGN KEY (`maloai`) REFERENCES `loaiphong` (`maloai`) ON DELETE SET NULL;

--
-- Constraints for table `thanhtoan`
--
ALTER TABLE `thanhtoan`
  ADD CONSTRAINT `thanhtoan_ibfk_1` FOREIGN KEY (`madatphong`) REFERENCES `datphong` (`madatphong`) ON DELETE CASCADE,
  ADD CONSTRAINT `thanhtoan_ibfk_2` FOREIGN KEY (`maphuongthuc`) REFERENCES `phuongthucthanhtoan` (`maphuongthuc`) ON DELETE SET NULL;

--
-- Constraints for table `thongke`
--
ALTER TABLE `thongke`
  ADD CONSTRAINT `thongke_ibfk_1` FOREIGN KEY (`mahomestay`) REFERENCES `homestay` (`mahomestay`) ON DELETE CASCADE;

--
-- Constraints for table `tiennghihomestay`
--
ALTER TABLE `tiennghihomestay`
  ADD CONSTRAINT `tiennghihomestay_ibfk_1` FOREIGN KEY (`mahomestay`) REFERENCES `homestay` (`mahomestay`) ON DELETE CASCADE,
  ADD CONSTRAINT `tiennghihomestay_ibfk_2` FOREIGN KEY (`ma_tiennghi`) REFERENCES `tiennghi` (`matiennghi`) ON DELETE CASCADE;

--
-- Constraints for table `tiennghiphong`
--
ALTER TABLE `tiennghiphong`
  ADD CONSTRAINT `tiennghiphong_ibfk_1` FOREIGN KEY (`maphong`) REFERENCES `phong` (`maphong`) ON DELETE CASCADE,
  ADD CONSTRAINT `tiennghiphong_ibfk_2` FOREIGN KEY (`ma_tiennghi`) REFERENCES `tiennghi` (`matiennghi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
