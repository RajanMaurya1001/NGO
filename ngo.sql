-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 12:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ngo`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_data`
--

CREATE TABLE `contact_data` (
  `id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(20) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_data`
--

INSERT INTO `contact_data` (`id`, `name`, `email`, `phone`, `message`, `created_At`) VALUES
(1, 'Rajan Kushwaha', 'rajan25kushwaha@gmai', '8303293043', 'Hello, this side Rajan Kushwaha From Deoria UtrtarPreadesh.', '2025-03-07 08:48:47.682686'),
(2, 'Adam Berger', 'zysurujas@mailinator', '+1 (546) 228-7139', 'Temporibus in nobis ', '2025-03-07 08:53:07.652415'),
(4, 'Rajan Kushwaha', 'rajan25kushwaha@gmai', '5623485656', 'hii', '2025-03-10 04:53:23.892357'),
(5, 'Kuldeep Kushwaha', 'king@gmail.com', '9656324965', 'hello, Developers', '2025-03-10 14:19:33.588625'),
(6, 'Kuldeep Kushwaha', 'king@gmail.com', '9656324965', 'hello, Developers', '2025-03-10 14:19:55.664277');

-- --------------------------------------------------------

--
-- Table structure for table `donate_data`
--

CREATE TABLE `donate_data` (
  `id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `number` int(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pancard` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `document` varchar(50) NOT NULL,
  `d_number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `image` varchar(150) NOT NULL,
  `docFront_image` varchar(150) NOT NULL,
  `docBack_image` varchar(150) NOT NULL,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donate_data`
--

INSERT INTO `donate_data` (`id`, `name`, `number`, `email`, `pancard`, `amount`, `document`, `d_number`, `address`, `image`, `docFront_image`, `docBack_image`, `created_At`) VALUES
(6, 'Rajan Kushwaha', 2147483647, 'rajan25kushwaha@gmail.com', '4368Zqc5D', '240', 'Pan Card', '43685', 'hjwftyedfjyfeuyfjyuewfyj', '1741290121rubaitul-azad-N0gLp-w6zF4-unsplash.jpg', '1741290121Difference Between Procreate and Illustrator.jpeg', '1741290121Dream of earning big online_ Our 6-figure blueprint is tailor-made for busy lives and tech beginners!______.jpeg', '2025-03-06 19:42:01.702715');

-- --------------------------------------------------------

--
-- Table structure for table `memberapply_data`
--

CREATE TABLE `memberapply_data` (
  `id` int(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `aadhar_number` varchar(20) NOT NULL,
  `profession` varchar(80) NOT NULL,
  `blood_group` varchar(10) NOT NULL,
  `document` varchar(80) NOT NULL,
  `state` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `pin_code` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `image` varchar(150) NOT NULL,
  `document_image` varchar(150) NOT NULL,
  `otherDoc_image` varchar(150) NOT NULL,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberapply_data`
--

INSERT INTO `memberapply_data` (`id`, `name`, `gender`, `dob`, `number`, `email`, `aadhar_number`, `profession`, `blood_group`, `document`, `state`, `district`, `pin_code`, `address`, `image`, `document_image`, `otherDoc_image`, `created_At`) VALUES
(3, 'op gupta', 'Male', '2025-03-13', '1324567980', 'rajan25kushwaha@gmail.com', '123546978236', 'Student', 'A+', 'Pan Card', 'Uttar Pradesh', 'Ayodhya', '274001', 'vill-ayodhya', '1741334553rubaitul-azad-N0gLp-w6zF4-unsplash.jpg', '1741334553Who’s the Real Jesus _ Daily Devotional _ Inspiration Ministries (1).jpg', '1741334553Gathering Homebuilding Ideas Without Losing Your Mind.jpg', '2025-03-07 08:02:33.884262'),
(5, 'op gupta', 'Male', '2025-03-13', '1324567980', 'rajan25kushwaha@gmail.com', '123546978236', 'Student', 'A+', 'Pan Card', 'Uttar Pradesh', 'Ayodhya', '274001', 'vill-ayodhya', '1741336287rubaitul-azad-N0gLp-w6zF4-unsplash.jpg', '1741336287Who’s the Real Jesus _ Daily Devotional _ Inspiration Ministries (1).jpg', '1741336287Gathering Homebuilding Ideas Without Losing Your Mind.jpg', '2025-03-07 08:31:27.187682'),
(6, 'Anurag Kushwaha', 'Male', '2025-02-25', '5698978946', 'anurag@gmail.com', '567686961626', 'Software Engineer', 'A+', 'Aadhar Card', 'Uttar Pradesh', 'Deoria', '274001', 'Vill-Ijarahi', '1742274615ak.jpg', '1742274615DFD-1.png', '1742274615er digram.png', '2025-03-18 05:10:15.856799'),
(7, 'Anurag Kushwaha', 'Male', '2025-02-25', '5698978946', 'anurag@gmail.com', '567686961626', 'Software Engineer', 'A+', 'Aadhar Card', 'Uttar Pradesh', 'Deoria', '274001', 'Vill-Ijarahi', '1742274648ak.jpg', '1742274648DFD-1.png', '1742274648er digram.png', '2025-03-18 05:10:48.953731');

-- --------------------------------------------------------

--
-- Table structure for table `objective_table`
--

CREATE TABLE `objective_table` (
  `id` int(20) NOT NULL,
  `heading` varchar(30) NOT NULL,
  `description` varchar(100) NOT NULL,
  `image` varchar(150) NOT NULL,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `objective_table`
--

INSERT INTO `objective_table` (`id`, `heading`, `description`, `image`, `created_At`) VALUES
(1, 'Medicine', 'For Medical Help donation section ', '1741357043icon-1.png', '2025-03-07 14:17:23.198875'),
(3, 'Skilled', 'For People Skilled Donation Section', '1741358152icon-4.png', '2025-03-07 14:35:52.685649'),
(4, 'Medicine Aid', 'For Medicine Donation Section', '1741358225icon-2.png', '2025-03-07 14:37:05.030042'),
(5, 'Donation', 'For Poor People Help Related ', '1741617411icon-3.png', '2025-03-10 14:36:51.086686');

-- --------------------------------------------------------

--
-- Table structure for table `slider_table`
--

CREATE TABLE `slider_table` (
  `id` int(20) NOT NULL,
  `Img_First` varchar(200) NOT NULL,
  `Img_Second` varchar(150) NOT NULL,
  `Img_Third` varchar(150) NOT NULL,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider_table`
--

INSERT INTO `slider_table` (`id`, `Img_First`, `Img_Second`, `Img_Third`, `created_At`) VALUES
(15, '1741354819image-123.webp', '1741354819hero4.jpeg', '1741354819hero5.jpg', '2025-03-07 13:40:19.317129');

-- --------------------------------------------------------

--
-- Table structure for table `user_reg`
--

CREATE TABLE `user_reg` (
  `id` int(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(80) NOT NULL,
  `password` varchar(20) NOT NULL,
  `c_password` varchar(20) NOT NULL,
  `image` varchar(500) NOT NULL,
  `roll_as` tinyint(4) NOT NULL DEFAULT 0,
  `created_At` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_reg`
--

INSERT INTO `user_reg` (`id`, `name`, `email`, `password`, `c_password`, `image`, `roll_as`, `created_At`) VALUES
(2, 'Rajan Kushwaha', 'rajan25kushwaha@gmail.com', '12345', '12345', '1741267336rubaitul-azad-N0gLp-w6zF4-unsplash.jpg', 1, '2025-03-06 13:52:25.184333'),
(4, 'Rajan Kushwaha', 'rajan@gmail.com', '12345', '12345', '1741270310rubaitul-azad-N0gLp-w6zF4-unsplash.jpg', 0, '2025-03-06 14:11:50.458067'),
(5, 'mebu@mailinator.com', 'rajan@gmail.com', '12345678', '12345678', '1758395903GxelWUAWgAArcpU-optimized.webp', 0, '2025-09-20 19:18:23.221409');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_data`
--
ALTER TABLE `contact_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donate_data`
--
ALTER TABLE `donate_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memberapply_data`
--
ALTER TABLE `memberapply_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `objective_table`
--
ALTER TABLE `objective_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider_table`
--
ALTER TABLE `slider_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_reg`
--
ALTER TABLE `user_reg`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_data`
--
ALTER TABLE `contact_data`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `donate_data`
--
ALTER TABLE `donate_data`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `memberapply_data`
--
ALTER TABLE `memberapply_data`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `objective_table`
--
ALTER TABLE `objective_table`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `slider_table`
--
ALTER TABLE `slider_table`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_reg`
--
ALTER TABLE `user_reg`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
