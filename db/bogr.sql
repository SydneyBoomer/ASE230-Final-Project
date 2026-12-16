-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 01:06 AM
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
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `friendships`
--

CREATE TABLE `friendships` (
  `friendship_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `friendships`
--

INSERT INTO `friendships` (`friendship_id`, `requester_id`, `receiver_id`, `status`, `created_at`) VALUES
(1, 4, 3, 'accepted', '2026-12-13 19:34:30'),
(2, 3, 5, 'pending', '2026-12-14 19:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `like_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `title`, `content`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 'Test post', NULL, '2026-12-13 18:44:44', '2026-12-13 18:44:44'),
(2, 3, NULL, 'look at this adorable puppy!', 'uploads/posts/87da31b713c79d84a1f414a08a84be2d.jpg', '2026-12-13 19:03:15', '2026-12-13 19:03:15'),
(3, 3, 'A little note', 'A slow morning, a warm cup of tea, and a few minutes to reset before the week begins.', NULL, '2026-12-14 18:57:37', '2026-12-14 18:57:37'),
(4, 4, 'A little note', 'Small win for today: I finally organized my desk. A little progress still counts.', NULL, '2026-12-14 18:57:37', '2026-12-14 18:57:37'),
(5, 5, 'A little note', 'Rain on the window, a favorite playlist, and the first chapter of a new book. Keeping the little moments.', NULL, '2026-12-14 18:57:37', '2026-12-14 18:57:37'),
(6, 6, 'A little note', 'Window-garden update: my basil has its second set of leaves. Rooting for this tiny green friend.', NULL, '2026-12-14 18:57:37', '2026-12-14 18:57:37'),
(7, 7, 'A little note', 'Welcome to Bogr! Share something you love, follow a new blog, and make this corner your own.', NULL, '2026-12-14 18:57:37', '2026-12-14 18:57:37'),
(8, 3, 'A little pause', 'Taking a few minutes away from the screen, stretching, and letting the afternoon slow down.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(9, 3, 'Window light', 'The late afternoon light landed across my bookshelf today and made the whole room feel softer.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(10, 3, 'Comfort playlist', 'Putting together a playlist for rainy days: gentle piano, old favorites, and songs that feel like a deep breath.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(11, 3, 'Kitchen experiment', 'Turned the last few vegetables in the fridge into soup. It came out better than expected.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(12, 3, 'Book note', 'A good story can make an ordinary evening feel like a tiny adventure. What are you reading lately?', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(13, 3, 'Small progress', 'Today’s reminder to myself: small progress still counts, even when nobody else can see it.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(14, 3, 'Weekend details', 'Saving a few little moments from the weekend: a long walk, a good snack, and plenty of fresh air.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(15, 4, 'Desk reset', 'Cleared a corner of my desk and found the notebook I thought I had lost. A very satisfying little win.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(16, 4, 'Fresh air', 'Took the longer route home today just to enjoy the cool air and quiet streets.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(17, 4, 'Something good', 'Made coffee at home instead of rushing out, and actually got to enjoy it while it was warm.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(18, 4, 'Weekend plan', 'Keeping this weekend simple: a walk, a favorite movie, and absolutely no complicated plans.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(19, 4, 'New recipe', 'Tried adding lemon and herbs to roasted potatoes. Definitely writing that one down for next time.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(20, 4, 'Tiny discovery', 'Found a local playlist full of songs I had never heard before. New music always feels like a small gift.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(21, 4, 'One thing at a time', 'There is something nice about finishing one small task before moving on to the next.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(22, 4, 'Cloud watching', 'The clouds were doing all kinds of dramatic shapes this afternoon. Took the scenic route and watched for a while.', NULL, '2026-12-14 19:02:14', '2026-12-14 19:02:14'),
(23, 4, 'Good book', 'Finally started the book that has been sitting on my nightstand. I forgot how nice it is to get pulled into a story.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(24, 5, 'Rainy afternoon', 'Rain tapping on the window, a warm mug nearby, and nowhere I need to be for the next hour.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(25, 5, 'Pressed flowers', 'Found a little flower tucked between the pages of an old notebook. Keeping it there as a bookmark.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(26, 5, 'Garden check-in', 'The basil is still growing, and the newest leaves smell wonderful when the sun warms them.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(27, 5, 'Color palette', 'Today’s favorite colors: moss green, cloudy lavender, and the soft gold of late afternoon.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(28, 5, 'Quiet morning', 'Opened the window early and listened to the birds before the neighborhood got busy. A lovely start.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(29, 5, 'Bookshop stop', 'Went in for one book and left with a stack. Future me will be very happy about this.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(30, 5, 'Tea break', 'Trying a new herbal tea tonight. It smells like citrus and reminds me to take a proper break.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(31, 5, 'Little garden notes', 'A tiny leaf appeared on the windowsill plant this morning. It is amazing how much joy fits in one leaf.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(32, 5, 'Soft evening', 'A soft blanket, a familiar album, and a few pages of reading. That is the whole evening plan.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(33, 6, 'Basil progress', 'The basil has another pair of leaves today. I am choosing to believe the tiny plant is thriving.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(34, 6, 'Night sky', 'Stepped outside for a minute and caught a clear patch of stars between the clouds. Worth the chilly air.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(35, 6, 'Plant corner', 'Rotated the little pots toward the window and gave them all a drink. The windowsill looks extra cheerful now.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(36, 6, 'Soundtrack', 'Found a mellow instrumental album that makes even doing the dishes feel a bit cinematic.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(37, 6, 'Cloud journal', 'The sunset turned the clouds pink for a few minutes. I wish I could save that exact color.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(38, 6, 'Tiny routine', 'Watering the plants and opening the window has become my favorite five-minute reset.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(39, 6, 'A new page', 'Started a fresh notebook today. The first page always feels full of possibilities.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(40, 6, 'Comfort snack', 'Toast with honey and cinnamon is still one of the best simple snacks. No notes.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15'),
(41, 6, 'Evening walk', 'Took a short walk after dinner and came back feeling much less tangled up in the day.', NULL, '2026-12-14 19:02:15', '2026-12-14 19:02:15');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category` varchar(40) NOT NULL,
  `subject` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `status` enum('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`ticket_id`, `user_id`, `category`, `subject`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, 'other', 'Oh Dear', 'I have a problem....', 'in_progress', '2026-12-14 19:51:12', '2026-12-14 19:52:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(8) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `created_at`, `role`) VALUES
(3, 'demo_user', 'demo@gmail.com', '$2y$10$3h6O4EV37PAee0rkfE/X2OADuCd2x1qSlfM/6mokDC2cKWCD2z1k2', '2026-12-08 19:51:52', 'user'),
(4, 'joe', 'joe@example.com', '$2y$10$jW/UcLEbS.eCWNxW57ApWOVH4f8iGgilp/QdP/21HNwG.D.CqdUdm', '2026-12-13 19:33:48', 'user'),
(5, 'mossy_mira', 'mossy_mira@bogr.test', '$2y$10$Uw9uW9QrvKMq9Kd9b7p2xuPpKKh9qM6.A4McHmgqhiR1NJknXXywG', '2026-12-14 18:57:36', 'user'),
(6, 'starlit_post', 'starlit_post@bogr.test', '$2y$10$tWaQfW9fBdWxHULDjlEwBO2KGDcD0GtWRZTRF85hxZ9N9Igi6k5VW', '2026-12-14 18:57:37', 'user'),
(7, 'admin', 'admin@bogr.test', '$2y$10$8WtkZthGN30Bu67rGfbjz.jmVCT5Z.dhKTQoSPjBSLLjd7tRwS61a', '2026-12-14 18:57:37', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `example_feed`
--
ALTER TABLE `example_feed`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `friendships`
--
ALTER TABLE `friendships`
  ADD PRIMARY KEY (`friendship_id`),
  ADD UNIQUE KEY `requester_id` (`requester_id`,`receiver_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`like_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`post_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `example_feed`
--
ALTER TABLE `example_feed`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `friendships`
--
ALTER TABLE `friendships`
  MODIFY `friendship_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE;

--
-- Constraints for table `friendships`
--
ALTER TABLE `friendships`
  ADD CONSTRAINT `friendships_ibfk_1` FOREIGN KEY (`requester_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `friendships_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
