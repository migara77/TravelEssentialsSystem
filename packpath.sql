-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 15, 2025 at 06:02 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `packpath`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `option_id` int NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `travel_date` date NOT NULL,
  `number_of_people` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `special_requirements` text,
  `status` varchar(50) DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL,
  `card_number` varchar(16) DEFAULT NULL,
  `card_expiry` varchar(7) DEFAULT NULL,
  `card_cvv` varchar(3) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `package_id` (`package_id`),
  KEY `option_id` (`option_id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `package_id`, `option_id`, `first_name`, `last_name`, `email`, `phone`, `travel_date`, `number_of_people`, `total_price`, `special_requirements`, `status`, `payment_method`, `card_number`, `card_expiry`, `card_cvv`, `created_at`) VALUES
(1, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-05', 2, 144000.00, 'hu', 'pending', 'credit_card', '1234567812345678', '2025-12', '556', '2025-02-03 07:29:45'),
(2, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-05', 2, 144000.00, 'NO', 'pending', 'credit_card', '1234567812345678', '2025-12', '556', '2025-02-03 07:30:04'),
(3, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-10', 2, 144000.00, 'HI', 'pending', 'credit_card', '1234567812345678', '2025-12', '678', '2025-02-03 07:30:40'),
(4, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-13', 2, 144000.00, 'hu', 'pending', 'credit_card', '1234567812345678', '2025-12', '678', '2025-02-03 07:34:18'),
(5, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-13', 2, 144000.00, 'hu', 'pending', 'credit_card', '1234567812345678', '2025-12', '678', '2025-02-03 07:36:10'),
(6, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-13', 2, 144000.00, 'hu', 'pending', 'credit_card', '1234567812345678', '2025-12', '678', '2025-02-03 07:36:10'),
(7, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-14', 2, 144000.00, 'hu', 'pending', 'credit_card', '3345677789019123', '2025-08', '232', '2025-02-03 07:39:40'),
(8, 1, 1, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-09', 1, 72000.00, 'Hi', 'pending', 'credit_card', '1234567812345678', '2025-10', '567', '2025-02-07 08:49:54'),
(9, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'pending', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 13:55:38'),
(10, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'pending', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 13:58:29'),
(11, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'successfull', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 14:00:19'),
(12, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'successfull', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 14:06:09'),
(13, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'pending', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 14:08:42'),
(14, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'pending', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 14:09:06'),
(15, 2, 5, 'Deeshani ', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-20', 2, 256000.00, 'no', 'pending', 'credit_card', '1234567812345678', '2025-11', '789', '2025-02-15 14:09:18'),
(16, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'debit_card', '1234567812345678', '2025-08', '234', '2025-02-15 14:10:45'),
(17, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'debit_card', '1234567812345678', '2025-08', '234', '2025-02-15 14:12:48'),
(18, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'paypal', '', '', '', '2025-02-15 14:13:02'),
(19, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'paypal', '', '', '', '2025-02-15 14:14:12'),
(20, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'paypal', '', '', '', '2025-02-15 14:16:55'),
(21, 1, 2, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-19', 2, 192000.00, '', 'Successful', 'paypal', '', '', '', '2025-02-15 14:17:13'),
(22, 1, 2, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-19', 2, 192000.00, '', 'Successful', 'paypal', '', '', '', '2025-02-15 14:19:34'),
(23, 1, 2, 'M.M.SANDUNIKA', 'MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', '2025-02-19', 2, 192000.00, '', 'Successful', 'paypal', '', '', '', '2025-02-15 14:21:14'),
(24, 1, 2, 'Deeshani', 'Nihara', 'deeshani@gmail.com', '0764730521', '2025-02-21', 2, 192000.00, 'hi', 'Successful', 'paypal', '', '', '', '2025-02-15 14:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `color_id` int DEFAULT NULL,
  `size_id` int DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `color_id` (`color_id`),
  KEY `size_id` (`size_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `color_id`, `size_id`, `quantity`, `created_at`) VALUES
(3, 1, 3, 6, 6, 2, '2025-02-09 13:03:16'),
(2, 3, 3, 5, 6, 1, '2025-02-08 17:43:28'),
(4, 1, 2, 3, 4, 6, '2025-02-09 18:59:07'),
(5, 1, 1, 2, 2, 2, '2025-02-09 19:08:32'),
(6, 5, 3, 6, 6, 2, '2025-02-09 19:45:24'),
(7, 7, 2, 50, 35, 78, '2025-02-15 14:37:04'),
(8, 7, 3, 6, 45, 1, '2025-02-15 17:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `message` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `email` (`email`(250))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedbackID` int NOT NULL AUTO_INCREMENT,
  `guideID` int NOT NULL,
  `userID` int NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`feedbackID`),
  KEY `guideID` (`guideID`),
  KEY `userID` (`userID`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedbackID`, `guideID`, `userID`, `feedback`, `created_at`) VALUES
(1, 0, 5, 'hi', '2025-02-15 06:37:52'),
(2, 0, 5, 'hi', '2025-02-15 06:39:28'),
(3, 0, 5, 'hi', '2025-02-15 06:39:31'),
(4, 0, 5, 'hi', '2025-02-15 06:40:02'),
(5, 0, 5, 'hi', '2025-02-15 06:43:38'),
(6, 1, 5, 'HI', '2025-02-15 06:43:45'),
(7, 1, 5, 'HI', '2025-02-15 06:45:17'),
(8, 1, 5, 'hi', '2025-02-15 06:45:29'),
(9, 1, 5, 'hi', '2025-02-15 06:47:37'),
(10, 1, 5, 'hlooow', '2025-02-15 06:58:19'),
(11, 1, 5, 'hlooow', '2025-02-15 07:08:26'),
(12, 1, 5, 'hlooow', '2025-02-15 07:09:18'),
(13, 1, 5, 'gud', '2025-02-15 07:45:31'),
(14, 1, 5, 'gud', '2025-02-15 07:47:43'),
(15, 1, 5, 'gud', '2025-02-15 07:48:19');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

DROP TABLE IF EXISTS `guides`;
CREATE TABLE IF NOT EXISTS `guides` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(55) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `bio` text,
  `experience` int DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`id`, `user_id`, `name`, `email`, `phone`, `bio`, `experience`, `location`) VALUES
(1, 6, 'M.M.SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'sdfghjk', 1, '11');

-- --------------------------------------------------------

--
-- Table structure for table `guide_details`
--

DROP TABLE IF EXISTS `guide_details`;
CREATE TABLE IF NOT EXISTS `guide_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `bio` text,
  `experience` text,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `payment_method` enum('credit_card','paypal') NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `card_number` varchar(255) DEFAULT NULL,
  `expiry_date` varchar(10) DEFAULT NULL,
  `cvv` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `email`, `phone`, `shipping_address`, `payment_method`, `total_amount`, `order_status`, `card_number`, `expiry_date`, `cvv`, `created_at`, `updated_at`) VALUES
(1, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'paypal', 604.88, 'processing', NULL, NULL, NULL, '2025-02-08 04:38:02', '2025-02-09 12:11:42'),
(2, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'credit_card', 604.88, 'delivered', '12345678', '345678', '567', '2025-02-08 04:38:19', '2025-02-09 11:10:52'),
(3, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'credit_card', 604.88, 'shipped', '12345678', '345678', '567', '2025-02-08 04:38:24', '2025-02-09 12:04:17'),
(4, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'credit_card', 604.88, 'pending', '12345678', '345678', '567', '2025-02-08 04:38:24', '2025-02-08 04:38:24'),
(5, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'credit_card', 604.88, 'pending', '12345678', '345678', '567', '2025-02-08 04:38:24', '2025-02-08 04:38:24'),
(6, 1, 'Pooja Sathsarani', 'Guider@gmail.com', '0764730521', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'paypal', 604.88, 'shipped', NULL, NULL, NULL, '2025-02-08 04:45:28', '2025-02-12 07:03:50'),
(7, 1, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'paypal', 764.84, 'pending', NULL, NULL, NULL, '2025-02-08 04:59:40', '2025-02-08 04:59:40'),
(8, 1, 'Pooja Sathsarani', 'Guider@gmail.com', '0764730521', 'No 02,3rd mile post,Yahalabedda,Haputhale', 'credit_card', 69.98, 'pending', '1245678', '12345', '123', '2025-02-08 05:01:33', '2025-02-08 05:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
CREATE TABLE IF NOT EXISTS `order_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `created_at`) VALUES
(1, 6, 18, 1, '2025-02-08 04:45:28'),
(2, 7, 18, 5, '2025-02-08 04:59:40'),
(3, 7, 2, 5, '2025-02-08 04:59:40'),
(4, 7, 3, 6, '2025-02-08 04:59:40'),
(5, 8, 4, 1, '2025-02-08 05:01:33'),
(6, 8, 3, 1, '2025-02-08 05:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
CREATE TABLE IF NOT EXISTS `packages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `duration` int NOT NULL,
  `destination` varchar(255) NOT NULL,
  `basePrice` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `title`, `description`, `image`, `duration`, `destination`, `basePrice`, `status`) VALUES
(1, 'Beach Adventure', 'Explore Sri Lanka\'s stunning beaches and enjoy water sports.', 'https://ostseemagazin.net/wp-content/uploads/2017/07/beach-adventure.jpg', 5, 'Mirissa, Unawatuna', 72000.00, 'active'),
(2, 'Hill Country', 'Experience the scenic hills, tea plantations, and luxury stays.', 'https://www.bing.com/th?id=OIP.VKsJtGW-yJEQdK5cbdEgeQHaE8', 4, 'Nuwara Eliya, Kandy', 96000.00, 'inactive'),
(3, 'Cultural Expedition', 'Delve into the rich culture and history of Sri Lanka.', 'https://themiracleisland.com/images/sri-lanka-travel-guide/archaeological-and-heritage-sites-in-sri-lanka/medirigiriya-vatadage.jpg', 5, 'Colombo, Sigiriya, Anuradhapura', 90000.00, 'inactive'),
(4, 'Wildlife Safari', 'Go on an adventure through Sri Lanka\'s amazing wildlife sanctuaries.', 'https://www.talesofceylon.com/wp-content/uploads/2020/10/Minneriya-National-Park-scaled.jpg', 4, 'Yala National Park, Wilpattu', 105000.00, 'active'),
(5, 'Adventure Hiking', 'Conquer Sri Lanka\'s highest peaks and enjoy thrilling hikes.', 'https://th.bing.com/th/id/OIP.Jn4I0mJA7OvzDxyVhLHywgHaE-?rs=1&pid=ImgDetMain', 4, 'Adam\'s Peak, Knuckles Range', 84000.00, 'active'),
(6, 'Tropical Retreat', 'Relax in a tropical paradise with serene beaches and lush forests.', 'https://th.bing.com/th/id/R.c0f8bd7bf30783891f3347c698988e68?rik=5uwHVnBxjd8P%2bQ&pid=ImgRaw&r=0', 5, 'Bentota, Kalutara', 108000.00, 'active'),
(7, 'Historical Journey', 'Step back in time to explore Sri Lanka\'s ancient civilizations.', 'https://th.bing.com/th/id/R.7398195c98ad03fe706fe7a1bb0f58b7?rik=AhymskvkIQ13Ag&pid=ImgRaw&r=0', 4, 'Anuradhapura, Polonnaruwa', 84000.00, 'active'),
(8, 'Luxury Cruise', 'Experience luxury cruising through the Indian Ocean.', 'https://th.bing.com/th/id/R.14c6ac6f1e104e7455a0bda5c5e86b9e?rik=lfAuZmd2t%2b1%2bAQ&riu=http%3a%2f%2fstatic.ft.lk%2fftadmin%2fwp-content%2fuploads%2f2016%2f10%2f19213208%2fDFT-12-13-9.jpg&ehk=mjYWOO9TJKwJ4sKFPJ4HBV5oMHRi4tCBlM0oZxyaM9A%3d&risl=&pid=ImgRaw', 7, 'Colombo, Galle', 150000.00, 'active'),
(9, 'Beachfront Bliss', 'Indulge in a luxurious beachfront holiday with the best views and services.', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/25/74/6f/81/beach-bliss-mirissa.jpg?w=700&h=-1&s=1', 7, 'Negombo, Galle', 144000.00, 'active'),
(10, 'Sri Lanka Coastal Discovery', 'Explore Sri Lanka’s coastal beauty with visits to pristine beaches, calm seas, and local fishing villages.', 'https://th.bing.com/th/id/OIP.vDNqoGAjks_shHery8rP9gHaE7?rs=1&pid=ImgDetMain', 6, 'Mirissa, Tangalle, Unawatuna', 100000.00, 'active'),
(11, 'Cultural and Spiritual Retreat', 'A peaceful retreat exploring Sri Lanka’s ancient Buddhist temples and the spiritual side of the island.', 'https://th.bing.com/th/id/R.2c4ad982db1e62d29b52b7a3beaae2da?rik=pFwn9fqICh6B1g&pid=ImgRaw&r=0', 5, 'Kandy, Dambulla, Anuradhapura', 95000.00, 'active'),
(12, 'Sri Lanka Adventure Getaway', 'For thrill-seekers, this adventure package offers a combination of trekking, rafting, and wildlife encounters.', 'https://th.bing.com/th/id/OIP.0coU58s9eYHgXdRehxm4xAHaE8?rs=1&pid=ImgDetMain', 20, 'Knuckles Mountain Range, Kitulgala, Sinharaja Forest Reserve', 110000.00, 'active'),
(13, 'Tea Country Escape', 'Journey through Sri Lanka’s world-renowned tea plantations with stunning views and tea-tasting experiences.', 'https://th.bing.com/th/id/OIP.T-pfqdt-wfKeQKsbx_0v6QHaE8?rs=1&pid=ImgDetMain', 5, 'Nuwara Eliya, Kandy, Haputale', 105000.00, 'active'),
(14, 'Historical Sri Lanka', 'Discover the rich history of Sri Lanka with visits to UNESCO World Heritage Sites and ancient cities.', 'https://www.walkerstours.com/wp-content/uploads/2015/04/Classic-Cultural-l.jpg', 6, 'Sigiriya, Polonnaruwa, Anuradhapura', 110000.00, 'active'),
(15, 'Sri Lanka\'s Hidden Waterfalls', 'Discover the breathtaking hidden waterfalls of Sri Lanka, a paradise for nature lovers and photographers.', 'https://th.bing.com/th/id/OIP.H7KXCqki2UUcaU9QuD1LMwHaFj?rs=1&pid=ImgDetMain', 5, 'Ravana Falls, Bambarakanda Falls, Diyaluma Falls', 120000.00, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `package_facilities`
--

DROP TABLE IF EXISTS `package_facilities`;
CREATE TABLE IF NOT EXISTS `package_facilities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `facility_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `package_facilities`
--

INSERT INTO `package_facilities` (`id`, `package_id`, `facility_name`) VALUES
(1, 1, 'Beach View'),
(2, 1, 'Luxury Stay'),
(3, 1, 'Water Sports'),
(4, 1, 'Snorkeling'),
(5, 1, 'Beach Bar'),
(6, 1, 'Wi-Fi'),
(7, 1, 'Air Conditioning'),
(8, 1, 'Swimming Pool'),
(9, 1, 'Spa'),
(10, 1, 'Live Music'),
(11, 2, 'Tea Plantation Visit'),
(12, 2, 'Hill Trekking'),
(13, 2, 'Luxury Hotels'),
(14, 2, 'Mountain Views'),
(15, 2, 'Cultural Dance Show'),
(16, 2, 'Wi-Fi'),
(17, 2, 'Room Service'),
(18, 2, 'Fireplace'),
(19, 2, 'Hot Springs'),
(20, 2, 'Guided Tours'),
(21, 3, 'Cultural Shows'),
(22, 3, 'Ancient Temples'),
(23, 3, 'Historical Tours'),
(24, 3, 'Traditional Arts'),
(25, 3, 'Heritage Sites'),
(26, 3, 'Luxury Hotels'),
(27, 3, 'Wi-Fi'),
(28, 3, 'Private Tour Guide'),
(29, 3, 'Spa'),
(30, 3, 'Swimming Pool'),
(31, 4, 'Jeep Safari'),
(32, 4, 'Wildlife Viewing'),
(33, 4, 'Bird Watching'),
(34, 4, 'Nature Trails'),
(35, 4, 'Luxury Safari Lodges'),
(36, 5, 'Mountain Trekking'),
(37, 5, 'Scenic Views'),
(38, 5, 'Local Village Visits'),
(39, 5, 'Camping'),
(40, 5, 'Mountain Guides'),
(41, 6, 'Beach Access'),
(42, 6, 'Private Villas'),
(43, 6, 'Tropical Rooms'),
(44, 6, 'All Meals'),
(45, 6, 'Wi-Fi'),
(46, 7, 'Ancient Temples'),
(47, 7, 'Heritage Sites'),
(48, 7, 'Private Tours'),
(49, 7, 'Cultural Shows'),
(50, 7, 'Luxury Accommodation'),
(51, 8, 'Luxury Cruise'),
(52, 8, 'Ocean View Cabins'),
(53, 8, 'Private Yacht'),
(54, 8, 'Personalized Service'),
(55, 8, 'Gourmet Dining'),
(56, 9, 'Private Villas'),
(57, 9, 'Beach Access'),
(58, 9, 'Spa'),
(59, 9, 'All Meals'),
(60, 9, 'Private Pool'),
(61, 9, 'Snorkeling'),
(62, 9, 'Water Sports'),
(63, 9, 'Private Butler'),
(64, 10, 'Beach Access'),
(65, 10, 'Luxury Resorts'),
(66, 10, 'Water Sports'),
(67, 10, 'Snorkeling'),
(68, 10, 'Private Tours'),
(69, 10, 'BBQ'),
(70, 10, 'Spa'),
(71, 11, 'Private Guides'),
(72, 11, 'Meditation Sessions'),
(73, 11, 'Spiritual Retreats'),
(74, 11, 'Temple Visits'),
(75, 11, 'Luxury Accommodation'),
(76, 12, 'Trekking'),
(77, 12, 'Rafting'),
(78, 12, 'Safari'),
(79, 12, 'Helicopter Tours'),
(80, 12, 'Luxury Lodging'),
(81, 12, 'All Meals'),
(82, 13, 'Tea Plantations'),
(83, 13, 'Luxury Tea Estates'),
(84, 13, 'Tea Tasting'),
(85, 13, 'Guided Tours'),
(86, 13, 'All Meals'),
(87, 13, 'Room Service'),
(88, 14, 'Ancient Ruins'),
(89, 14, 'Private Tours'),
(90, 14, 'Cultural Performances'),
(91, 14, 'Luxury Accommodation'),
(92, 14, 'Heritage Sites'),
(93, 15, 'Waterfall Hikes'),
(94, 15, 'Luxury Stay'),
(95, 15, 'Private Helicopter Tour'),
(96, 15, 'Waterfall Photography'),
(97, 15, 'Guided Tours');

-- --------------------------------------------------------

--
-- Table structure for table `package_hotels`
--

DROP TABLE IF EXISTS `package_hotels`;
CREATE TABLE IF NOT EXISTS `package_hotels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `package_hotels`
--

INSERT INTO `package_hotels` (`id`, `package_id`, `hotel_name`) VALUES
(1, 1, 'Citrus Hotel'),
(2, 1, 'The Sand Beach Resort'),
(3, 1, 'Blue Oceanic Hotel'),
(4, 2, 'Grand Hotel'),
(5, 2, 'Heritance Kandalama'),
(6, 2, 'The Hill Club'),
(7, 3, 'Cinnamon Grand'),
(8, 3, 'Heritance Kandalama'),
(9, 3, 'The Fortress'),
(10, 4, 'Cinnamon Wild Yala'),
(11, 4, 'Jetwing Yala'),
(12, 4, 'Kulu Safaris'),
(13, 5, 'Ceylon Tea Trails'),
(14, 5, 'Mountain View Hotel'),
(15, 5, 'Eco Retreat'),
(16, 6, 'Cinnamon Bey'),
(17, 6, 'Avani Bentota Resort'),
(18, 6, 'Saman Villas'),
(19, 7, 'Heritance Kandalama'),
(20, 7, 'Cinnamon Lodge Habarana'),
(21, 7, 'Hotel Sigiriya'),
(22, 8, 'Luxury Cruise Line'),
(23, 8, 'Ocean Paradise Suites'),
(24, 8, 'Sunset Voyager'),
(25, 9, 'Cinnamon Dhonveli Maldives'),
(26, 9, 'Anantara Veli Maldives Resort'),
(27, 9, 'Galle Face Hotel'),
(28, 10, 'Cinnamon Bey Beruwala'),
(29, 10, 'Heritance Ahungalla'),
(30, 10, 'The Fortress Resort & Spa'),
(31, 11, 'Kandy House'),
(32, 11, 'Jetwing Vil Uyana'),
(33, 11, 'Dambulla Renaissance'),
(34, 12, 'Cinnamon Lodge Habarana'),
(35, 12, 'Jetwing Kurulubedda'),
(36, 12, 'Kithala Resort'),
(37, 13, 'Heritance Tea Factory'),
(38, 13, 'Cinnamon Citadel Kandy'),
(39, 13, 'Thotalagala'),
(40, 14, 'Jetwing Vil Uyana'),
(41, 14, 'Heritance Kandalama'),
(42, 14, 'Cinnamon Lodge Habarana'),
(43, 15, 'Brookside Resort'),
(44, 15, 'Ceylon Tea Trails'),
(45, 15, 'Kithala Resort');

-- --------------------------------------------------------

--
-- Table structure for table `package_options`
--

DROP TABLE IF EXISTS `package_options`;
CREATE TABLE IF NOT EXISTS `package_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `option_name` varchar(255) NOT NULL,
  `price_per_person` decimal(10,2) NOT NULL,
  `features` text,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `package_options`
--

INSERT INTO `package_options` (`id`, `package_id`, `option_name`, `price_per_person`, `features`) VALUES
(1, 1, 'Basic Package', 72000.00, 'Beach View, Breakfast, Water Sports'),
(2, 1, 'Comfort Package', 96000.00, 'Luxury Stay, Breakfast & Lunch, Snorkeling, Beach BBQ'),
(3, 1, 'Premium Package', 144000.00, 'Luxury Villa, All Meals, Private Snorkeling Tour, Beach BBQ, Private Guide'),
(4, 2, 'Basic Package', 96000.00, 'Tea Plantation Visit, Mountain View Room, Breakfast Only'),
(5, 2, 'Comfort Package', 128000.00, 'Hill Trekking, Luxury Room, Half Board, Mountain Views, Cultural Show'),
(6, 2, 'Premium Package', 192000.00, 'Luxury Suite, All Meals, Guided Mountain Trekking, Private Cultural Show, Private Spa Treatment'),
(7, 3, 'Basic Package', 90000.00, 'Cultural Shows, Historical Tours, Buffet Breakfast'),
(8, 3, 'Comfort Package', 120000.00, 'Guided Heritage Tour, All Meals, Private Cultural Show, Luxury Hotels'),
(9, 3, 'Premium Package', 180000.00, 'Private Historical Tours, All Meals, Luxury Hotels, Private Cultural Experiences, Personalized Guides'),
(10, 4, 'Basic Package', 105000.00, 'Jeep Safari, Wildlife Viewing, Nature Trails'),
(11, 4, 'Comfort Package', 140000.00, 'Wildlife Viewing, Guided Tours, BBQ Dinner, Swimming Pool, Luxury Safari Lodge'),
(12, 4, 'Premium Package', 210000.00, 'Private Jeep Safari, All Meals, Luxury Safari Lodge, Personal Guide, BBQ on the Safari'),
(13, 5, 'Basic Package', 84000.00, 'Mountain Trekking, Scenic Views, Local Village Visits'),
(14, 5, 'Comfort Package', 112000.00, 'Guided Trekking, Camping, Mountain View Room, Hot Springs'),
(15, 5, 'Premium Package', 168000.00, 'Luxury Stay, Personalized Trekking, All Meals, Private Photography Guide, Outdoor BBQ'),
(16, 6, 'Basic Package', 108000.00, 'Beach Access, Tropical Room, Breakfast Only'),
(17, 6, 'Comfort Package', 144000.00, 'Luxury Stay, All Meals, Private Beach Access, Spa Treatment'),
(18, 6, 'Premium Package', 216000.00, 'Private Villa, Personal Butler, All Meals, Private Beach Dinner, Private Tours'),
(19, 7, 'Basic Package', 84000.00, 'Heritage Tours, Ancient Temple Visits, Buffet Breakfast'),
(20, 7, 'Comfort Package', 112000.00, 'Private Historical Tours, All Meals, Cultural Show, Comfortable Accommodation'),
(21, 7, 'Premium Package', 168000.00, 'Private Heritage Tour, Luxury Hotels, All Meals, Cultural Immersion Experiences, Exclusive Guide'),
(22, 8, 'Basic Package', 150000.00, 'Cruise with Ocean View, Breakfast & Dinner, Entertainment'),
(23, 8, 'Comfort Package', 200000.00, 'Luxury Cruise, All Meals, Private Cabins, Excursions'),
(24, 8, 'Premium Package', 300000.00, 'Private Yacht, All Meals, Personalized Service'),
(25, 9, 'Basic Package', 144000.00, 'Beachfront Villa, Breakfast, Beach Access'),
(26, 9, 'Comfort Package', 192000.00, 'Private Beach Villa, All Meals, Spa Services, Snorkeling'),
(27, 9, 'Premium Package', 288000.00, 'Private Island Villa, All Meals, Private Pool, Exclusive Services, Personal Butler'),
(28, 10, 'Basic Package', 100000.00, 'Beachfront Stay, Breakfast, Beach Access'),
(29, 10, 'Comfort Package', 135000.00, 'Luxury Beach Resort, All Meals, Snorkeling, Beach BBQ'),
(30, 10, 'Premium Package', 180000.00, 'Private Beach Villa, All Meals, Private Excursion to Nearby Islands, Private Chef, Spa Services'),
(31, 11, 'Basic Package', 95000.00, 'Temple Visits, Guided Buddhist Tour, Meditation Session'),
(32, 11, 'Comfort Package', 130000.00, 'Private Temple Tour, Accommodation with Spiritual Retreat, All Meals, Morning Meditation'),
(33, 11, 'Premium Package', 180000.00, 'Private Monastery Stay, All Meals, Advanced Meditation, Private Spiritual Guide'),
(34, 12, 'Basic Package', 110000.00, 'Trekking, Wildlife Safari, Breakfast, Rafting'),
(35, 12, 'Comfort Package', 145000.00, 'Trekking, Wildlife Safari, Luxury Accommodation, Rafting, All Meals'),
(36, 12, 'Premium Package', 200000.00, 'Private Trekking, Private Jeep Safari, Helicopter Tour, All Meals, Luxury Stay, River Rafting'),
(37, 13, 'Basic Package', 105000.00, 'Visit Tea Plantations, Tea Tasting, Breakfast'),
(38, 13, 'Comfort Package', 140000.00, 'Luxury Stay in Tea Estate, Tea Tasting Sessions, Private Tour, All Meals'),
(39, 13, 'Premium Package', 210000.00, 'Private Villa in Tea Plantation, All Meals, Personalized Tea Experience, Private Guide'),
(40, 14, 'Basic Package', 110000.00, 'Visit Sigiriya Rock, Heritage City Tour, Breakfast'),
(41, 14, 'Comfort Package', 150000.00, 'Private Tour of Heritage Sites, Luxury Stay, All Meals, Cultural Performances'),
(42, 14, 'Premium Package', 220000.00, 'Private Tour of Ancient Sites, Luxury Accommodation, Exclusive Cultural Shows, Personalized Guide'),
(43, 15, 'Basic Package', 120000.00, 'Waterfall Trekking, Guided Tours, Picnic Lunch'),
(44, 15, 'Comfort Package', 160000.00, 'Luxury Stay near Waterfalls, Private Guide, All Meals, Waterfall Photography Tour'),
(45, 15, 'Premium Package', 230000.00, 'Private Villa by Waterfall, Exclusive Waterfall Hike, Helicopter Ride, Gourmet Meals');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `message` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `likes` int DEFAULT '0',
  `hearts` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `email` (`email`(250))
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `message`, `category`, `image`, `email`, `likes`, `hearts`, `created_at`) VALUES
(1, 'hi', 'Historical Sites', '1739105557_img.jpg', 'traverler@gmail.com', 0, 0, '2025-02-09 12:52:37'),
(2, 'hi', 'Historical Sites', '1739105653_img.jpg', 'traverler@gmail.com', 5, 2, '2025-02-09 12:54:13'),
(3, 'hellow went ella i had greate experinece', 'Nature', '1739530868_Screenshot (326).png', 'pooja1@gmail.com', 1, 3, '2025-02-14 11:01:08'),
(4, 'Hi everyoen', 'Luxury', '1739630435_Screenshot (301).png', 'deesh@gmail.com', 1, 0, '2025-02-15 14:40:35');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `quantity` int NOT NULL DEFAULT '1',
  `offers` enum('yes','no') DEFAULT 'no',
  `rentals` enum('yes','no') DEFAULT 'no',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `image`, `description`, `quantity`, `offers`, `rentals`) VALUES
(2, 'Hiking Backpack', 89.99, 'Backpacks', 'https://th.bing.com/th/id/OIP.ydlf3LiE6DuPpHWQMuh7FAAAAA?rs=1&pid=ImgDetMain', 'Perfect for hiking trips, this backpack offers ample space and comfort for all your outdoor needs.', 95, 'no', 'yes'),
(3, 'Lightweight Backpack', 39.99, 'Backpacks', 'https://th.bing.com/th/id/OIP.EwzX-0_Uu1w-Duh2rI1pXQHaHa?w=500&h=500&rs=1&pid=ImgDetMain', 'Lightweight backpack that combines convenience and comfort for your daily travels or hikes.', 93, 'no', 'no'),
(4, 'Smart Travel Adapter', 29.99, 'Travel Gadgets', 'https://th.bing.com/th/id/OIP.8IQmajCZI1EJnHcUfurRfwHaHa?rs=1&pid=ImgDetMain', 'Smart travel adapter that ensures you can use your devices worldwide without worries.', 99, 'no', 'no'),
(5, 'Portable Power Bank', 45.99, 'Travel Gadgets', 'https://th.bing.com/th/id/OIP.ha20oM4LQAnghFN_ACXdcgAAAA?rs=1&pid=ImgDetMain', 'Portable power bank to keep your devices charged on the go, no matter where you are.', 100, 'no', 'no'),
(6, 'Wireless Earbuds', 59.99, 'Travel Gadgets', 'https://th.bing.com/th/id/R.ec0e153275a6c929efb10627a77ce024?rik=MtjoT9YnwlhsEA&pid=ImgRaw&r=0', 'High-quality wireless earbuds with noise cancellation and superb sound quality for travel.', 100, 'no', 'no'),
(7, 'Camping Tent', 119.99, 'Camping Gear', 'https://th.bing.com/th/id/R.094558ecb73235c0b697f22d39352e00?rik=dZODIMQENohDQw&pid=ImgRaw&r=0', 'Compact and durable camping tent that provides a comfortable shelter during your outdoor adventures.', 100, 'no', 'no'),
(8, 'Sleeping Bag', 49.99, 'Camping Gear', 'https://th.bing.com/th/id/R.5d5ac76dcb03b3a023ecd9794544fe55?rik=Kw273k4D87Hcgw&pid=ImgRaw&r=0', 'Comfortable sleeping bag designed for all-weather camping with insulation to keep you warm.', 100, 'no', 'no'),
(9, 'Camping Stove', 79.99, 'Camping Gear', 'https://th.bing.com/th/id/R.6d8fda06a03f2f0d8f5d8c45930e6903?rik=BotbY0%2fnwQeNNg&pid=ImgRaw&r=0', 'Reliable camping stove with adjustable heat settings to cook your meals during your camping trip.', 100, 'no', 'no'),
(10, 'Waterproof Hiking Boots', 99.99, 'Camping Gear', 'https://th.bing.com/th/id/OIP.K9ob7-noZTahdLSm76yaGQHaE8?rs=1&pid=ImgDetMain', 'Durable and waterproof hiking boots that will keep your feet dry and supported on rugged trails.', 100, 'no', 'no'),
(11, 'Waterproof Hiking Boots', 99.99, 'Camping Gear', 'https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain', 'Waterproof hiking boots designed for comfort and durability in all weather conditions.', 100, 'no', 'no'),
(12, 'Travel Pillow', 19.99, 'Travel Gadgets', 'https://th.bing.com/th/id/R.f8fab1ce6c53421a041c95639edd6674?rik=lEUAWPCR4Qbhfg&pid=ImgRaw&r=0', 'Travel pillow for comfort on long journeys, designed to support your neck and prevent strain.', 100, 'no', 'no'),
(13, 'Travel Water Bottle', 24.99, 'Travel Gadgets', 'https://i.pinimg.com/736x/af/c6/42/afc6424b8f7a...', 'Stylish and functional water bottle designed to keep your drinks cool or warm during travel.', 100, 'no', 'no'),
(14, 'Mini Luggage Scale', 15.99, 'Travel Gadgets', 'https://th.bing.com/th/id/OIP.xfnQ1ni0ZjxJv9XcZztYWgHaHa?rs=1&pid=ImgDetMain', 'Compact mini luggage scale to ensure your baggage is within weight limits before travel.', 100, 'no', 'no'),
(15, 'Universal Travel Plug Adapter', 19.99, 'Travel Gadgets', 'https://th.bing.com/th/id/OIP.tM7Ayq9RxnUeVRhVUzgR8AHaHa?rs=1&pid=ImgDetMain', 'Universal travel plug adapter to charge your devices worldwide without the need for multiple adapters.', 100, 'no', 'no'),
(16, 'Portable Bluetooth Speaker', 59.99, 'Travel Gadgets', 'https://th.bing.com/th/id/OIP.x3zFvWwkmvt28h5AlnCZLwHaHa?rs=1&pid=ImgDetMain', 'Portable Bluetooth speaker that provides high-quality sound and is perfect for travel and outdoor activities.', 100, 'no', 'no'),
(17, 'Portable Fan', 15.99, 'Travel Gadgets', 'https://m.media-amazon.com/images/I/61ozvQDZKQL.jpg', 'Compact and efficient portable fan to keep you cool during hot summer travels.', 100, 'no', 'no'),
(18, 'Travel Mug', 14.99, 'Travel Gadgets', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQUT7ztBtCS-n5Qb6yal4X9_M5ydB0i9IgLQ&s', 'Durable and insulated travel mug that keeps your beverages at the perfect temperature on the go.', 95, 'no', 'no'),
(19, 'Anti-theft Backpack', 69.99, 'Backpacks', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJDrJIJd4k-HdF-UCA5oHxQNdjc7uk_TYmDQ&s', 'Anti-theft backpack designed to protect your belongings while traveling with smart locking mechanisms.', 100, 'no', 'no'),
(20, 'Mini Folding Bike', 199.99, 'Travel Gadgets', 'https://mediapool.bmwgroup.com/cache/P9/201303/P90115751/P90115751-mini-lifestyle-collection-mini-folding-bike-lime-03-2013-600px.jpg', 'Compact and portable folding bike that is perfect for short commutes or travel in cities.', 100, 'no', 'no'),
(21, 'Luggage Tags', 6.99, 'Travel Gadgets', 'https://m.media-amazon.com/images/I/71rvlslWnML._AC_UF894,1000_QL80_.jpg', 'Stylish and durable luggage tags to easily identify your bags during travel.', 100, 'no', 'no'),
(22, 'Travel Toiletry Bag', 19.99, 'Travel Gadgets', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTeU02vo6WN4ppfJ2CwtWzYXsakNalPqzME3A&s', 'Organized and easy-to-carry toiletry bag to store your essential travel items.', 100, 'yes', 'no'),
(23, 'Smart Water Bottle', 25.99, 'Travel Gadgets', 'https://www.waterbottle.tech/wp-content/uploads/2021/08/hidrate-spark-smart-water-bottle.jpg', 'Smart water bottle that tracks your hydration and reminds you to drink more water.', 100, 'no', 'no'),
(24, 'Compression Socks', 12.99, 'Travel Gadgets', 'https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1', 'Compression socks designed to improve circulation and reduce swelling during long travel.', 100, 'no', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

DROP TABLE IF EXISTS `product_colors`;
CREATE TABLE IF NOT EXISTS `product_colors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `color_name` varchar(255) DEFAULT NULL,
  `color_image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `color_name`, `color_image`) VALUES
(68, 2, '', 'https://th.bing.com/th/id/OIP.mh78i6e3xfUe1-GulRYy3wHaHa?rs=1&pid=ImgDetMain'),
(67, 2, '', ''),
(66, 2, '', ''),
(65, 2, 'red', ''),
(64, 2, '', 'https://img.drz.lazcdn.com/g/kf/Sd1b4ff33c1d34ef3a6e1eef112d9c3a5k.jpg_720x720q80.jpg_.webp'),
(63, 2, '', ''),
(62, 2, '', ''),
(61, 2, 'Green', ''),
(5, 3, 'Blue', 'https://img.drz.lazcdn.com/static/lk/p/1c22f3d3f729de1b9ad7fa8477583f73.jpg_720x720q80.jpg_.webp'),
(6, 3, 'Orange', 'https://th.bing.com/th/id/OIP.EwzX-0_Uu1w-Duh2rI1pXQHaHa?w=500&h=500&rs=1&pid=ImgDetMain'),
(7, 4, 'Black', 'https://th.bing.com/th/id/OIP.8IQmajCZI1EJnHcUfurRfwHaHa?rs=1&pid=ImgDetMain'),
(8, 5, 'Black', 'https://th.bing.com/th/id/OIP.ha20oM4LQAnghFN_ACXdcgAAAA?rs=1&pid=ImgDetMain'),
(9, 5, 'White', 'https://th.bing.com/th/id/OIP.MPH69BCrY_ir-9HJiPYAfAHaHa?rs=1&pid=ImgDetMain'),
(10, 6, 'Black', 'https://th.bing.com/th/id/OIP.Tgc7i704RjxEki5L7ZqiAgHaHA?rs=1&pid=ImgDetMain'),
(11, 6, 'White', 'https://th.bing.com/th/id/OIP.q2fxvadMn-wj19Q2oL7ItgHaE7?rs=1&pid=ImgDetMain'),
(12, 7, 'Green', 'https://th.bing.com/th/id/OIP.0jXQ0KqxlKiJUBsqNCfV6wHaFj?w=800&h=600&rs=1&pid=ImgDetMain'),
(13, 7, 'Blue', 'https://th.bing.com/th/id/OIP.-BbYZLa2gKtB5wF0BahfUwHaHa?rs=1&pid=ImgDetMain'),
(14, 8, 'Red', 'https://th.bing.com/th/id/R.075f6c8c8b79e1c74b112aa3afcd6ec2?rik=nkgj7XO4q2hjMw&pid=ImgRaw&r=0'),
(15, 8, 'Blue', 'https://th.bing.com/th/id/OIP.R--SCsVkDFYsFo6jTWl-VAHaFj?rs=1&pid=ImgDetMain://via.placeholder.com/50/0000ff'),
(16, 9, 'Silver', 'https://th.bing.com/th/id/R.efcc66547beb9de1f089b2eb57ed3186?rik=JoDlboGgTZqsdg&pid=ImgRaw&r=0'),
(17, 10, 'Brown', 'https://th.bing.com/th/id/OIP.6LG444EEvSgL1LGNUOhjlwHaHF?rs=1&pid=ImgDetMain'),
(18, 10, 'Black', 'https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain'),
(19, 11, 'Brown', 'https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain'),
(20, 11, 'Black', 'https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain'),
(21, 12, 'Gray', 'https://www.travelinglifestyle.net/wp-content/uploads/2019/06/BCOZZY-Chin-Supporting-Patented-Travel-Pillow.jpg'),
(22, 12, 'Blue', 'https://th.bing.com/th/id/R.c55bc70bef5e96866ed56e32d905d939?rik=KBmg%2bb031frdAA&pid=ImgRaw&r=0'),
(23, 14, 'Black', 'https://m.media-amazon.com/images/I/51eSRQL+QiL._SL1200_.jpg'),
(24, 14, 'Gray', 'https://th.bing.com/th/id/R.d8fe37db7770b8b31416e8c40105072c?rik=7lM1n8kDGhn24Q&pid=ImgRaw&r=0'),
(25, 15, 'Black', 'https://th.bing.com/th/id/OIP.tM7Ayq9RxnUeVRhVUzgR8AHaHa?rs=1&pid=ImgDetMain'),
(26, 15, 'White', 'https://th.bing.com/th/id/OIP.psjTGNrdiBXRifrO-AzAlQHaHB?rs=1&pid=ImgDetMain'),
(27, 16, 'Black', 'https://i.pinimg.com/originals/de/47/1f/de471f1c45f17042c7ca68b91d561928.jpg'),
(28, 16, 'Blue', 'https://th.bing.com/th/id/OIP.g-IXaRH2deMRDkasq9BDFQHaHa?rs=1&pid=ImgDetMain'),
(29, 17, 'White', 'https://c15.hongcdn.com/uploads/2305/12172627145.jpg'),
(30, 17, 'Black', 'https://th.bing.com/th/id/OIP.v3015dE5UL2JwjcgY_exuwHaHa?rs=1&pid=ImgDetMain'),
(31, 18, 'white', 'https://th.bing.com/th/id/OIP.aNxGc-Fgd8KGg57LSBxNygHaGW?rs=1&pid=ImgDetMain'),
(32, 18, 'Blue', 'https://i.pinimg.com/736x/48/e1/e5/48e1e57d1ddc198b7fed6a8a22953233.jpg'),
(33, 19, 'Gray', 'https://th.bing.com/th/id/OIP.z_SmjIlk2SQucb8_6DksmgHaE7?w=728&h=485&rs=1&pid=ImgDetMain'),
(34, 19, 'Black', 'https://th.bing.com/th/id/OIP.1uMfHbpeR4G3XslHUaPP8gHaE8?rs=1&pid=ImgDetMain'),
(35, 20, 'Lime Green', 'https://mediapool.bmwgroup.com/cache/P9/201303/P90115751/P90115751-mini-lifestyle-collection-mini-folding-bike-lime-03-2013-600px.jpg'),
(36, 20, 'Black', 'https://th.bing.com/th/id/R.a876a6c8a071651ad629e733a421bdef?rik=HPM8hYVs1nUNAg&pid=ImgRaw&r=0'),
(37, 21, 'Red', 'https://m.media-amazon.com/images/I/71rvlslWnML._AC_UF894,1000_QL80_.jpg'),
(38, 21, 'Blue', 'https://th.bing.com/th/id/OIP.MaOlpwndf_vcMecvGZ0rqgHaEo?rs=1&pid=ImgDetMain'),
(39, 22, 'Black', 'https://th.bing.com/th/id/R.63167a3c5fa97fc08fad28b44c31e1fc?rik=oSwVAF94ZlevdQ&pid=ImgRaw&r=0'),
(40, 22, 'Gray', 'https://th.bing.com/th/id/OIP.fsc85ZJi3BQFIIcNA5xVoAHaHa?rs=1&pid=ImgDetMain'),
(41, 23, 'White', 'https://www.waterbottle.tech/wp-content/uploads/2021/08/hidrate-spark-smart-water-bottle.jpg'),
(42, 23, 'Black', 'https://th.bing.com/th/id/OIP.e4f8hJtkbFOKb16-nf96VAAAAA?rs=1&pid=ImgDetMain'),
(43, 24, 'Black', 'https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1'),
(44, 24, 'Beige', 'https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

DROP TABLE IF EXISTS `product_sizes`;
CREATE TABLE IF NOT EXISTS `product_sizes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=114 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`id`, `product_id`, `size`) VALUES
(40, 1, 'Medium'),
(41, 1, 'Large'),
(42, 2, 'Large'),
(43, 2, 'Extra Large'),
(44, 3, 'Medium'),
(45, 3, 'Large'),
(46, 4, 'Universal'),
(47, 5, '5000mAh'),
(48, 5, '10000mAh'),
(49, 6, 'Standard'),
(50, 6, 'Large'),
(51, 7, 'One Size'),
(52, 7, 'Medium'),
(53, 8, 'One Size'),
(54, 8, 'Large'),
(55, 9, 'One Size'),
(56, 9, 'Large'),
(57, 10, '38'),
(58, 10, '40'),
(59, 11, '39'),
(60, 11, '41'),
(61, 12, 'One Size'),
(62, 12, 'Large'),
(63, 13, '500 ml'),
(64, 13, '1 Liter'),
(65, 1, 'Medium'),
(66, 1, 'Large'),
(67, 2, 'Large'),
(68, 2, 'Extra Large'),
(69, 3, 'Medium'),
(70, 3, 'Large'),
(71, 4, 'Universal'),
(72, 5, '5000mAh'),
(73, 5, '10000mAh'),
(74, 6, 'Standard'),
(75, 6, 'Large'),
(76, 7, 'One Size'),
(77, 7, 'Medium'),
(78, 8, 'One Size'),
(79, 8, 'Large'),
(80, 9, 'One Size'),
(81, 9, 'Large'),
(82, 10, '38'),
(83, 10, '40'),
(84, 11, '39'),
(85, 11, '41'),
(86, 12, 'One Size'),
(87, 12, 'Large'),
(88, 13, '500 ml'),
(89, 13, '1 Liter'),
(90, 14, 'One Size'),
(91, 14, 'Large'),
(92, 15, 'One Size'),
(93, 15, 'Medium'),
(94, 16, 'One Size'),
(95, 16, 'Small'),
(96, 17, 'One Size'),
(97, 17, 'Extra Large'),
(98, 18, 'One Size'),
(99, 18, 'Large'),
(100, 19, 'One Size'),
(101, 19, 'Medium'),
(102, 20, 'One Size'),
(103, 20, 'Small'),
(104, 21, 'One Size'),
(105, 21, 'Large'),
(106, 22, 'One Size'),
(107, 22, 'Extra Large'),
(108, 23, 'One Size'),
(109, 23, 'Medium'),
(110, 24, 'S'),
(111, 24, 'M'),
(112, 24, 'L'),
(113, 24, 'XL');

-- --------------------------------------------------------

--
-- Table structure for table `product_travel_types`
--

DROP TABLE IF EXISTS `product_travel_types`;
CREATE TABLE IF NOT EXISTS `product_travel_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `travel_type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_travel_types`
--

INSERT INTO `product_travel_types` (`id`, `product_id`, `travel_type`) VALUES
(38, 1, 'Backpack'),
(39, 2, 'Camping Gear'),
(40, 3, 'Camping Gear'),
(41, 4, 'Travel Gadgets'),
(42, 5, 'Backpack'),
(43, 6, 'Camping Gear'),
(44, 7, 'Backpack'),
(45, 8, 'Camping Gear'),
(46, 9, 'Backpack'),
(47, 10, 'Camping Gear'),
(48, 11, 'Backpack'),
(49, 12, 'Travel Gadgets'),
(50, 13, 'Backpack'),
(51, 14, 'Camping Gear'),
(52, 14, 'Travel Gadgets'),
(53, 15, 'Backpack'),
(54, 16, 'Camping Gear'),
(55, 16, 'Backpack'),
(56, 17, 'Camping Gear'),
(57, 17, 'Backpack'),
(58, 18, 'Camping Gear'),
(59, 18, 'Backpack'),
(60, 19, 'Travel Gadgets'),
(61, 19, 'Camping Gear'),
(62, 20, 'Backpack'),
(63, 20, 'Camping Gear'),
(64, 21, 'Travel Gadgets'),
(65, 22, 'Camping Gear'),
(66, 22, 'Backpack'),
(67, 23, 'Travel Gadgets'),
(68, 23, 'Camping Gear'),
(69, 24, 'Backpack'),
(70, 24, 'Camping Gear');

-- --------------------------------------------------------

--
-- Table structure for table `rental_requests`
--

DROP TABLE IF EXISTS `rental_requests`;
CREATE TABLE IF NOT EXISTS `rental_requests` (
  `request_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `rental_period` varchar(255) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `quantity` int NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `date_submitted` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rental_requests`
--

INSERT INTO `rental_requests` (`request_id`, `user_id`, `product_id`, `rental_period`, `color`, `size`, `quantity`, `status`, `date_submitted`) VALUES
(1, 1, 1, '1', 'Black', 'Large', 1, 'Approved', '2025-02-12 06:39:03'),
(2, 7, 2, '4', 'Green', 'Large', 2, 'Pending', '2025-02-15 17:21:28');

-- --------------------------------------------------------

--
-- Table structure for table `travel_tips`
--

DROP TABLE IF EXISTS `travel_tips`;
CREATE TABLE IF NOT EXISTS `travel_tips` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `travel_tips`
--

INSERT INTO `travel_tips` (`id`, `user_id`, `title`, `description`, `created_at`) VALUES
(1, 6, 'hi', 'ひ', '2025-02-14 22:20:04'),
(2, 6, 'hi', 'ひ', '2025-02-14 22:24:30'),
(3, 6, 'hi', 'ひ', '2025-02-14 22:24:37'),
(4, 6, 'hi', 'hi', '2025-02-14 22:31:41'),
(5, 6, 'hi', 'hi', '2025-02-14 22:37:02'),
(6, 6, 'hi', 'hi', '2025-02-14 22:38:56'),
(7, 6, 'hu', 'hu', '2025-02-14 22:40:54'),
(8, 6, 'hi', 'hu', '2025-02-14 22:45:26'),
(9, 6, 'hi', 'hu', '2025-02-14 22:49:41'),
(10, 5, 'Understanding Time Complexity with Different Data Structures and Algorithms', 'hi', '2025-02-15 05:09:32'),
(11, 5, 'Understanding Time Complexity with Different Data Structures and Algorithms', 'hi', '2025-02-15 05:36:47'),
(12, 5, 'Understanding Time Complexity with Different Data Structures and Algorithms', 'hi', '2025-02-15 05:37:51'),
(13, 7, 'UOG0322019-Chapter 07', 'use jursey', '2025-02-15 14:41:02'),
(14, 7, 'UOG0322019-Chapter 07', 'use jursey', '2025-02-15 14:43:21'),
(15, 7, 'UOG0322019-Chapter 07', 'use jursey', '2025-02-15 14:44:21');

-- --------------------------------------------------------

--
-- Table structure for table `trip_planners`
--

DROP TABLE IF EXISTS `trip_planners`;
CREATE TABLE IF NOT EXISTS `trip_planners` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL,
  `arrival_date` date NOT NULL,
  `departure_date` date NOT NULL,
  `adults` int NOT NULL,
  `children` int NOT NULL,
  `preferred_destinations` text NOT NULL,
  `preferred_activities` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `guide_request` text,
  `guide_language` varchar(255) DEFAULT NULL,
  `guide_requirements` text,
  `status` enum('available','unavailable','assigned') DEFAULT 'available',
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `trip_planners`
--

INSERT INTO `trip_planners` (`id`, `full_name`, `email`, `phone`, `country`, `arrival_date`, `departure_date`, `adults`, `children`, `preferred_destinations`, `preferred_activities`, `created_at`, `guide_request`, `guide_language`, `guide_requirements`, `status`, `user_id`) VALUES
(1, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-25', '2025-03-05', 3, 3, 'Kandy', 'running', '2025-02-14 12:38:57', NULL, '', '', 'available', NULL),
(2, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-01-29', '2025-02-06', 3, 3, 'Kandy', 'running', '2025-02-14 12:44:58', NULL, '', '', 'available', NULL),
(3, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-11', '2025-02-11', 3, 3, 'Kandy', 'running', '2025-02-14 13:02:54', NULL, '', '', 'available', NULL),
(4, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-11', '2025-02-06', 3, 3, 'Kandy', 'running', '2025-02-14 14:51:49', NULL, 'sinhala', 'no', 'available', NULL),
(5, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-13', '2025-02-18', 3, 3, 'Kandy', 'running', '2025-02-14 14:52:50', NULL, 'sinhala', 'no', 'available', NULL),
(6, 'M.M.Sudu SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-13', '2025-02-18', 3, 3, 'Kandy', 'running', '2025-02-14 14:55:27', 'yes', 'sinhala', 'no', 'unavailable', 6),
(7, 'M.M.ARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-03-01', '2025-01-29', 3, 3, 'Kandy', 'running', '2025-02-14 14:56:11', 'yes', 'sinhala', 'jio', 'unavailable', 6),
(9, 'M.M.', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-05', '2025-03-08', 3, 3, '0', 'running', '2025-02-14 15:03:10', 'no', NULL, NULL, 'available', NULL),
(10, 'M.M.SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-03-03', '2025-03-07', 1, 3, '0', 'hhu', '2025-02-14 23:51:48', 'yes', 'sinhala', 'no', 'unavailable', 6),
(11, 'Deeshani Nihara', 'deeshani@gmail.com', '0764730521', 'Sri Lanka', '2025-02-12', '2025-02-11', 1, 1, '0', 'swimming', '2025-02-15 14:25:16', 'yes', 'sinhala', 'no', 'unavailable', 7),
(12, 'Deeshani Nihara', 'deeshani@gmail.com', '0764730521', 'Sri Lanka', '2025-02-12', '2025-02-11', 1, 1, '0', 'swimming', '2025-02-15 14:29:29', 'yes', 'sinhala', 'no', 'available', 7),
(13, 'Deeshani Nihara', 'deeshani@gmail.com', '0764730521', 'Sri Lanka', '2025-02-22', '2025-02-21', 1, 1, '0', 'no', '2025-02-15 14:30:13', 'no', NULL, NULL, 'available', 7),
(14, 'Deeshani Nihara', 'deeshani@gmail.com', '0764730521', 'Sri Lanka', '2025-02-22', '2025-02-21', 1, 1, '0', 'no', '2025-02-15 14:31:42', 'no', NULL, NULL, 'available', 7),
(15, 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'sandumarasinghe8@gmail.com', '0760557356', 'Sri Lanka', '2025-02-09', '2025-02-25', 1, 10, '0', 'nu', '2025-02-15 14:32:18', 'no', NULL, NULL, 'available', 7);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `profile_picture` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `full_name`, `email`, `password_hash`, `phone_number`, `created_at`, `updated_at`, `profile_picture`) VALUES
(1, 'Traveler', 'M.M.SANDUNIKA SEWWANDI MARASINGHE', 'traverler@gmail.com', '$2y$10$K19EQtXRjHf9tTig8V/kweZ23365trEznwSTArxDPREqI/rxH9QL6', '0760557356', '2025-01-31 18:04:50', '2025-02-04 05:53:10', 'uploads/profile_pictures/profile_67a1ab468d71a.jpg'),
(2, 'Guider', 'Pooja sathsarani', 'Guider@gmail.com', '$2y$10$bai5GNcioTY9pSPOe61S2.jaQOmvK9YF1wXd7bEnCsqlaI/eCQMZK', '0765645678', '2025-02-04 05:57:38', '2025-02-04 06:06:49', 'uploads/profile_pictures/profile_67a1acd328a59.jpeg'),
(3, 'admin', 'Pooja Sathsarani', 'pooja@gmail.com', '$2y$10$d2dxT95t3iWRuP4z0OpIW.Oa6CM3Ii5U/v9dBclKRH9kMZ4WrjYrq', '0764730521', '2025-02-08 17:29:37', '2025-02-08 17:30:16', NULL),
(5, 'Traveler', 'Pooja Sathsarani', 'pooja1@gmail.com', '$2y$10$ePRSWAP195PuynHCayQcyuPf/N38N9h3r6PFIKbyXJDGc5J4FTn3O', '0764730521', '2025-02-09 19:42:28', '2025-02-14 14:41:27', 'uploads/profile_5_1739544087.jpg'),
(6, 'Guider', 'Pooja Sathsarani', 'g@gmail.com', '$2y$10$zZLqNfxkhIXSCEx4p7nhR.s1odLPkEU9SNOu.fw/VoMe6IfBVS7jy', '0764730521', '2025-02-14 20:25:14', '2025-02-14 20:25:14', NULL),
(7, 'Traveler', 'deesh', 'deesh@gmail.com', '$2y$10$JWUXj5C9rCBcmdg1XIwvh.we90gAv8QRQ3KJUJZHJqhIg0dHXcWPK', '0764730521', '2025-02-15 13:46:39', '2025-02-15 13:46:39', NULL),
(8, 'Supplier', 'anjali', 'anjali@gmail.com', '$2y$10$1qlUHzvwCzUV4pigAy4OSO1xKNoISdpGiPN8hQ1engCr9vBsshx5u', '075745603', '2025-02-15 17:33:37', '2025-02-15 17:33:37', NULL),
(9, 'Supplier', 'anjali', 'anjalii@gmail.com', '$2y$10$M699Ep8iEzHKej8Tc2VaHedOtLY393/1gJ3bydqYy6873tpE0V4S2', '0764730521', '2025-02-15 17:34:16', '2025-02-15 17:34:16', NULL),
(10, 'Admin', 'shenali imalsha', 'shenali@gmail.com', '$2y$10$9Rl3e5kRTAI5TcDALraBq.6P6v07sJvsQqPMigBR4gUoBy803bdCW', '064556792', '2025-02-15 17:38:12', '2025-02-15 17:38:45', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
