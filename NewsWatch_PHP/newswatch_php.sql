-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 11:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `newswatch_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(1, 'vaish', 'vaish@gmail.com', '$2y$10$wB6Qz0u5lH4lZMIEFo1qu.G9lLw8GGcfVMudNT8gtr/wGbPeF72Di'),
(2, 'user1', 'user1@gmail.com', '$2y$10$LkyyRlWPSf.N/aB5tMB3N.8d6b/MgryYggazlbDLsij0YxXNLR6te'),
(3, 'user2', 'user2@gmail.com', '$2y$10$9uYarCS9/8iFT1xrDEvE4.idbfHqiBtMYLQF8YJoIoWMZ0Md0xmsu'),
(4, 'user2', 'user2@gmail.com', '$2y$10$X9DQ..R0mK5PnKGw6ntrqOjeM1sZcr0komgrR59kSo/fYwq2CGpbm'),
(5, 'user3', 'user3@gmail.com', '$2y$10$5forqgdm1POfPVdsYcUXZe/CyQjdP2xXLpyYWEFsXDFQOd1e1tihC'),
(6, 'user4', 'user4@gmail.com', '$2y$10$vVHLV9ELUNIk16WUvcemBOaFKKqtixuGSebJ5fZ96IG24DuM8rHDW');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `category`, `image`, `content`, `created_at`) VALUES
(2, 'Health Tips for Better Life', 'Health', NULL, 'Simple healthy habits can improve your health and overall well-being.', '2026-12-11 06:50:04'),
(3, 'Sports Update 2026', 'Sports', NULL, 'Latest sports results, highlights and upcoming matches from around the world.', '2026-12-11 06:50:04'),
(5, 'AI Technology Update', 'Technology', NULL, 'Artificial intelligence is changing the world through new innovations.', '2026-12-11 09:59:08'),
(6, 'Launches New Space Mission', 'Science', NULL, 'India has announced a new space mission to explore advanced technologies and strengthen its space research capabilities.', '2026-12-11 10:01:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
