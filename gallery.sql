-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 10, 2024 at 05:07 PM
-- Server version: 8.4.0
-- PHP Version: 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gallery`
--

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `sno` int NOT NULL,
  `img_id` int NOT NULL,
  `file_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `file_path` varchar(100) NOT NULL,
  `img_status` int DEFAULT NULL,
  `like_status` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`sno`, `img_id`, `file_name`, `file_path`, `img_status`, `like_status`) VALUES
(1, 1, 'Screenshot 2024-04-25 131531.png', 'upload-images/Screenshot 2024-04-25 131531.png', 0, 0),
(2, 2, 'Screenshot 2024-04-23 224735.png', 'upload-images/Screenshot 2024-04-23 224735.png', 0, 0),
(3, 2, 'Screenshot 2024-04-23 230742.png', 'upload-images/Screenshot 2024-04-23 230742.png', 0, 0),
(4, 2, 'Screenshot 2024-04-29 160339.png', 'upload-images/Screenshot 2024-04-29 160339.png', 0, 0),
(5, 3, 'photo.jpg', 'upload-images/photo.jpg', 0, 0),
(6, 3, 's.er raj.jpg', 'upload-images/s.er raj.jpg', 0, 0),
(7, 4, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(8, 4, 'ae77c250cefbcc7ae1ca93c6a1e9473f.jpg', 'upload-images/ae77c250cefbcc7ae1ca93c6a1e9473f.jpg', 0, 0),
(9, 4, 'ghosna.jpg', 'upload-images/ghosna.jpg', 0, 0),
(15, 6, 'Screenshot 2024-04-25 131623.png', 'upload-images/Screenshot 2024-04-25 131623.png', 0, 0),
(16, 6, 'Screenshot 2024-04-25 134423.png', 'upload-images/Screenshot 2024-04-25 134423.png', 0, 0),
(17, 10, 'Screenshot 2023-10-26 113847.png', 'upload-images/Screenshot 2023-10-26 113847.png', 0, 0),
(18, 10, 'Screenshot 2023-10-26 113907.png', 'upload-images/Screenshot 2023-10-26 113907.png', 1, 0),
(19, 10, 'Screenshot 2023-12-20 224131.png', 'upload-images/Screenshot 2023-12-20 224131.png', 1, 0),
(22, 13, 's.er raj.jpg', 'upload-images/s.er raj.jpg', 1, 0),
(32, 14, 'ct110x3.webp', 'upload-images/ct110x3.webp', 0, 0),
(38, 5, 'e544d9c1-481a-4d8a-97ac-f1665edc6c2f - Copy.jfif', 'upload-images/e544d9c1-481a-4d8a-97ac-f1665edc6c2f - Copy.jfif', 1, 0),
(43, 27, 'WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 'upload-images/WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 0, 0),
(44, 28, 'WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 'upload-images/WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 1, 0),
(45, 29, 'WhatsApp Image 2024-09-18 at 16.57.17_32f60ae9.jpg', 'upload-images/WhatsApp Image 2024-09-18 at 16.57.17_32f60ae9.jpg', 1, 0),
(46, 30, 'WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 'upload-images/WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 1, 0),
(47, 31, 'WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 'upload-images/WhatsApp Image 2024-09-22 at 12.24.04_4cdaff2e.jpg', 1, 0),
(50, 15, 'photo.jpg', 'upload-images/photo.jpg', 0, 0),
(51, 32, '10th.jpg', 'upload-images/10th.jpg', 0, 0),
(52, 33, '10th.jpg', 'upload-images/10th.jpg', 1, 0),
(53, 34, '10th.jpg', 'upload-images/10th.jpg', 0, 0),
(54, 35, 'HigSchoolMarksheet.pdf', 'upload-images/HigSchoolMarksheet.pdf', 0, 0),
(55, 36, 'HigSchoolMarksheet.pdf', 'upload-images/HigSchoolMarksheet.pdf', 1, 0),
(56, 37, 'background.jpg', 'upload-images/background.jpg', 1, 0),
(57, 37, 'doc.png', 'upload-images/doc.png', 0, 0),
(58, 37, 'excel.png', 'upload-images/excel.png', 0, 0),
(59, 37, 'pdf.png', 'upload-images/pdf.png', 0, 0),
(60, 37, 'photo.png', 'upload-images/photo.png', 0, 0),
(61, 37, 'ppt.png', 'upload-images/ppt.png', 0, 0),
(62, 37, 'xls.png', 'upload-images/xls.png', 0, 0),
(63, 38, '1.jpg', 'upload-images/1.jpg', 0, 1),
(64, 38, '2.jpg', 'upload-images/2.jpg', 0, 1),
(65, 38, '3.jpg', 'upload-images/3.jpg', 0, 0),
(66, 38, '4.jpg', 'upload-images/4.jpg', 0, 0),
(67, 38, '5.jpg', 'upload-images/5.jpg', 0, 0),
(68, 38, '6.jpg', 'upload-images/6.jpg', 0, 1),
(69, 38, '7.jpg', 'upload-images/7.jpg', 0, 1),
(70, 39, '1.jpg', 'upload-images/1.jpg', 0, 1),
(71, 39, '2.jpg', 'upload-images/2.jpg', 0, 1),
(72, 39, '3.jpg', 'upload-images/3.jpg', 0, 1),
(73, 40, '1.jpg', 'upload-images/1.jpg', 0, 1),
(74, 40, '2.jpg', 'upload-images/2.jpg', 0, 1),
(75, 40, '3.jpg', 'upload-images/3.jpg', 0, 1),
(78, 42, 'Bca admit.xlsx', 'upload-images/Bca admit.xlsx', 0, 0),
(79, 43, 'Minor Project PPT.pptx', 'upload-images/Minor Project PPT.pptx', 0, 0),
(80, 44, 'gyandeep.png', 'upload-images/gyandeep.png', 0, 0),
(81, 45, '917860768151_status_7935d2de41a74ee0b259afb6281131a7.mp4', 'upload-images/917860768151_status_7935d2de41a74ee0b259afb6281131a7.mp4', 0, 0),
(82, 46, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(83, 47, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(84, 48, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(85, 49, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(86, 50, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(88, 51, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(94, 52, '31_1.jpg', 'upload-images/31_1.jpg', 1, 0),
(95, 53, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(96, 54, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(97, 55, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(98, 56, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(99, 57, '31_1.jpg', 'upload-images/31_1.jpg', 0, 0),
(100, 58, 'Admit Card SSC CGL.pdf', 'upload-images/Admit Card SSC CGL.pdf', 1, 0),
(101, 59, 'application.pdf', 'upload-images/application.pdf', 1, 0),
(105, 61, 'laser_based_security_alarm_system_schematics_bb_kTdz9L9nut.jpg', 'upload-images/laser_based_security_alarm_system_schematics_bb_kTdz9L9nut.jpg', 0, 0),
(106, 61, 'LASER-BASED-SECURITY-SYSTEM-FOR-HOME.pdf', 'upload-images/LASER-BASED-SECURITY-SYSTEM-FOR-HOME.pdf', 0, 0),
(107, 61, 'photo.jpg', 'upload-images/photo.jpg', 0, 0),
(108, 61, 'ration card.jpg', 'upload-images/ration card.jpg', 0, 0),
(109, 61, 's.er raj.jpg', 'upload-images/s.er raj.jpg', 0, 0),
(110, 61, 'Snapchat-1904676121.jpg', 'upload-images/Snapchat-1904676121.jpg', 0, 0),
(111, 60, 'caseRaj.docx', 'upload-images/caseRaj.docx', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `navigation`
--

CREATE TABLE `navigation` (
  `sno` int NOT NULL,
  `icon` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `navigation`
--

INSERT INTO `navigation` (`sno`, `icon`, `url`, `name`) VALUES
(1, 'fa fa-dashboard', 'admin.php', 'Dashboard'),
(2, 'fa fa-search', 'photos.php', 'Search'),
(3, 'fas fa-images', 'albums.php', 'Albums'),
(4, 'fa fa-upload', 'upload.php', 'Upload'),
(5, 'fa-solid fa-trash', 'trash.php', 'Trash');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `sno` int NOT NULL,
  `admin_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mobile_number` varchar(100) NOT NULL,
  `email_id` varchar(100) NOT NULL,
  `confirm_password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`sno`, `admin_name`, `mobile_number`, `email_id`, `confirm_password`) VALUES
(1, 'Rajawant Yadav', '8601905196', 'sadmin', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `sno` int NOT NULL,
  `img_title` varchar(100) NOT NULL,
  `img_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `img_department` varchar(100) NOT NULL,
  `upload_date` date NOT NULL,
  `img_status` int NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `upload`
--

INSERT INTO `upload` (`sno`, `img_title`, `img_type`, `img_department`, `upload_date`, `img_status`, `timestamp`) VALUES
(1, 'Freind', 'image', 'Freinds', '2024-06-19', 0, '2024-09-24 11:33:47.120405'),
(2, 'Faimly', 'image', 'Faimly', '2024-06-19', 0, '2024-09-24 11:33:47.120405'),
(3, 'Employee', 'image', 'UPRNSS', '2024-06-20', 0, '2024-09-24 11:33:47.120405'),
(4, 'travel', 'image', 'UPCB', '2024-06-20', 0, '2024-09-24 11:33:47.120405'),
(5, 'Test', 'image', 'KNPISS', '2024-06-18', 1, '2024-09-24 11:33:47.120405'),
(6, 'Trash', 'image', 'Bin', '2024-06-17', 0, '2024-09-24 11:33:47.120405'),
(10, 'demo', 'image', 'Demo1', '2024-06-16', 0, '2024-09-24 11:33:47.120405'),
(12, 'photo', 'image', 'newalbum', '2024-09-17', 1, '2024-09-24 11:33:47.120405'),
(13, 'event', 'image', 'newalbum', '2024-09-17', 1, '2024-09-24 11:33:47.120405'),
(14, 'event', 'image', 'newalbum', '2024-09-17', 0, '2024-09-24 11:33:47.120405'),
(15, 'Latest', 'image', 'newalbum', '2024-09-22', 0, '2024-09-24 11:33:47.120405'),
(16, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(17, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(18, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(19, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(20, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(21, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(22, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(23, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(24, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(25, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(26, 'myimg', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(27, 'myimg', 'image', 'Demo1', '2024-09-22', 0, '2024-09-24 11:33:47.120405'),
(28, 'myimg', 'image', 'Demo1', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(29, 'mantriji ka photo', 'image', 'Freinds', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(30, 'mantri ji', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(31, 'mantri ji', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(32, 'testp', 'image', 'newalbum', '2024-09-22', 0, '2024-09-24 11:33:47.120405'),
(33, 'testp', 'image', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(34, 'test2', 'image', 'newalbum', '2024-09-22', 0, '2024-09-24 11:33:47.120405'),
(35, 'test2', 'pdf', 'newalbum', '2024-09-22', 0, '2024-09-24 11:33:47.120405'),
(36, 'test2', 'pdf', 'newalbum', '2024-09-22', 1, '2024-09-24 11:33:47.120405'),
(37, 'testl', 'image', 'newalbum', '2024-09-24', 0, '2024-09-24 11:35:41.000000'),
(38, 'Convocation', 'image', 'Politics', '2024-10-01', 0, '2024-10-01 07:42:53.000000'),
(39, 'Meeting', 'image', 'Meeting', '2024-10-01', 0, '2024-10-01 07:58:59.000000'),
(40, 'Meeting', 'image', 'Meeting', '2024-10-01', 0, '2024-10-01 07:59:08.000000'),
(41, 'docs', 'doc', 'Meeting', '2024-10-01', 1, '2024-10-01 09:50:01.000000'),
(42, 'excel', 'excel', 'Meeting', '2024-10-01', 0, '2024-10-01 09:51:57.000000'),
(43, 'ppt', 'ppt', 'Meeting', '2024-10-01', 0, '2024-10-01 09:53:36.000000'),
(44, 'Final', 'image', 'newalbum', '2024-10-09', 0, '2024-10-09 12:11:11.000000'),
(45, 'myvd', 'image', 'video', '2024-10-09', 0, '2024-10-09 12:35:40.000000'),
(46, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 05:47:33.000000'),
(47, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 05:47:50.000000'),
(48, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 05:50:44.000000'),
(49, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 05:52:23.000000'),
(50, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 05:52:30.000000'),
(51, 'other', '', 'newalbum', '2024-10-10', 1, '2024-10-10 05:59:58.000000'),
(52, 'other', 'image', 'newalbum', '2024-10-10', 1, '2024-10-10 06:02:52.000000'),
(53, 'other', 'image', 'newalbum', '2024-10-10', 0, '2024-10-10 06:12:57.000000'),
(54, 'other1', 'image', 'KNPISS', '2024-10-10', 0, '2024-10-10 06:14:25.000000'),
(55, 'other1', 'image', 'KNPISS', '2024-10-10', 0, '2024-10-10 06:15:30.000000'),
(56, 'other1', 'image', 'KNPISS', '2024-10-10', 0, '2024-10-10 06:17:14.000000'),
(57, 'other1', 'image', 'KNPISS', '2024-10-10', 0, '2024-10-10 06:17:59.000000'),
(58, 'nbhnjk', 'image', 'Faimly', '2024-10-10', 1, '2024-10-10 07:15:34.000000'),
(59, 'ytf', 'pdf', 'Meeting', '2024-10-10', 1, '2024-10-10 07:18:45.000000'),
(60, 'Document', 'doc', 'Freinds', '2024-10-10', 0, '2024-10-10 07:23:05.000000'),
(61, 'demo RAj', 'image', 'Demo Raj', '2024-10-10', 0, '2024-10-10 11:59:52.000000');

-- --------------------------------------------------------

--
-- Table structure for table `upload_trans`
--

CREATE TABLE `upload_trans` (
  `sno` int NOT NULL,
  `upload_id` int NOT NULL,
  `tag` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `upload_trans`
--

INSERT INTO `upload_trans` (`sno`, `upload_id`, `tag`) VALUES
(1, 1, '#freinds'),
(2, 1, '#masti'),
(3, 2, '#faimly'),
(4, 2, '#events'),
(5, 2, 'travel'),
(6, 3, '#employee'),
(7, 3, '#developer'),
(8, 4, '#senior'),
(9, 4, '#work'),
(13, 6, 'test'),
(14, 6, '#check'),
(15, 10, '#freinds'),
(16, 10, '#developer'),
(17, 11, '#employee'),
(18, 11, '#work'),
(19, 12, '#greet'),
(20, 13, '#greet'),
(21, 14, '#greet'),
(30, 5, '#greet'),
(31, 5, '#masti'),
(32, 5, '#try'),
(33, 5, '#faimly'),
(49, 16, '#photo'),
(50, 17, '#photo'),
(51, 18, '#photo'),
(52, 19, '#photo'),
(53, 20, '#photo'),
(54, 21, '#greet'),
(55, 22, '#greet'),
(56, 23, '#greet'),
(57, 24, '#photo'),
(58, 25, '#photo'),
(59, 26, '#photo'),
(60, 27, '#photo'),
(61, 28, '#photo'),
(62, 30, '#mantriji'),
(63, 31, '#mantriji'),
(72, 15, '#myphoto'),
(73, 15, '#young'),
(74, 15, '#nice'),
(75, 15, '#faimly'),
(76, 32, '#mantriji'),
(77, 33, '#mantriji'),
(78, 34, '#greet'),
(79, 35, '#greet'),
(80, 36, '#greet'),
(81, 37, '#photo'),
(82, 38, '#greet'),
(83, 38, '#mantriji'),
(84, 38, '#cm'),
(85, 39, '#greet'),
(86, 39, '#namste'),
(87, 39, '#mantriji'),
(88, 40, '#greet'),
(89, 40, '#namste'),
(90, 40, '#mantriji'),
(92, 41, '#greet'),
(93, 42, '#greet'),
(94, 43, '#greet'),
(95, 44, '#final'),
(96, 45, '#video'),
(97, 48, '1'),
(98, 49, '1'),
(99, 50, '1'),
(101, 51, '39'),
(107, 52, 'fbhghk'),
(108, 53, 'lasttag'),
(109, 54, 'myothertag'),
(110, 55, 'myothertag'),
(111, 56, 'myothertag'),
(112, 57, 'myothertag'),
(113, 58, '1'),
(114, 59, '#faimly'),
(118, 61, 'demomeet'),
(119, 60, '#work');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`sno`),
  ADD KEY `img_id` (`img_id`);

--
-- Indexes for table `navigation`
--
ALTER TABLE `navigation`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`sno`),
  ADD KEY `img_status` (`img_status`);

--
-- Indexes for table `upload_trans`
--
ALTER TABLE `upload_trans`
  ADD PRIMARY KEY (`sno`),
  ADD KEY `upload_id` (`upload_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `sno` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `navigation`
--
ALTER TABLE `navigation`
  MODIFY `sno` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `sno` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `sno` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `upload_trans`
--
ALTER TABLE `upload_trans`
  MODIFY `sno` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
