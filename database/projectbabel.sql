-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2024 at 08:38 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projectbabel`
--

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `author_id` int(11) NOT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(50) NOT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_name`, `isDeleted`, `created_at`, `updated_at`) VALUES
(1, 'Horror', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(2, 'Romance', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(3, 'Science-fiction', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(4, 'Comedy', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(5, 'Fantasy', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(6, 'Dystopian', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(7, 'Adventure', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(8, 'Mystery', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(9, 'Thriller', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(10, 'Historical Fiction', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(11, 'Magic', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(12, 'Graphic Novel', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(13, 'Novel', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(14, 'Children’s', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(15, 'Biography', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(16, 'Food & Drink', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(17, 'Art', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(18, 'Photography', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(19, 'Self-help', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(20, 'History', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(21, 'Essays', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(22, 'Guide', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(23, 'Religion', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(24, 'Family', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(25, 'Science ', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(26, 'Manga ', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(27, 'Adult', 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `phone_number` varchar(11) DEFAULT NULL,
  `user_img` varchar(255) DEFAULT 'guest-account.png',
  `user_background` varchar(255) DEFAULT 'Plain-Blue-Wallpapers.jpg',
  `user_note` varchar(500) DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `username`, `email`, `password`, `fullname`, `birthday`, `phone_number`, `user_img`, `user_background`, `user_note`, `isDeleted`, `created_at`, `updated_at`) VALUES
(1, 'customer1', 'customer1@gmail.com', '123456', 'Ligma', NULL, '1234567890', 'guest-account.png', 'Plain-Blue-Wallpapers.jpg', NULL, 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(2, 'customer2', 'customer2@gmail.com', '123456', 'Deez', NULL, '0987654321', 'guest-account.png', 'Plain-Blue-Wallpapers.jpg', NULL, 0, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(3, 'test', 'test@gmail.com', '123456', 'e', '0000-00-00', '1234567891', 'smol-uto.jpg', 'Plain-Blue-Wallpapers.jpg', '', 0, '2023-08-17 01:53:09', '2023-08-17 01:53:09');

-- --------------------------------------------------------

--
-- Table structure for table `customer_comments`
--

CREATE TABLE `customer_comments` (
  `comment_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `customer_comment` varchar(255) DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE `notice` (
  `notice_no` int(11) NOT NULL,
  `notice_type` tinyint(1) NOT NULL,
  `notice_detail` varchar(1000) DEFAULT NULL,
  `notice_status` tinyint(1) DEFAULT 1,
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `receiver_address` varchar(255) NOT NULL,
  `receiver_mail` varchar(255) NOT NULL,
  `receiver_phone` varchar(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `receiver_name`, `receiver_address`, `receiver_mail`, `receiver_phone`, `total`, `customer_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'bin', 'Hanoi', 'customer1@gmail.com', '3555123456', '17.50', 3, NULL, 4, '2023-08-17 01:57:20', '2023-08-17 01:57:20'),
(2, 'bin', 'Hanoi', 'customer1@gmail.com', '3555123456', '70.00', 3, NULL, 5, '2023-08-17 01:59:17', '2023-08-17 01:59:17'),
(3, 'bin', 'Hanoi', 'customer1@gmail.com', '3555123456', '14.00', 3, NULL, 1, '2023-08-17 01:59:49', '2023-08-17 01:59:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `order_id` int(11) NOT NULL,
  `prd_id` int(11) NOT NULL,
  `order_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`order_id`, `prd_id`, `order_price`, `quantity`) VALUES
(1, 8, '14.00', 1),
(1, 9, '3.50', 1),
(2, 3, '14.00', 5),
(3, 7, '14.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `prd_author`
--

CREATE TABLE `prd_author` (
  `author_id` int(11) NOT NULL,
  `prd_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prd_cat`
--

CREATE TABLE `prd_cat` (
  `prd_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prd_cat`
--

INSERT INTO `prd_cat` (`prd_id`, `cat_id`) VALUES
(1, 4),
(1, 12),
(1, 14),
(1, 24),
(2, 4),
(2, 12),
(2, 14),
(2, 24),
(3, 4),
(3, 12),
(3, 14),
(3, 24),
(4, 4),
(4, 12),
(4, 14),
(4, 24),
(5, 4),
(5, 12),
(5, 14),
(5, 24),
(6, 4),
(6, 12),
(6, 14),
(6, 24),
(7, 4),
(7, 12),
(7, 14),
(7, 24),
(8, 4),
(8, 12),
(8, 14),
(8, 24),
(9, 2),
(9, 4),
(9, 5),
(9, 7),
(9, 8),
(9, 11),
(9, 14),
(9, 26),
(10, 2),
(10, 4),
(10, 5),
(10, 7),
(10, 8),
(10, 11),
(10, 14),
(10, 26),
(11, 2),
(11, 4),
(11, 5),
(11, 7),
(11, 8),
(11, 11),
(11, 26);

-- --------------------------------------------------------

--
-- Table structure for table `prd_com`
--

CREATE TABLE `prd_com` (
  `prd_id` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prd_images`
--

CREATE TABLE `prd_images` (
  `img_id` int(11) NOT NULL,
  `img_name` varchar(255) DEFAULT NULL,
  `prd_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prd_images`
--

INSERT INTO `prd_images` (`img_id`, `img_name`, `prd_id`, `created_at`, `updated_at`) VALUES
(1, 'doawk1p3.jpg', 1, '2023-08-16 16:04:46', '2023-08-16 16:04:46'),
(2, 'doawk1p2.jpg', 1, '2023-08-16 16:04:46', '2023-08-16 16:04:46'),
(3, 'doawk1.jpg', 1, '2023-08-16 16:04:46', '2023-08-16 16:04:46'),
(4, 'doawk2p3.jpg', 2, '2023-08-16 16:05:48', '2023-08-16 16:05:48'),
(5, 'doawk2p2.jpg', 2, '2023-08-16 16:05:48', '2023-08-16 16:05:48'),
(6, 'doawk2p1.jpg', 2, '2023-08-16 16:05:48', '2023-08-16 16:05:48'),
(7, 'doawk2.jpg', 2, '2023-08-16 16:05:48', '2023-08-16 16:05:48'),
(8, 'doawk3p3.jpg', 3, '2023-08-16 16:06:35', '2023-08-16 16:06:35'),
(9, 'doawk3p2.jpg', 3, '2023-08-16 16:06:35', '2023-08-16 16:06:35'),
(10, 'doawk3p1.jpg', 3, '2023-08-16 16:06:35', '2023-08-16 16:06:35'),
(11, 'doawk3.jpg', 3, '2023-08-16 16:06:35', '2023-08-16 16:06:35'),
(12, 'doawk4p4.jpg', 4, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(13, 'doawk4p3.jpg', 4, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(14, 'doawk4p2.jpg', 4, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(15, 'doawk4p1.jpg', 4, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(16, 'doawk4.jpg', 4, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(17, 'doawk5p3.jpg', 5, '2023-08-16 16:08:26', '2023-08-16 16:08:26'),
(18, 'doawk5p2.jpg', 5, '2023-08-16 16:08:26', '2023-08-16 16:08:26'),
(19, 'doawk5p1.jpg', 5, '2023-08-16 16:08:26', '2023-08-16 16:08:26'),
(20, 'doawk6p3.jpg', 6, '2023-08-16 16:09:28', '2023-08-16 16:09:28'),
(21, 'doawk6p2.jpg', 6, '2023-08-16 16:09:28', '2023-08-16 16:09:28'),
(22, 'doawk6p1.jpg', 6, '2023-08-16 16:09:28', '2023-08-16 16:09:28'),
(23, 'doawk7p3.jpg', 7, '2023-08-16 16:10:16', '2023-08-16 16:10:16'),
(24, 'doawk7p2.jpg', 7, '2023-08-16 16:10:16', '2023-08-16 16:10:16'),
(25, 'doawk7p1.jpg', 7, '2023-08-16 16:10:16', '2023-08-16 16:10:16'),
(26, 'doawk8p3.jpg', 8, '2023-08-16 16:11:09', '2023-08-16 16:11:09'),
(27, 'doawk8p2.jpg', 8, '2023-08-16 16:11:09', '2023-08-16 16:11:09'),
(28, 'doawk8p1.jpg', 8, '2023-08-16 16:11:09', '2023-08-16 16:11:09'),
(29, 'pandora-heart-p5.jpg', 9, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(30, 'pandora-heart-p4.jpg', 9, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(31, 'pandora-heart-p3.jpg', 9, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(32, 'pandora-heart-p2.jpg', 9, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(33, 'pandora-heart-p1.jpg', 9, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(34, 'pandora-heart-vol2-3.jpg', 10, '2023-08-16 16:14:18', '2023-08-16 16:14:18'),
(35, 'pandora-heart-vol2-2.jpg', 10, '2023-08-16 16:14:18', '2023-08-16 16:14:18'),
(36, 'pandora-heart-vol2-1.jpg', 10, '2023-08-16 16:14:18', '2023-08-16 16:14:18'),
(37, 'pandora-heart-vol3-3.jpg', 11, '2023-08-16 16:15:06', '2023-08-16 16:15:06'),
(38, 'pandora-heart-vol3-2.jpg', 11, '2023-08-16 16:15:06', '2023-08-16 16:15:06'),
(39, 'pandora-heart-vol3-1.jpg', 11, '2023-08-16 16:15:06', '2023-08-16 16:15:06');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `prd_id` int(11) NOT NULL,
  `prd_name` varchar(255) NOT NULL,
  `prd_price` decimal(10,2) NOT NULL,
  `prd_quantity` int(11) DEFAULT NULL,
  `prd_featured` tinyint(1) DEFAULT 0,
  `sales` decimal(5,2) DEFAULT 0.00,
  `prd_description` varchar(10000) DEFAULT NULL,
  `likes` int(11) DEFAULT 0,
  `dislikes` int(11) DEFAULT 0,
  `pages` int(11) DEFAULT NULL,
  `cover_size` varchar(50) DEFAULT NULL,
  `language` varchar(50) DEFAULT 'English',
  `isDeleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`prd_id`, `prd_name`, `prd_price`, `prd_quantity`, `prd_featured`, `sales`, `prd_description`, `likes`, `dislikes`, `pages`, `cover_size`, `language`, `isDeleted`, `created_at`, `updated_at`) VALUES
(1, 'Diary of a Wimpy Kid (Diary of a Wimpy Kid, Book 1)', '14.00', 10, 0, '10.00', 'Boys don’t keep diaries—or do they?\r\n\r\nThe launch of an exciting and innovatively illustrated new series narrated by an unforgettable kid every family can relate to\r\n\r\nIt’s a new school year, and Greg Heffley finds himself thrust into middle school, where undersized weaklings share the hallways with kids who are taller, meaner, and already shaving. The hazards of growing up before you’re ready are uniquely revealed through words and drawings as Greg records them in his diary.\r\n\r\nIn book one of this debut series, Greg is happy to have Rowley, his sidekick, along for the ride. But when Rowley’s star starts to rise, Greg tries to use his best friend’s newfound popularity to his own advantage, kicking off a chain of events that will test their friendship in hilarious fashion.\r\n\r\nAuthor/illustrator Jeff Kinney recalls the growing pains of school life and introduces a new kind of hero who epitomizes the challenges of being a kid. As Greg says in his diary, “Just don’t expect me to be all ‘Dear Diary’ this and ‘Dear Diary’ that.†? Luckily for us, what Greg Heffley says he won’t do and what he actually does are two very different things.\r\n\r\nSince its launch in May 2004 on Funbrain.com, the Web version of Diary of a Wimpy Kid has been viewed by 20 million unique online readers. This year, it is averaging 70,000 readers a day. F&P level: T', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:04:46', '2023-08-16 16:04:46'),
(2, 'Rodrick Rules (Diary of a Wimpy Kid, Book 2)', '14.00', 10, 0, '10.00', 'The highly anticipated sequel to the #1 NEW YORK TIMES bestselling book!\r\n\r\nSecrets have a way of getting out, especially when a diary is involved.\r\n\r\nWhatever you do, don’t ask Greg Heffley how he spent his summer vacation, because he definitely doesn’t want to talk about it.\r\n\r\nAs Greg enters the new school year, he’s eager to put the past three months behind him . . . and one event in particular.\r\n\r\nUnfortunately for Greg, his older brother, Rodrick, knows all about the incident Greg wants to keep under wraps. But secrets have a way of getting out . . . especially when a diary is involved.\r\n\r\nDiary of a Wimpy Kid: Rodrick Rules chronicles Greg’s attempts to navigate the hazards of middle school, impress the girls, steer clear of the school talent show, and most important, keep his secret safe. F&P level: T', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:05:48', '2023-08-16 16:05:48'),
(3, 'The Last Straw (Diary of a Wimpy Kid, Book 3)', '14.00', 10, 0, '0.00', 'The highly anticipated third book in the critically acclaimed and bestselling series takes the art of being wimpy to a whole new level.\r\nLet’s face it: Greg Heffley will never change his wimpy ways. Somebody just needs to explain that to Greg’s father. You see, Frank Heffley actually thinks he can get his son to toughen up, and he enlists Greg in organized sports and other “manly†? endeavors. Of course, Greg is able to easily sidestep his father’s efforts to change him. But when Greg’s dad threatens to send him to military academy, Greg realizes he has to shape up . . . or get shipped out.\r\nGreg and his family and friends, who make the Diary of a Wimpy Kid books a must-read for middle school readers, are back and at their best in this hilarious new installment of the series, which is sure to please current fans while attracting new ones.\r\nPublishers Weekly-1/19/2009:\r\nThe third book in this genre-busting series is certain to enlarge Kinney’s presence on the bestseller lists, where the previous titles have taken up residence for the past two years. Kinney’s spot-on humor and winning formula of deadpan text set against cartoons are back in full force. This time, Greg starts off on New Year’s Day (he resolves to “help other people improve,†? telling his mother, “I think you should work on chewing your potato chips more quietly†?) and ends with summer vacation. As he fends off his father’s attempts to make him more of a man (the threat of military school looms), Greg’s hapless adventures include handing out anonymous valentines expressing his true feelings (“Dear James, You smell†?), attempting to impress his classmate Holly and single-handedly wrecking his soccer team’s perfect season. Kinney allows himself some insider humor as well, with Greg noting the “racket†? children’s book authors have going. “All you have to do is make up a character with a snappy name, and then make sure the character learns a lesson at the end of the book.†? Greg, self-centered as ever, may be the exception proving that rule. Ages 8†“12. (Jan.) F&P level: T', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:06:35', '2023-08-16 16:06:35'),
(4, 'Dog Days (Diary of a Wimpy Kid, Book 4)', '14.00', 10, 0, '50.00', 'It’s summer vacation, the weather’s great, and all the kids are having fun outside. So where’s Greg Heffley? Inside his house, playing video games with the shades drawn.\r\n\r\nGreg, a self-confessed “indoor person,” is living out his ultimate summer fantasy: no responsibilities and no rules. But Greg’s mom has a different vision for an ideal summer . . . one packed with outdoor activities and “family togetherness.”\r\n\r\nWhose vision will win out? Or will a new addition to the Heffley family change everything?\r\n\r\nF&P level: T', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:07:28', '2023-08-16 16:07:28'),
(5, 'The Ugly Truth (Diary of a Wimpy Kid, Book 5)', '14.00', 10, 0, '30.00', '\r\nGreg Heffley has always been in a hurry to grow up. But is getting older really all it’s cracked up to be?\r\n\r\n\r\nGreg suddenly finds himself dealing with the pressures of boy-girl parties, increased responsibilities, and even the awkward changes that come with getting older—all without his best friend, Rowley, at his side. Can Greg make it through on his own? Or will he have to face the “ugly truth”?', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:08:26', '2023-08-16 16:08:26'),
(6, 'Cabin Fever (Diary of a Wimpy Kid, Book 6)', '14.00', 10, 0, '10.00', 'Greg Heffley is in big trouble. School property has been damaged, and Greg is the prime suspect. But the crazy thing is, he’s innocent. Or at least sort of.\r\nThe authorities are closing in, but when a surprise blizzard hits, the Heffley family is trapped indoors. Greg knows that when the snow melts he’s going to have to face the music, but could any punishment be worse than being stuck inside with your family for the holidays?', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:09:28', '2023-08-16 16:09:28'),
(7, 'The Third Wheel (Diary of a Wimpy Kid, Book 7)', '14.00', 10, 0, '0.00', 'Greg Heffley is not willing to be the odd man out.\r\n\r\nA dance at Greg\'s middle school has everyone scrambling to find a partner, and Greg is determined not to be left by the wayside. So he concocts a desperate plan to find someone—anyone!—to go with on the big night.\r\n\r\nBut Greg\'s schemes go hilariously awry, and his only option is to attend the dance with his best friend, Rowley Jefferson, and a female classmate as a \"group of friends.\" But the night is long, and anything can happen along the way. Who will arrive at the dance triumphantly, and who will end up being the third wheel?', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:10:16', '2023-08-16 16:10:16'),
(8, 'Hard Luck (Diary of a Wimpy Kid, Book 8)', '14.00', 10, 0, '0.00', 'Greg Heffley\'s on a losing streak. His best friend, Rowley Jefferson, has ditched him, and finding new friends in middle school is proving to be a tough task. To change his fortunes, Greg decides to take a leap of faith and turn his decisions over to chance. Will a roll of the dice turn things around, or is Greg\'s life destined to be just another hard-luck story?', 0, 0, 224, NULL, 'English', 0, '2023-08-16 16:11:09', '2023-08-16 16:11:09'),
(9, 'PandoraHearts Vol. 1 (Pandora Hearts)', '7.00', 10, 0, '50.00', 'The air of celebration surrounding fifteen-year-old Oz Vessalius\'s coming-of-age ceremony quickly turns to horror when he is condemned for a sin about which he knows nothing. He is thrown into an eternal, inescapable prison known as the Abyss from which there is no escape. There, he meets a young girl named Alice, who is not what she seems. Now that the relentless cogs of fate have begun to turn, do they lead only to crushing despair for Oz, or is there some shred of hope for him to grasp on to?', 0, 0, 188, NULL, 'English', 0, '2023-08-16 16:13:09', '2023-08-16 16:13:09'),
(10, 'PandoraHearts Vol. 2 (Pandora Hearts)', '7.00', 10, 0, '20.00', 'The answer you seek lies within them.Oz Vessalius may have survived his stint in the Abyss, but he is no closer to discovering the truth behind the \"sin\" for which he was condemned. On the advice of a mysterious man who appeared to him when Alice regained the first of her memories, Oz, along with Alice and Pandora\'s Raven, embarks on a mission to investigate the site of his disastrous coming-of-age ceremony in search of answers. However, what begins as a simple investigation becomes the revelation of a harsher reality, which comes swooping down on Oz as the hands of the clock continue ticking away mercilessly...', 0, 0, 188, NULL, 'English', 0, '2023-08-16 16:14:18', '2023-08-16 16:14:18'),
(11, 'PandoraHearts Vol. 3 (Pandora Hearts)', '7.00', 10, 0, '20.00', 'Having returned from the infernal Abyss only to find his whole world changed, young \"sinner\" Oz Vessalius embarks on an attempt at normalcy after being reunited with his best friend and valet, Gilbert, whom he had presumed dead. But during a trip into town with Gil and Alice, an unexpected encounter leads Oz down memory lane...For Oz, however, the path is one covered with the most menacing of thorns. And lying in wait to assail him there...The baleful eye of his father and the echoes of cursed words Oz would much rather forget...', 0, 0, 188, NULL, 'English', 0, '2023-08-16 16:15:06', '2023-08-16 16:15:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `user_img` varchar(255) DEFAULT NULL,
  `user_note` varchar(500) DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  `level` tinyint(1) DEFAULT 2,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `fullname`, `birthday`, `user_img`, `user_note`, `isDeleted`, `level`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'AdminOfBabel@gmail.com', '123456', 'Admin', '0000-00-00', 'tenshi.jpg', '', 0, 2, '2023-08-16 16:03:01', '2023-08-16 16:03:01'),
(2, 'Admin2', 'Admin2OfBabel@gmail.com', '123456', 'Thanh Binh', NULL, NULL, NULL, 0, 2, '2023-08-16 16:03:01', '2023-08-16 16:03:01');

-- --------------------------------------------------------

--
-- Table structure for table `wish_list`
--

CREATE TABLE `wish_list` (
  `customer_id` int(11) NOT NULL,
  `prd_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wish_list`
--

INSERT INTO `wish_list` (`customer_id`, `prd_id`) VALUES
(3, 8),
(3, 9),
(3, 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`author_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_comments`
--
ALTER TABLE `customer_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `notice`
--
ALTER TABLE `notice`
  ADD PRIMARY KEY (`notice_no`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`order_id`,`prd_id`),
  ADD KEY `prd_id` (`prd_id`);

--
-- Indexes for table `prd_author`
--
ALTER TABLE `prd_author`
  ADD PRIMARY KEY (`author_id`,`prd_id`),
  ADD KEY `prd_id` (`prd_id`);

--
-- Indexes for table `prd_cat`
--
ALTER TABLE `prd_cat`
  ADD PRIMARY KEY (`prd_id`,`cat_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `prd_com`
--
ALTER TABLE `prd_com`
  ADD PRIMARY KEY (`prd_id`,`comment_id`),
  ADD KEY `comment_id` (`comment_id`);

--
-- Indexes for table `prd_images`
--
ALTER TABLE `prd_images`
  ADD PRIMARY KEY (`img_id`),
  ADD KEY `prd_id` (`prd_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`prd_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wish_list`
--
ALTER TABLE `wish_list`
  ADD PRIMARY KEY (`customer_id`,`prd_id`),
  ADD KEY `prd_id` (`prd_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_comments`
--
ALTER TABLE `customer_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `notice_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `prd_images`
--
ALTER TABLE `prd_images`
  MODIFY `img_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `prd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_comments`
--
ALTER TABLE `customer_comments`
  ADD CONSTRAINT `customer_comments_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`);

--
-- Constraints for table `prd_author`
--
ALTER TABLE `prd_author`
  ADD CONSTRAINT `prd_author_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `author` (`author_id`),
  ADD CONSTRAINT `prd_author_ibfk_2` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`);

--
-- Constraints for table `prd_cat`
--
ALTER TABLE `prd_cat`
  ADD CONSTRAINT `prd_cat_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `categories` (`cat_id`),
  ADD CONSTRAINT `prd_cat_ibfk_2` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`);

--
-- Constraints for table `prd_com`
--
ALTER TABLE `prd_com`
  ADD CONSTRAINT `prd_com_ibfk_1` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`),
  ADD CONSTRAINT `prd_com_ibfk_2` FOREIGN KEY (`comment_id`) REFERENCES `customer_comments` (`comment_id`);

--
-- Constraints for table `prd_images`
--
ALTER TABLE `prd_images`
  ADD CONSTRAINT `prd_images_ibfk_1` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`);

--
-- Constraints for table `wish_list`
--
ALTER TABLE `wish_list`
  ADD CONSTRAINT `wish_list_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `wish_list_ibfk_2` FOREIGN KEY (`prd_id`) REFERENCES `products` (`prd_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
