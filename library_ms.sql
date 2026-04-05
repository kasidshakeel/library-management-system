-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 05, 2026 at 11:00 AM
-- Server version: 8.4.7
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_ms`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Book_ID` int NOT NULL,
  `Title` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Author` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Publisher` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Quantity` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `Book_ID`, `Title`, `Author`, `Publisher`, `Quantity`) VALUES
(1, 3556, 'The Alchemist', 'Paulo Coelho', 'HarperCollins', 10),
(2, 5807, 'Atomic Habits', 'James Clear', 'Avery', 8),
(3, 8369, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Plata Publishing', 12),
(4, 5534, 'Think and Grow Rich', 'Napoleon Hill', 'Rupa Publications', 7),
(6, 7323, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 9),
(7, 4482, 'Deep Work', 'Cal Newport', 'Grand Central Publishing', 6),
(8, 8220, 'Start With Why', 'Simon Sinek', 'Portfolio', 4),
(9, 8766, 'Ikigai', 'Hector Garcia', 'Penguin Books', 11),
(10, 9169, 'The Psychology of Money', 'Morgan Housel', 'Harriman House', 10),
(11, 9548, 'Zero to One', 'Peter Thiel', 'Crown Business', 3),
(12, 1346, 'Sapiens', 'Yuval Noah Harari', 'Harper', 5);

-- --------------------------------------------------------

--
-- Table structure for table `borrow_records`
--

DROP TABLE IF EXISTS `borrow_records`;
CREATE TABLE IF NOT EXISTS `borrow_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Issue_ID` int NOT NULL,
  `Member` int NOT NULL,
  `Book` varchar(55) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Issue_Date` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `Return_Date` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Status` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrow_records`
--

INSERT INTO `borrow_records` (`id`, `Issue_ID`, `Member`, `Book`, `Issue_Date`, `Return_Date`, `Status`) VALUES
(1, 1886, 2611, 'The Alchemist', '2026-03-09', NULL, 1),
(2, 2475, 2611, 'Rich Dad Poor Dad', '2026-03-09', '2026-03-09 21:19:29', 0),
(3, 7022, 2611, 'Rich Dad Poor Dad', '2026-03-09', '2026-03-09 21:26:05', 0),
(4, 4389, 2611, 'Start With Why', '2026-03-09', NULL, 1),
(5, 1667, 1787, 'Think and Grow Rich', '2026-03-13', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
CREATE TABLE IF NOT EXISTS `members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Member_ID` int NOT NULL,
  `Name` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Email` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Phone` int DEFAULT NULL,
  `Password` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Membership_date` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `Member_ID`, `Name`, `Email`, `Phone`, `Password`, `Membership_date`) VALUES
(2, 5771, 'Admin', 'it@gmail.com', 1234567891, '$2y$10$ESsEuLLaQX.LqVVGv/ODSeP2G3EjJf9ILR3bASlpGQaNCbEt4gmRi', '2026-03-10'),
(3, 1787, 'User', 'ks@gmail.com', 1234567890, '$2y$10$Tq67vEC3Kjxoq6olW1opGuA7nrGicwob/z4Le8zUdg2On.QESc/Cy', '2026-03-10');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
