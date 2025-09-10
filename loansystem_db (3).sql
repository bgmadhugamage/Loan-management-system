-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 03:10 PM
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
-- Database: `loansystem_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `loan_applications`
--

CREATE TABLE `loan_applications` (
  `id` int(11) NOT NULL,
  `loan_id` varchar(10) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `paysheet` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_applications`
--

INSERT INTO `loan_applications` (`id`, `loan_id`, `name`, `email`, `tel`, `occupation`, `salary`, `paysheet`, `created_at`) VALUES
(1, NULL, 'madhu', 'bgmadhugamage23@gmail.com', '0740538875', 'docter', 200000.00, 'f3c9db8b7ae1e2ce_1757152485.pdf', '2025-09-06 09:54:45'),
(88, NULL, 'madhubha', 'bgmadhugamage23@gmail.com', '0740538875', 'teacher', 200000.00, 'a11cd8ffbcf4b3ed_1757161781.pdf', '2025-09-06 12:29:41'),
(89, NULL, 'lakmali', 'lakmali@gmail.com', '0717203876', 'docter', 200000.00, '2309be2dcd6b8792_1757161801.pdf', '2025-09-06 12:30:01'),
(90, NULL, 'lakmal', 'lakmal@gmail.com', '0717203876', 'software developer', 300000.00, 'b10c8258159270ed_1757161829.pdf', '2025-09-06 12:30:29'),
(91, NULL, 'Heshani  Kaushalya', 'heshani123@gmail.com', '0713456782', 'lecture', 50000.00, 'c6cfbcb413308931_1757165266.pdf', '2025-09-06 13:27:46'),
(92, NULL, 'lakmali gamage', 'lakmali123@gmail.com', '0763456721', 'driver', 10000.00, 'ef411ba1dcc85169_1757165441.pdf', '2025-09-06 13:30:41'),
(93, NULL, 'vidushi gamage', 'vidushi123@gmail.com', '0765423154', 'manager', 20000.00, 'bc57cab4bb3a911c_1757172646.pdf', '2025-09-06 15:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

CREATE TABLE `manager` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`id`, `name`, `password`) VALUES
(0, 'manager', '12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_id` (`loan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `loan_applications`
--
ALTER TABLE `loan_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
