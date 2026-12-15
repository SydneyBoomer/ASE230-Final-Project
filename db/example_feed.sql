-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 10:21 PM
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
-- Database: `bogr`
--

-- --------------------------------------------------------

--
-- Table structure for table `example_feed`
--

CREATE TABLE `example_feed` (
  `post_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `example_feed`
--

INSERT INTO `example_feed` (`post_id`, `title`, `content`, `image_path`, `created_at`) VALUES
(1, 'New Luke Hemmings Album!!', 'Luke\'s new album is saur good!! I can\'t wait to see what comes from SingleSOS :)', '\\uploads\\posts\\starting line.jpg', '2026-12-14 20:46:15'),
(2, 'Dunesday Weekend', 'Omg guys, the time we nerds have all been waiting for is finally here-- Dune Part Three and Avengers: Doomsday are both releasing in a few days time! While this is a really pivotal moment here for us, we need to keep in mind who the real heroes are...\r\nMovie theater employees! So, lets be kind and respectful to them because they are going to be going through so much this week. Some ground rules:\r\n1. Do not- under any circumstances- spoil the movie for them.\r\n2. Pick up after yourselves. Just because they\'re getting paid does not mean we create more work for them.\r\n3. If you\'re getting concessions, make sure you know what you want before getting to the counter. And don\'t overcomplicate your order.\r\n4. Leave the baby at home. They will see the movie in like ten years when they can actually see & comprehend more than three feet in front of them.\r\n5. Do not be rude to any of the employees. It is not their fault that granny misread the website and bought a (extremely clearly marked) wheelchair space and now the theater is completely sold out. This is the biggest movie event of the year, act like it.\r\n\r\nAnywho, shoutout to any theater employee Marvel & Dune fans out there, we appreciate your sacrifice!', '\\uploads\\posts\\dunesday_expost2.jpg', '2026-12-15 19:26:36'),
(3, 'Bogr Support', 'Hello to all Newcomers! Just wanted to say welcome & let y\'all know that if you have any issues to just pop on over to the support tab. In there, you can submit a support ticket for any issue you are having and we will do our best to resolve it ASAP.\r\nThanks guys and happy Bogging!', NULL, '2026-12-15 19:28:17'),
(4, 'Theater Employee Moodboard', 'how im feeling going into Dunesday bcus i work at a theater T_T', '\\uploads\\posts\\dunesday moodbaord.jpg', '2026-12-15 20:10:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `example_feed`
--
ALTER TABLE `example_feed`
  ADD PRIMARY KEY (`post_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `example_feed`
--
ALTER TABLE `example_feed`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
