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
(1, 'Animal Farm', 'George Orwell', 'Why is this book banned in so many country? Because not everybody is fond of having attitude against the government. Especially if they are the one who is materialistic and treats their citizens like animals.', 'Animal Farm follows the mistreated, anthropomorphized farm animals of Manor Farm as they rebel against their human master and endeavor to create a utopian society. However, the rebellion is hijacked and betrayed, and under the dictatorship of the pigs, the farm ends up in a dystopian state nearly identical to what it had been before.'),
(2, '1984', 'George Orwell', '1984 is not just any year. It was a significant order from the authority you unknowingly accept. Many chose to die with their cowardice unquestioned.', 'The year is believed to be 1984, but this is uncertain. Much of the world is in perpetual war. Great Britain, now known as Airstrip One, has become a province of the totalitarian superstate Oceania, which is led by Big Brother, a dictatorial leader supported by an intense cult of personality manufactured by the Party\&#39;s Thought Police. The Party engages in omnipresent government surveillance and, through the Ministry of Truth, historical negationism and constant propaganda to persecute individuality and independent thinking.'),
(3, 'Valperga', 'Mary Shelley', 'Would you have a cause and die for it? Because if you live long enough, a woman would die for her cause and become more noble than you.', 'Valperga is a historical novel which relates the adventures of the early fourteenth-century despot Castruccio Castracani, a real historical figure who became the lord of Lucca and conquered Florence. In the novel, his armies threaten the fictional fortress of Valperga, governed by Countess Euthanasia, the woman he loves. He forces her to choose between her feelings for him and political liberty. She chooses the latter and sails off to her death.'),
(4, 'Web of the City', 'Harlan Ellison', 'If your life has been corrupted for so long, starting again and staying alive become more and more mutually exclusive. The author, however, dared to live a slice of that exclusivity to bring about this novel.', 'In 1954, Harlan Ellison – inspired by the juvenile delinquency-themed novels of Hal Ellson – decided to research and write a novel about the teenage street gangs of Brooklyn. Before writing the novel, Ellison became a member of the Brooklyn gang The Barons under an assumed name. The gang\&#39;s territory was in Red Hook, considered to be one of the most dangerous neighborhoods in Brooklyn. He acted as \&quot;war counselor\&quot; for the gang for ten weeks before leaving.'),
(5, 'Dangerous Visions', 'Harlan Ellison', '&quot;You should buy this book immediately&quot;, Algis Budrys wrote, &quot;because this is a book that knows perfectly well that you are seething inside&quot;. He especially praised &quot;Sex and/or Mr. Morrison&quot;.', 'Dangerous Visions is an anthology of science fiction short stories edited by American writer Harlan Ellison and illustrated by Leo and Diane Dillon. It was published in 1967 and contained 33 stories, none of which had been previously published. A path-breaking collection, Dangerous Visions helped define the New Wave science fiction movement, particularly in its depiction of sex in science fiction.'),
(6, 'Revenge of the Sith', 'Matthew Stover', 'Should a hero fear the dark? Should he fear it so much he refuse to embrace it? Even in the name of love, his greatest virtue.', 'Star Wars: Revenge of the Sith is a novelization of the film of the same name. It takes place in the final year of the Clone Wars.  The Supreme Chancellor of the Galactic Republic reveals his true nature as a Sith Lord as he unveils a plot to rule the galaxy by transforming the Republic into a Galactic Empire. The Jedi war hero, Anakin Skywalker, is seduced by the dark side of the Force to become Darth Sidious&#39;s new apprentice - Darth Vader. The Jedi are all but eliminated with Obi-Wan Kenobi and Jedi Master Yoda surviving the event and being forced to go into hiding.'),
(7, 'Watership Down', 'Richard Adams', 'The amount of people who believe nature is gentle is astonishing. If this is what you believe, this novel will slap on your face. For even as a being as a rabbit, existence equals battle.', 'Set in Hampshire in southern England, the story features a small group of rabbits. Although they live in their natural wild environment, with burrows, they are anthropomorphised, possessing their own culture, language, proverbs, poetry, and mythology. Evoking epic themes, the novel follows the rabbits as they escape the destruction of their warren and seek a place to establish a new home (the hill of Watership Down), encountering perils and temptations along the way.'),
(8, 'The Wolves of Paris', 'Daniel P. Mannix', 'Follow a heroic animal\&#39;s quest for vengeance against all odds. What could be the odds? That would be the odds who can read and reject.', 'With France split among the English, the Burgundians, and the forces of the weak Charles VII, a wolf-dog rises to ensure the existence of his pack by any means necessary . . .  Courtaud begins his life as the possession of a count until an attack on the castle leaves him to fend for himself. To survive, the huge, russet-colored beast ingratiates himself into a pack of wolves he will soon lead, with his mate, Silver, at his side. Without the wild wolf’s innate fear of man—and driven to starvation by vicious winters—Courtaud turns his pack to hunting livestock on its way to Paris.'),
(9, 'The Chrysalids', 'John Wyndham', '&quot;Then God created woman, also, and in the same image, but with these differences, according to her nature: her voice should be of a higher pitch than a man&#39;s: she should grow no beard: she should have two breasts...&quot;', 'The inhabitants of post-apocalypse Labrador have vague knowledge of the &quot;Old People&quot;, a technologically advanced civilization they believe was destroyed when God sent &quot;Tribulation&quot; to the world to punish their forebears&#39; sins. The inhabitants practise a form of fundamentalist Christianity; they believe that to follow God&#39;s word and prevent another Tribulation, they must preserve absolute normality among the surviving humans, plants and animals, and therefore practise eugenics. Humans with even minor mutations are considered blasphemies and either killed or sterilized and banished to the Fringes, a lawless and untamed area rife with animal and plant mutations, and suggested to be contaminated with radiation.'),
(10, 'The Wave', 'Todd Strasser', '&quot;I went to the chalk board and wrote in big letters “STRENGTH THROUGH DISCIPLINE.” Below this I wrote a second law, “STRENGTH THROUGH COMMUNITY.”&quot;', 'The Wave is a 1981 young adult novel by Todd Strasser under the pen name Morton Rhue (though it has been reprinted under Todd Strasser&#39;s real name). It is a novelization of a teleplay by Johnny Dawkins for the movie The Wave, a fictionalized account of the &quot;Third Wave&quot; teaching experiment by Ron Jones that took place in an Ellwood P. Cubberley High School history class in Palo Alto, California. The novel by Strasser won the 1981 Massachusetts Book Award for Children&#39;s Young Adult literature.');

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
(118, 3, '3.jpg', 1051),
(119, 3, '3_cscale,w_1051.jpg', 1051),
(120, 3, '3_cscale,w_300.jpg', 300),
(121, 3, '3_cscale,w_519.jpg', 519),
(122, 3, '3_cscale,w_700.jpg', 700),
(123, 3, '3_cscale,w_871.jpg', 871),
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
(126, 6, '6.jpg', 310);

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
