-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2026 at 06:55 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


DROP DATABASE IF EXISTS `bookstore`;
CREATE DATABASE `bookstore`;
--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE IF NOT EXISTS `books` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `desc` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `synopsis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `desc`, `synopsis`) VALUES
(1, 'Animal Farm', 'George Orwell', '', ''),
(2, '1984', 'George Orwell', '', ''),
(3, 'The Decay of the Angel', 'Yukio Mishima', '', ''),
(4, 'Web of the City', 'Harlan Ellison', '', ''),
(5, 'Dangerous Visions', 'Harlan Ellison', '', ''),
(6, 'Revenge of the Sith', 'Matthew Stover', '', ''),
(7, 'Watership Down', 'Richard Adams', '', ''),
(8, 'The Wolves of Paris', 'Daniel P. Mannix', '', ''),
(9, 'The Chrysalids', 'John Wyndham', '', ''),
(10, 'The Wave', 'Todd Strasser', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `books_genres`
--

CREATE TABLE IF NOT EXISTS `books_genres` (
  `book_id` int UNSIGNED NOT NULL,
  `genre_id` int UNSIGNED NOT NULL,
  KEY `book_id` (`book_id`),
  KEY `genre_id` (`genre_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books_genres`
--

INSERT INTO `books_genres` (`book_id`, `genre_id`) VALUES
(1, 3),
(2, 1),
(2, 3),
(3, 2),
(4, 5),
(4, 7),
(5, 1),
(7, 5),
(7, 6),
(8, 5),
(8, 6),
(9, 3),
(10, 6);

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE IF NOT EXISTS `genres` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Science Fiction'),
(2, 'Historical'),
(3, 'Dystopian'),
(4, 'Autobiographical'),
(5, 'Adventure'),
(6, 'Young Adult'),
(7, 'Adult');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE IF NOT EXISTS `images` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` int UNSIGNED DEFAULT NULL,

-- The source column of the can be either a file name within the images folder or the actual web URL  
  `source` varchar(2083) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `resolution` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `book_id`, `source`, `resolution`) VALUES
(59, 1, '1.jpg', 838),
(60, 10, '10.jpg', 627),
(61, 10, '10_cscale,w_300.jpg', 300),
(62, 10, '10_cscale,w_440.jpg', 440),
(63, 10, '10_cscale,w_539.jpg', 539),
(64, 10, '10_cscale,w_627.jpg', 627),
(65, 1, '1_cscale,w_300.jpg', 300),
(66, 1, '1_cscale,w_453.jpg', 453),
(67, 1, '1_cscale,w_590.jpg', 590),
(68, 1, '1_cscale,w_838.jpg', 838),
(69, 2, '2.jpg', 1000),
(70, 2, '2_cscale,w_1000.jpg', 1000),
(71, 2, '2_cscale,w_300.jpg', 300),
(72, 2, '2_cscale,w_515.jpg', 515),
(73, 2, '2_cscale,w_698.jpg', 698),
(74, 2, '2_cscale,w_849.jpg', 849),
(75, 3, '3.jpg', 973),
(76, 3, '3_cscale,w_300.jpg', 300),
(77, 3, '3_cscale,w_531.jpg', 531),
(78, 3, '3_cscale,w_698.jpg', 698),
(79, 3, '3_cscale,w_836.jpg', 836),
(80, 3, '3_cscale,w_973.jpg', 973),
(81, 4, '4.jpg', 313),
(82, 5, '5.jpg', 999),
(83, 5, '5_cscale,w_300.jpg', 300),
(84, 5, '5_cscale,w_485.jpg', 485),
(85, 5, '5_cscale,w_635.jpg', 635),
(86, 5, '5_cscale,w_789.jpg', 789),
(87, 5, '5_cscale,w_999.jpg', 999),
(89, 7, '7.jpg', 984),
(90, 7, '7_cscale,w_300.jpg', 300),
(91, 7, '7_cscale,w_498.jpg', 498),
(92, 7, '7_cscale,w_678.jpg', 678),
(93, 7, '7_cscale,w_831.jpg', 831),
(94, 7, '7_cscale,w_984.jpg', 984),
(95, 8, '8.jpg', 984),
(96, 8, '8_cscale,w_300.jpg', 300),
(97, 8, '8_cscale,w_475.jpg', 475),
(98, 8, '8_cscale,w_623.jpg', 623),
(99, 8, '8_cscale,w_769.jpg', 769),
(100, 8, '8_cscale,w_984.jpg', 984),
(101, 9, '9.jpg', 938),
(102, 9, '9_cscale,w_300.jpg', 300),
(103, 9, '9_cscale,w_508.jpg', 508),
(104, 9, '9_cscale,w_609.jpg', 609),
(105, 9, '9_cscale,w_694.jpg', 694),
(106, 9, '9_cscale,w_938.jpg', 938),
(110, 6, '6.jpg', 310);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books` ADD FULLTEXT KEY `title` (`title`,`author`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books_genres`
--
ALTER TABLE `books_genres`
  ADD CONSTRAINT `books_genres_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `books_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`);

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
