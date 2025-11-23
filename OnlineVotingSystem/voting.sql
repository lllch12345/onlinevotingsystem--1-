-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2025-11-23 08:53:08
-- 伺服器版本： 10.4.32-MariaDB
-- PHP 版本： 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `voting`
--

-- --------------------------------------------------------

--
-- 資料表結構 `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `studentid` char(8) NOT NULL,
  `password` varchar(50) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `votes` int(11) NOT NULL,
  `info` text DEFAULT NULL,
  `pool_id` int(11) DEFAULT NULL,
  `voted_pool` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `voted_group` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `user`
--

INSERT INTO `user` (`id`, `name`, `studentid`, `password`, `photo`, `role`, `votes`, `info`, `pool_id`, `voted_pool`, `status`, `voted_group`) VALUES
(20, 'demo 2', '11111111', '123', '', 1, 0, NULL, NULL, NULL, 0, 0),
(21, 'v1', '1', 'v1', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 1, 0, NULL, NULL, NULL, 0, 0),
(23, 'Admin', 'admin001', 'admin123', 'admin.png', 0, 0, NULL, NULL, NULL, 0, 0),
(24, 'Admin', '99999999', 'admin123', 'admin.png', 0, 0, NULL, NULL, NULL, 0, 0),
(25, 'Admin', '99999999', 'admin123', 'admin.png', 0, 0, NULL, NULL, NULL, 0, 0),
(26, 'v2', '2', 'v2', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 1, 0, NULL, NULL, NULL, 0, 0),
(34, 'vvv123', '123456', '123456', 'Face-smile.svg.png', 1, 0, NULL, NULL, NULL, 0, 0),
(36, '1123', '123', '123', 'Face-smile.svg.png', 1, 0, NULL, NULL, 2, 0, 0),
(45, 'Smile 1', '', '', 'smile1.png', 2, 3, 'Smile 1', 3, NULL, 0, 0),
(46, 'Smile 2', '', '', 'smile2.png', 2, 2, 'Smile 2', 3, NULL, 0, 0),
(47, 'Smile 3', '', '', 'smile3.png', 2, 0, 'Smile 3', 3, NULL, 0, 0),
(48, 'Smile 4', '', '', 'smile4.jpg', 2, 4, 'Smile 4', 4, NULL, 0, 0),
(49, 'Smile 5', '', '', 'smile5.webp', 2, 2, 'Smile 5', 4, NULL, 0, 0),
(51, 'u1', '111', '111', 'smile1.png', 1, 0, NULL, NULL, NULL, 0, 0),
(52, '123456', '123456', '123456', 'smile1.png', 1, 0, NULL, NULL, NULL, 0, 0),
(62, '12', '12', '12', 'smile1.png', 1, 0, NULL, NULL, NULL, 0, 0);

-- --------------------------------------------------------

--
-- 資料表結構 `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `pool_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `pool_id`) VALUES
(1, 36, 14, 1),
(2, 36, 44, 2);

-- --------------------------------------------------------

--
-- 資料表結構 `vote_record`
--

CREATE TABLE `vote_record` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `pool_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `vote_record`
--

INSERT INTO `vote_record` (`id`, `voter_id`, `candidate_id`, `pool_id`, `created_at`) VALUES
(11, 51, 48, 4, '2025-11-23 07:01:38'),
(13, 19, 45, 3, '2025-11-23 07:03:45'),
(14, 20, 45, 3, '2025-11-23 07:03:53'),
(15, 21, 46, 3, '2025-11-23 07:04:00'),
(16, 26, 45, 3, '2025-11-23 07:04:27'),
(17, 26, 49, 4, '2025-11-23 07:04:28'),
(18, 34, 46, 3, '2025-11-23 07:04:52'),
(19, 34, 48, 4, '2025-11-23 07:04:53'),
(34, 58, 49, 4, '2025-11-23 07:25:21'),
(37, 61, 48, 4, '2025-11-23 07:39:04'),
(41, 62, 48, 4, '2025-11-23 07:52:33');

-- --------------------------------------------------------

--
-- 資料表結構 `voting_pool`
--

CREATE TABLE `voting_pool` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `voting_pool`
--

INSERT INTO `voting_pool` (`id`, `title`, `description`) VALUES
(3, 'Pool 1', 'Auto created'),
(4, 'Pool 2', 'Auto created');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vote` (`voter_id`,`pool_id`);

--
-- 資料表索引 `vote_record`
--
ALTER TABLE `vote_record`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `voting_pool`
--
ALTER TABLE `voting_pool`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `vote_record`
--
ALTER TABLE `vote_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `voting_pool`
--
ALTER TABLE `voting_pool`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
