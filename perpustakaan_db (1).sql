-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 04:38 PM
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
-- Database: `perpustakaan_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `category` varchar(100) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `stock`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Pemrograman Web dengan PHP', 'Budi Raharjo', '978-979-29-0001-1', 'Teknologi', 4, 'Buku panduan lengkap pemrograman web menggunakan PHP', '2025-06-24 13:45:25', '2025-06-24 06:10:49'),
(2, 'Database MySQL untuk Pemula', 'Siti Nurhaliza', '978-979-29-0002-8', 'Teknologi', 3, 'Panduan belajar database MySQL dari dasar', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(3, 'Algoritma dan Struktur Data', 'Ahmad Dahlan', '978-979-29-0003-5', 'Komputer', 3, 'Konsep dasar algoritma dan struktur data', '2025-06-24 13:45:25', '2025-06-24 06:17:06'),
(4, 'Sejarah Indonesia Modern', 'Dr. Soekarno', '978-979-29-0004-2', 'Sejarah', 2, 'Sejarah perkembangan Indonesia di era modern', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(5, 'Matematika Diskrit', 'Prof. Habibie', '978-979-29-0005-9', 'Matematika', 4, 'Dasar-dasar matematika diskrit untuk ilmu komputer', '2025-06-24 13:45:25', '2025-06-24 06:26:25'),
(6, 'Bahasa Indonesia yang Baik dan Benar', 'Taufiq Ismail', '978-979-29-0006-6', 'Bahasa', 1, 'Panduan penggunaan bahasa Indonesia yang tepat', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(7, 'Fisika Dasar', 'Dr. Einstein', '978-979-29-0007-3', 'Sains', 3, 'Konsep dasar fisika untuk tingkat universitas', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(8, 'Ekonomi Mikro', 'Adam Smith', '978-979-29-0008-0', 'Ekonomi', 4, 'Teori ekonomi mikro dan aplikasinya', '2025-06-24 13:45:25', '2025-06-24 13:45:25');

-- --------------------------------------------------------

--
-- Stand-in structure for view `library_statistics`
-- (See below for the actual view)
--
CREATE TABLE `library_statistics` (
`total_books` bigint(21)
,`total_users` bigint(21)
,`total_borrowed` bigint(21)
,`total_overdue` bigint(21)
,`low_stock_books` bigint(21)
,`total_book_copies` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `book_id` int(11) UNSIGNED NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
  `fine_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `book_id`, `borrow_date`, `due_date`, `return_date`, `status`, `fine_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 1, '2024-06-01', '2024-06-08', '2024-06-07', 'returned', 0.00, 'Buku dikembalikan dalam kondisi baik', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(3, 3, 3, '2024-06-15', '2024-06-22', '2024-06-24', 'returned', 2000.00, 'Terlambat 2 hari', '2025-06-24 13:45:25', '2025-06-24 13:45:25'),
(5, 5, 1, '2025-06-24', '2025-07-01', NULL, 'borrowed', 0.00, '', '2025-06-24 06:10:49', '2025-06-24 06:10:49'),
(7, 5, 3, '2025-06-24', '2025-06-25', NULL, 'borrowed', 0.00, '', '2025-06-24 06:17:06', '2025-06-24 06:17:06'),
(8, 5, 5, '2025-06-24', '2025-07-01', NULL, 'borrowed', 0.00, '', '2025-06-24 06:26:25', '2025-06-24 06:26:25');

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `update_overdue_status` BEFORE UPDATE ON `transactions` FOR EACH ROW BEGIN
    IF NEW.status = 'borrowed' AND NEW.due_date < CURDATE() THEN
        SET NEW.status = 'overdue';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `transaction_details`
-- (See below for the actual view)
--
CREATE TABLE `transaction_details` (
`id` int(11) unsigned
,`borrow_date` date
,`due_date` date
,`return_date` date
,`status` enum('borrowed','returned','overdue')
,`fine_amount` decimal(10,2)
,`notes` text
,`username` varchar(50)
,`email` varchar(100)
,`role` enum('admin','librarian','member')
,`title` varchar(255)
,`author` varchar(255)
,`isbn` varchar(20)
,`category` varchar(100)
,`current_status` varchar(8)
,`calculated_fine` decimal(12,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','librarian','member') NOT NULL DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@perpustakaan.com', '$2y$10$EJKSyx6uPFQnXRmO0ZzuUesmqWTFQ75LnErUOTrV./Dz3738mdYzO', 'admin', '2025-06-24 13:45:25', '2025-06-24 06:36:59'),
(2, 'librarian', 'librarian@perpustakaan.com', '$2y$10$Y5jVPmb1EWAXyN5GapGWVeQyxGugj2LuohmVeafbfSB4L9EInIeMO', 'librarian', '2025-06-24 13:45:25', '2025-06-24 06:36:59'),
(3, 'member1', 'member1@email.com', '$2y$10$pHvaibE9uj2IwXYLGXozN..a/4fuUkNlgUxTiBrfeD.3MDkccXHY.', 'member', '2025-06-24 13:45:25', '2025-06-24 06:36:59'),
(5, 'tino', 'tino@gmail.com', '$2y$10$Z1jNtvEAoheZArnwFHDGHOLgFMT7Cg36048Q0ymf5DsUBHdEPV3QC', 'member', '2025-06-24 06:10:28', '2025-06-24 06:10:28');

-- --------------------------------------------------------

--
-- Structure for view `library_statistics`
--
DROP TABLE IF EXISTS `library_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `library_statistics`  AS SELECT (select count(0) from `books`) AS `total_books`, (select count(0) from `users` where `users`.`role` <> 'admin') AS `total_users`, (select count(0) from `transactions` where `transactions`.`status` = 'borrowed') AS `total_borrowed`, (select count(0) from `transactions` where `transactions`.`status` = 'borrowed' and `transactions`.`due_date` < curdate()) AS `total_overdue`, (select count(0) from `books` where `books`.`stock` <= 2) AS `low_stock_books`, (select sum(`books`.`stock`) from `books`) AS `total_book_copies` ;

-- --------------------------------------------------------

--
-- Structure for view `transaction_details`
--
DROP TABLE IF EXISTS `transaction_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `transaction_details`  AS SELECT `t`.`id` AS `id`, `t`.`borrow_date` AS `borrow_date`, `t`.`due_date` AS `due_date`, `t`.`return_date` AS `return_date`, `t`.`status` AS `status`, `t`.`fine_amount` AS `fine_amount`, `t`.`notes` AS `notes`, `u`.`username` AS `username`, `u`.`email` AS `email`, `u`.`role` AS `role`, `b`.`title` AS `title`, `b`.`author` AS `author`, `b`.`isbn` AS `isbn`, `b`.`category` AS `category`, CASE WHEN `t`.`status` = 'borrowed' AND `t`.`due_date` < curdate() THEN 'overdue' ELSE `t`.`status` END AS `current_status`, CASE WHEN `t`.`status` = 'borrowed' AND `t`.`due_date` < curdate() THEN (to_days(curdate()) - to_days(`t`.`due_date`)) * 1000 ELSE `t`.`fine_amount` END AS `calculated_fine` FROM ((`transactions` `t` join `users` `u` on(`t`.`user_id` = `u`.`id`)) join `books` `b` on(`t`.`book_id` = `b`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `idx_title` (`title`),
  ADD KEY `idx_author` (`author`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_stock` (`stock`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaction_user` (`user_id`),
  ADD KEY `fk_transaction_book` (`book_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_borrow_date` (`borrow_date`),
  ADD KEY `idx_due_date` (`due_date`),
  ADD KEY `idx_return_date` (`return_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transaction_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaction_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
