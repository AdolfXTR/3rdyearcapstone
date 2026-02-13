-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 03:44 PM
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
-- Database: `skillcreati_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(2, 7, 'Login', 'User Logged In', NULL, '2026-02-03 16:43:47'),
(3, 8, 'Login', 'User Logged In', NULL, '2026-02-03 16:59:28'),
(5, 7, 'Login', 'User Logged In', NULL, '2026-02-03 17:16:53'),
(6, 9, 'Login', 'User Logged In', NULL, '2026-02-03 17:23:15'),
(7, 10, 'Login', 'User Logged In', NULL, '2026-02-03 17:37:25'),
(8, 9, 'Login', 'User Logged In', NULL, '2026-02-03 17:42:11'),
(9, 10, 'Login', 'User Logged In', NULL, '2026-02-03 17:43:43'),
(10, 9, 'Login', 'User Logged In', NULL, '2026-02-03 17:44:18'),
(11, 9, 'Login', 'User Logged In', NULL, '2026-02-03 17:45:15'),
(12, 10, 'Login', 'User Logged In', NULL, '2026-02-03 17:45:40'),
(13, 8, 'Login', 'User Logged In', NULL, '2026-02-03 17:47:45'),
(14, 8, 'Login', 'User Logged In', NULL, '2026-02-03 17:49:35'),
(15, 11, 'Login', 'User Logged In', NULL, '2026-02-03 17:51:37'),
(16, 12, 'Login', 'User Logged In', NULL, '2026-02-03 17:52:42'),
(17, 8, 'Login', 'User Logged In', NULL, '2026-02-03 17:53:45'),
(18, 8, 'Login', 'User Logged In', NULL, '2026-02-03 17:55:24'),
(19, 11, 'Login', 'User Logged In', NULL, '2026-02-03 17:55:43'),
(20, 12, 'Login', 'User Logged In', NULL, '2026-02-03 17:56:11'),
(21, 12, 'Login', 'User Logged In', NULL, '2026-02-03 17:56:47'),
(22, 12, 'Login', 'User Logged In', NULL, '2026-02-03 17:57:11'),
(23, 12, 'Login', 'User Logged In', NULL, '2026-02-03 17:59:35'),
(24, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:04:09'),
(25, 8, 'Login', 'User Logged In', NULL, '2026-02-03 18:10:13'),
(26, 11, 'Login', 'User Logged In', NULL, '2026-02-03 18:10:31'),
(27, 7, 'Login', 'User Logged In', NULL, '2026-02-03 18:11:35'),
(28, 12, 'Login', 'User Logged In', NULL, '2026-02-03 18:12:27'),
(29, 13, 'Login', 'User Logged In', NULL, '2026-02-03 18:16:07'),
(30, 13, 'Login', 'User Logged In', NULL, '2026-02-03 18:16:34'),
(31, 12, 'Login', 'User Logged In', NULL, '2026-02-03 18:23:52'),
(32, 11, 'Login', 'User Logged In', NULL, '2026-02-03 18:27:02'),
(33, 10, 'Login', 'User Logged In', NULL, '2026-02-03 18:31:26'),
(34, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:32:53'),
(35, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:34:00'),
(36, 10, 'Login', 'User Logged In', NULL, '2026-02-03 18:34:31'),
(37, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:35:37'),
(38, 10, 'Login', 'User Logged In', NULL, '2026-02-03 18:36:13'),
(39, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:37:15'),
(40, 11, 'Login', 'User Logged In', NULL, '2026-02-03 18:45:48'),
(41, 11, 'Login', 'User Logged In', NULL, '2026-02-03 18:50:25'),
(42, 14, 'Login', 'User Logged In', NULL, '2026-02-03 18:51:06'),
(43, 14, 'Login', 'User Logged In', NULL, '2026-02-03 18:51:46'),
(44, 11, 'Login', 'User Logged In', NULL, '2026-02-03 18:52:29'),
(45, 14, 'Login', 'User Logged In', NULL, '2026-02-03 18:56:57'),
(46, 10, 'Login', 'User Logged In', NULL, '2026-02-03 18:58:59'),
(47, 9, 'Login', 'User Logged In', NULL, '2026-02-03 18:59:31'),
(48, 10, 'Login', 'User Logged In', NULL, '2026-02-03 19:00:21'),
(49, 9, 'Login', 'User Logged In', NULL, '2026-02-03 19:00:56'),
(50, 10, 'Login', 'User Logged In', NULL, '2026-02-03 19:01:17'),
(51, 9, 'Login', 'User Logged In', NULL, '2026-02-03 19:01:43'),
(52, 10, 'Login', 'User Logged In', NULL, '2026-02-03 19:02:33'),
(53, 14, 'Login', 'User Logged In', NULL, '2026-02-03 19:03:51'),
(54, 10, 'Login', 'User Logged In', NULL, '2026-02-03 19:04:25'),
(55, 7, 'Login', 'User Logged In', NULL, '2026-02-03 19:04:49'),
(56, 10, 'Login', 'User Logged In', NULL, '2026-02-04 03:51:11'),
(57, 11, 'Login', 'User Logged In', NULL, '2026-02-04 03:51:46'),
(58, 12, 'Login', 'User Logged In', NULL, '2026-02-04 03:52:41'),
(59, 12, 'Login', 'User Logged In', NULL, '2026-02-04 03:53:07'),
(60, 13, 'Login', 'User Logged In', NULL, '2026-02-04 03:53:22'),
(61, 10, 'Login', 'User Logged In', NULL, '2026-02-04 03:54:01'),
(62, 9, 'Login', 'User Logged In', NULL, '2026-02-04 03:55:46'),
(63, 10, 'Login', 'User Logged In', NULL, '2026-02-04 03:58:16'),
(64, 11, 'Login', 'User Logged In', NULL, '2026-02-04 04:01:19'),
(65, 14, 'Login', 'User Logged In', NULL, '2026-02-04 04:01:53'),
(66, 12, 'Login', 'User Logged In', NULL, '2026-02-04 04:02:18'),
(67, 10, 'Login', 'User Logged In', NULL, '2026-02-04 05:24:27'),
(68, 9, 'Login', 'User Logged In', NULL, '2026-02-04 05:25:57'),
(69, 10, 'Login', 'User Logged In', NULL, '2026-02-04 05:27:38'),
(70, 9, 'Login', 'User Logged In', NULL, '2026-02-04 05:28:57'),
(71, 10, 'Login', 'User Logged In', NULL, '2026-02-04 07:32:02'),
(72, 9, 'Login', 'User Logged In', NULL, '2026-02-04 07:33:37'),
(73, 10, 'Login', 'User Logged In', NULL, '2026-02-04 07:35:42'),
(74, 11, 'Login', 'User Logged In', NULL, '2026-02-04 07:38:07'),
(75, 14, 'Login', 'User Logged In', NULL, '2026-02-04 07:39:39'),
(76, 12, 'Login', 'User Logged In', NULL, '2026-02-04 07:40:38'),
(77, 10, 'Login', 'User Logged In', NULL, '2026-02-04 07:43:04'),
(78, 9, 'Login', 'User Logged In', NULL, '2026-02-04 07:48:22'),
(79, 10, 'Login', 'User Logged In', NULL, '2026-02-04 07:48:38');

-- --------------------------------------------------------

--
-- Table structure for table `coin_logs`
--

CREATE TABLE `coin_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coin_logs`
--

INSERT INTO `coin_logs` (`log_id`, `user_id`, `amount`, `description`, `transaction_date`) VALUES
(1, 7, -4.00, 'Escrow payment for job #1', '2026-02-03 16:45:29'),
(2, 10, -5.00, 'Escrow payment for job #2', '2026-02-03 17:41:21'),
(3, 9, 5.00, 'Payment for Job #2', '2026-02-03 17:46:04'),
(4, 10, -5.00, 'Escrow payment for job #3', '2026-02-03 18:31:40'),
(5, 10, 5.00, 'Refund: You cancelled Job #3', '2026-02-03 18:31:45'),
(6, 10, -5.00, 'Escrow payment for job #4', '2026-02-03 18:32:23'),
(7, 10, -4.00, 'Escrow payment for job #5', '2026-02-03 18:59:14'),
(8, 9, 4.00, 'Payment for Job #5', '2026-02-03 19:01:24'),
(9, 10, 5.00, 'Dispute Resolved: Refunded for Job #4', '2026-02-03 19:04:16'),
(10, 9, -6.00, 'Escrow payment for job #6', '2026-02-04 03:58:01'),
(11, 10, 6.00, 'Payment for Job #6', '2026-02-04 05:29:21'),
(12, 10, -5.00, 'Escrow payment for job #7', '2026-02-04 07:32:34'),
(13, 10, 5.00, 'Dispute Won: Refunded for Job #7', '2026-02-04 07:39:09'),
(14, 10, -5.00, 'Escrow payment for job #8', '2026-02-04 07:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `request_id`, `sender_id`, `message`, `attachment`, `is_read`, `sent_at`) VALUES
(1, 2, 10, 'hi boss', NULL, 0, '2026-02-03 17:41:31'),
(2, 2, 9, 'hioo', NULL, 0, '2026-02-03 17:42:44'),
(3, 2, 9, 'sgi sgi done na tau', NULL, 0, '2026-02-03 17:42:52'),
(4, 2, 10, 'ty', NULL, 0, '2026-02-03 17:46:09'),
(5, 4, 9, 'hi pree', NULL, 0, '2026-02-03 18:33:38'),
(6, 4, 9, 'ohh', NULL, 0, '2026-02-03 18:34:13'),
(7, 4, 10, 'ano', NULL, 0, '2026-02-03 18:34:57'),
(8, 5, 9, 'bro', NULL, 0, '2026-02-03 18:59:48'),
(9, 5, 9, '', '1770145199_Untitled Diagram-Page-4.jpg', 0, '2026-02-03 18:59:59'),
(10, 5, 10, 'done', NULL, 0, '2026-02-03 19:00:38'),
(11, 6, 10, 'hihi', NULL, 0, '2026-02-04 03:58:26'),
(12, 6, 10, 'hi boss okay na akong tudl-o', NULL, 0, '2026-02-04 05:25:43'),
(13, 6, 9, 'ohh bposs goods na', NULL, 0, '2026-02-04 05:26:14'),
(14, 6, 10, 'boss goods na ang work ah', NULL, 0, '2026-02-04 05:28:11'),
(15, 7, 9, 'hihihiib', NULL, 0, '2026-02-04 07:33:56'),
(16, 7, 9, 'mana', NULL, 0, '2026-02-04 07:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notif_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notif_id`, `user_id`, `type`, `message`, `link`, `is_read`, `created_at`) VALUES
(2, 9, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-03 17:41:21'),
(3, 9, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-03 18:31:40'),
(4, 9, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-03 18:32:23'),
(5, 10, 'system', 'Teacher accepted your request!', 'my_requests.php', 1, '2026-02-03 18:33:22'),
(6, 10, 'system', 'Work Delivered! Check it now.', 'my_requests.php', 1, '2026-02-03 18:35:56'),
(7, 9, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-03 18:59:14'),
(8, 10, 'system', 'Teacher accepted your request!', 'my_requests.php', 1, '2026-02-03 18:59:37'),
(9, 10, 'system', 'Work Delivered! Check it now.', 'my_requests.php', 1, '2026-02-03 19:01:11'),
(10, 9, 'money', 'You received payment for Job #5', 'wallet.php', 1, '2026-02-03 19:01:24'),
(11, 10, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-04 03:58:01'),
(12, 9, 'system', 'Teacher accepted your request!', 'my_requests.php', 1, '2026-02-04 03:58:21'),
(13, 9, 'system', 'Work Delivered! Check it now.', 'my_requests.php', 1, '2026-02-04 05:28:28'),
(14, 10, 'money', 'You received payment for Job #6', 'wallet.php', 1, '2026-02-04 05:29:21'),
(15, 9, 'order', 'New Job Request!', 'my_requests.php', 1, '2026-02-04 07:32:34'),
(16, 10, 'system', 'Teacher accepted your request!', 'my_requests.php', 1, '2026-02-04 07:33:49'),
(17, 10, 'system', 'Work Delivered! Check it now.', 'my_requests.php', 1, '2026-02-04 07:35:34'),
(18, 9, 'order', 'New Job Request!', 'my_requests.php', 0, '2026-02-04 07:48:07'),
(19, 10, 'system', 'Teacher accepted your request!', 'my_requests.php', 1, '2026-02-04 07:48:30');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `seeker_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `reporter_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('pending','reviewed','dismissed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `request_id` int(11) NOT NULL,
  `seeker_id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','approved','in_progress','delivered','completed','cancelled','rejected','disputed') DEFAULT 'pending',
  `proof_file` varchar(255) DEFAULT NULL,
  `dispute_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`request_id`, `seeker_id`, `provider_id`, `skill_id`, `amount`, `status`, `proof_file`, `dispute_reason`, `created_at`, `completed_at`) VALUES
(2, 10, 9, 6, 5.00, 'completed', '1770140680_WORKFLOW.jpg', NULL, '2026-02-03 17:41:21', '2026-02-03 17:46:04'),
(3, 10, 9, 6, 5.00, 'cancelled', NULL, NULL, '2026-02-03 18:31:40', NULL),
(4, 10, 9, 6, 5.00, '', '1770143756_UseCaseDiagram_BarangayHealthMonitoringSystem_Finalized-Group1-thor-1.jpg', 'not good', '2026-02-03 18:32:23', NULL),
(5, 10, 9, 5, 4.00, 'completed', '1770145271_WORKFLOW.jpg', NULL, '2026-02-03 18:59:14', '2026-02-03 19:01:24'),
(6, 9, 10, 9, 6.00, 'completed', '1770182908_Untitled Diagram-Page-4.jpg', NULL, '2026-02-04 03:58:01', '2026-02-04 05:29:21'),
(7, 10, 9, 6, 5.00, '', '1770190534_Untitled Diagram-Page-4.jpg', 'reklamo ko', '2026-02-04 07:32:34', NULL),
(8, 10, 9, 6, 5.00, 'in_progress', NULL, NULL, '2026-02-04 07:48:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `saved_skills`
--

CREATE TABLE `saved_skills` (
  `save_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT 'skill_default.jpg',
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`skill_id`, `provider_id`, `title`, `description`, `price`, `category`, `image`, `status`, `views`, `created_at`) VALUES
(2, 7, 'luto', 'aahhahahahahh', 1.00, 'Programming', '1770139103_WORKFLOW.jpg', 'active', 0, '2026-02-03 17:18:23'),
(3, 7, 'kaon', 'ahhhhhhhhhhhhhhhhh', 4.00, 'Programming', 'skill_default.jpg', 'active', 0, '2026-02-03 17:19:10'),
(4, 7, 'guitar', 'g', 1.00, 'Programming', '1770139331_025dc012-d9a3-4f11-9dea-c9b22240828a.jpg', 'active', 0, '2026-02-03 17:22:11'),
(5, 9, 'c++', 'magtuldlo ko og in ani guyss', 4.00, 'Programming', '1770139465_Screenshot 2025-10-09 100514.png', 'active', 0, '2026-02-03 17:24:25'),
(6, 9, 'php', 'php simple codes lng', 5.00, 'Programming', '1770139506_Screenshot 2025-10-10 162421.png', 'active', 0, '2026-02-03 17:25:06'),
(7, 10, 'guitar', 'hi i can help you learn guitar', 5.00, 'Programming', '1770140389_background.avif', 'active', 0, '2026-02-03 17:39:49'),
(8, 10, 'html', 'hi i cant teach html', 7.00, 'Programming', '1770177290_UseCaseDiagram_BarangayHealthMonitoringSystem_Finalized-Group1-thor-1.jpg', 'active', 0, '2026-02-04 03:54:50'),
(9, 10, 'english', 'hi i can teach english vocabolary', 6.00, 'Programming', '1770177325_background.avif', 'active', 0, '2026-02-04 03:55:25'),
(10, 10, 'guitarrrr', 'hwaiwqeq', 11.00, 'Programming', '1770191039_WORKFLOW.jpg', 'active', 0, '2026-02-04 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `skill_comments`
--

CREATE TABLE `skill_comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_comments`
--

INSERT INTO `skill_comments` (`comment_id`, `user_id`, `skill_id`, `comment_text`, `created_at`) VALUES
(2, 7, 2, 'ari namo', '2026-02-03 17:18:38'),
(3, 10, 6, 'hi boss', '2026-02-03 17:40:29'),
(4, 10, 6, 'pa request', '2026-02-03 17:40:34');

-- --------------------------------------------------------

--
-- Table structure for table `skill_likes`
--

CREATE TABLE `skill_likes` (
  `like_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_likes`
--

INSERT INTO `skill_likes` (`like_id`, `user_id`, `skill_id`) VALUES
(7, 7, 6),
(8, 7, 7),
(12, 9, 3),
(9, 9, 7),
(11, 9, 8),
(10, 9, 9),
(6, 10, 5),
(5, 10, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `status` enum('open','answered','closed') DEFAULT 'open',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `assigned_to` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`ticket_id`, `user_id`, `subject`, `status`, `priority`, `created_at`, `assigned_to`) VALUES
(1, 7, 'error', 'closed', 'medium', '2026-02-03 16:46:59', NULL),
(2, 7, 'error sa cions', 'closed', 'medium', '2026-02-03 18:11:48', 13),
(3, 7, 'sa ssm', 'closed', 'medium', '2026-02-03 18:12:04', 12),
(4, 10, 'coin error', 'open', 'medium', '2026-02-04 03:54:24', NULL),
(5, 9, 'hii', 'open', 'medium', '2026-02-04 03:58:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_replies`
--

CREATE TABLE `ticket_replies` (
  `reply_id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_replies`
--

INSERT INTO `ticket_replies` (`reply_id`, `ticket_id`, `sender_id`, `message`, `created_at`) VALUES
(1, 1, 7, 'ahah', '2026-02-03 16:46:59'),
(2, 1, 12, 'okay', '2026-02-03 17:59:43'),
(3, 1, 12, 'done na', '2026-02-03 17:59:54'),
(4, 1, 12, 'thanks for the concern', '2026-02-03 18:00:06'),
(5, 2, 7, 'pre', '2026-02-03 18:11:48'),
(6, 3, 7, 'help gar', '2026-02-03 18:12:04'),
(7, 2, 12, 'ohh smay error', '2026-02-03 18:13:44'),
(8, 2, 13, 'huhu', '2026-02-03 18:23:20'),
(9, 2, 13, 'okay sir thank you', '2026-02-04 03:53:33'),
(10, 2, 13, 'done fixing the rror', '2026-02-04 03:53:43'),
(11, 4, 10, 'hi my complain ako i cant change my acc cions', '2026-02-04 03:54:24'),
(12, 5, 9, 'hi', '2026-02-04 03:58:11'),
(13, 3, 12, 'oooo', '2026-02-04 07:40:50'),
(14, 3, 12, 'done', '2026-02-04 07:41:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','moderator','support') DEFAULT 'user',
  `coins` decimal(10,2) DEFAULT 50.00,
  `bio` text DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.jpg',
  `is_online` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `coins`, `bio`, `profile_pic`, `is_online`, `created_at`) VALUES
(7, 'user2@gmail.com', 'user2@gmail.com', '$2y$10$7G764ciRms0C5TI3zEfxsOWVcNqlmkmfnMUCgF8KA6kI2/2hpaIMq', 'user', 46.00, 'mata, kaon, katug', '1770139215_WIN_20251019_11_11_41_Pro.jpg', 0, '2026-02-03 16:43:43'),
(8, 'admin', 'admin@gmail.com', '$2y$10$/Oj1cmOoiVPyOSGzghgTueLPIyPeYPXf460tzDFUSn08uDDvzZNcO', 'admin', 50.00, NULL, 'default.jpg', 0, '2026-02-03 16:58:51'),
(9, 'user1@gmail.com', 'user1@gmail.com', '$2y$10$bPRLUuh9eztcEkz1.LthFOk.P05ntV2xPa//cvm10f0dPwy7jri46', 'user', 53.00, '', '1770139418_WIN_20251021_13_22_23_Pro.jpg', 0, '2026-02-03 17:23:10'),
(10, 'user3@gmail.com', 'user3@gmail.com', '$2y$10$XAy6m7RbbnRF8/tvwjWa8eARBJqS9GT75R/c8YDdZKJ7xRlhzg09y', 'user', 42.00, 'ako si user 3', '1770140326_WIN_20251020_21_38_55_Pro.jpg', 0, '2026-02-03 17:28:16'),
(11, 'mode@gmail.com', 'mode@gmail.com', '$2y$10$SR4GLE4XOj.Cs2ueOYZJ7OTzzBQvfbycQhc5ZnzbyuZjiuZ4OBqza', 'moderator', 50.00, NULL, 'default.jpg', 0, '2026-02-03 17:50:42'),
(12, 'support@gmail.com', 'support@gmail.com', '$2y$10$I1qmSkQk1dYxuz7FcvcLC.67WUk4CFhkeMF9Ehxb8xea3KPL9f4O6', 'support', 50.00, NULL, 'default.jpg', 0, '2026-02-03 17:52:35'),
(13, 'support2@gmail.com', 'support2@gmail.com', '$2y$10$EotNA85ttN5T6rdCaMPGTewT1i1/Dhc4gSmlC.4GN53QzBB7Ns7MK', 'support', 50.00, NULL, 'default.jpg', 0, '2026-02-03 18:16:00'),
(14, 'admin2@gmail.com', 'admin2@gmail.com', '$2y$10$wnybkiUb6rBTMqUhbcHCsOXhx1Pm0.9PtDT7Zv1iR6tDHwJSYuUQW', 'admin', 50.00, NULL, 'default.jpg', 0, '2026-02-03 18:50:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `coin_logs`
--
ALTER TABLE `coin_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notif_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `provider_id` (`provider_id`),
  ADD KEY `seeker_id` (`seeker_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `reporter_id` (`reporter_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `seeker_id` (`seeker_id`),
  ADD KEY `provider_id` (`provider_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `saved_skills`
--
ALTER TABLE `saved_skills`
  ADD PRIMARY KEY (`save_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `skill_comments`
--
ALTER TABLE `skill_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `skill_likes`
--
ALTER TABLE `skill_likes`
  ADD PRIMARY KEY (`like_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`skill_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  ADD PRIMARY KEY (`reply_id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `sender_id` (`sender_id`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `coin_logs`
--
ALTER TABLE `coin_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `saved_skills`
--
ALTER TABLE `saved_skills`
  MODIFY `save_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `skill_comments`
--
ALTER TABLE `skill_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `skill_likes`
--
ALTER TABLE `skill_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  MODIFY `reply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `coin_logs`
--
ALTER TABLE `coin_logs`
  ADD CONSTRAINT `coin_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`seeker_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`seeker_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requests_ibfk_3` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `saved_skills`
--
ALTER TABLE `saved_skills`
  ADD CONSTRAINT `saved_skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_skills_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `skill_comments`
--
ALTER TABLE `skill_comments`
  ADD CONSTRAINT `skill_comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `skill_comments_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `skill_likes`
--
ALTER TABLE `skill_likes`
  ADD CONSTRAINT `skill_likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `skill_likes_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  ADD CONSTRAINT `ticket_replies_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`ticket_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_replies_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
