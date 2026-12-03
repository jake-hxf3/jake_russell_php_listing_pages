SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP DATABASE IF EXISTS `bookstore`;
CREATE DATABASE `bookstore`;

CREATE TABLE IF NOT EXISTS `bookstore`.`books` (
  `id` integer UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(70) COLLATE utf8mb4_general_ci NOT NULL,
  `desc` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `synopsis` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `bookstore`.`images` (
  `id` integer UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `book_id` integer UNSIGNED,
  `image_url` varchar(2083) COLLATE utf8mb4_general_ci NOT NULL,
  `resolution` integer NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `bookstore`.`genres` (
  `id` integer UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `bookstore`.`books_genres` (
  `book_id` integer UNSIGNED NOT NULL,
  `genre_id` integer UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `bookstore`.`images` ADD FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

ALTER TABLE `bookstore`.`books_genres` ADD FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

ALTER TABLE `bookstore`.`books_genres` ADD FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`);