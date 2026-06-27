-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 09, 2023 at 10:48 AM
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
-- Database: `dcs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `Admin_Name` varchar(100) NOT NULL,
  `Admin_Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`Admin_Name`, `Admin_Password`) VALUES
('bhargav', '123'),
('sudhir', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `msn_bvngr`
--

CREATE TABLE `msn_bvngr` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(20) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_bvngr`
--

INSERT INTO `msn_bvngr` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'Prajapati Bhargavkumar Kanubhai', '9426069355', 'bhargav19503@gmail.com', '2023-04-13T15:50', 'Bhavnagar_to_mehsana', 'SUV', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `msn_dwk`
--

CREATE TABLE `msn_dwk` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(20) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_dwk`
--

INSERT INTO `msn_dwk` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'Prajapati Bhargavkumar', '9426069355', 'bhargav19503@gmail.com', '2023-04-19T10:45', 'Mehsana_To_Dwarka', 'Mini-van', 'cash'),
(7, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-13T21:08', 'Mehsana_To_Dwarka', 'Economy or Compact', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `msn_jnd`
--

CREATE TABLE `msn_jnd` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(20) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_jnd`
--

INSERT INTO `msn_jnd` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'Prajapati Bhargavkumar Kanubhai', '9426069355', 'bhargav19503@gmail.com', '2023-04-22T15:33', 'Mehsana_To_Junagadh', 'Economy or Compact', 'cash'),
(2, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-14T21:12', 'Mehsana_To_Junagadh', 'Sedan', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `msn_ranuja`
--

CREATE TABLE `msn_ranuja` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(20) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_ranuja`
--

INSERT INTO `msn_ranuja` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'BHARGAV', '1234567890', 'bhargav19503@gmail.com', '2023-04-15T16:22', 'Mehsana_To_Ranuja', 'Sedan', 'cash'),
(2, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-14T21:10', 'Ranuja_to_mehsana', 'Luxury', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `msn_smnth`
--

CREATE TABLE `msn_smnth` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(25) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_smnth`
--

INSERT INTO `msn_smnth` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'Prajapati Bhargavkumar', '9426069355', 'bhargav19503@gmail.com', '2023-04-09T13:37', 'Mehsana_To_Somnath', 'Luxury', 'cash'),
(4, 'rudra', '111222331', 'rudra07@gmail.com', '2023-04-14T14:55', 'Mehsana_To_Somnath', 'Sedan', 'cash'),
(5, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-15T21:06', 'Mehsana_To_Somnath', 'Luxury', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `msn_ujn`
--

CREATE TABLE `msn_ujn` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `date_time` varchar(20) NOT NULL,
  `route_type` varchar(100) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msn_ujn`
--

INSERT INTO `msn_ujn` (`id`, `name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES
(1, 'Prajapati Bhargavkumar Kanubhai', '9426069355', 'bhargav19503@gmail.com', '2023-04-09T16:05', 'Mehsana_To_Ujjain', 'Luxury', 'cash'),
(2, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-14T21:14', 'Ujjain_to_mehsana', 'SUV', 'cash'),
(3, 'sudhir', '111', 'sudhir@gmail.com', '2023-04-14T21:15', 'Mehsana_To_Ujjain', 'SUV', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `registered_users`
--

CREATE TABLE `registered_users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registered_users`
--

INSERT INTO `registered_users` (`id`, `full_name`, `username`, `email`, `password`) VALUES
(1, 'bhargav', 'bhargav123', 'bhargav19503@gmail.com', '123'),
(6, 'demo', 'demo', 'demo@gmail.com', '$2y$10$ZN.ywBr62PNM.KS1WCp8DeUnflX1X70ENo0gK96qdblRcddfzotfu');

-- --------------------------------------------------------

--
-- Table structure for table `taxi_booking_form`
--

CREATE TABLE `taxi_booking_form` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` varchar(25) NOT NULL,
  `time` varchar(25) NOT NULL,
  `trip_type` varchar(25) NOT NULL,
  `car_type` varchar(25) NOT NULL,
  `pick_up_location` varchar(100) NOT NULL,
  `drop_location` varchar(100) NOT NULL,
  `payment_method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taxi_booking_form`
--

INSERT INTO `taxi_booking_form` (`id`, `name`, `phone_number`, `email`, `date`, `time`, `trip_type`, `car_type`, `pick_up_location`, `drop_location`, `payment_method`) VALUES
(1, 'BHARGAV', '9426069355', 'bhargav19503@gmail.com', '2023-03-30', '12:06', 'oneway', 'Luxury', 'Mehsana', 'Dwarka', 'cash'),
(10, 'raval dhaval', '1234567890', 'dhaval@gmail.com', '2023-04-07', '15:28', 'round_trip', 'SUV', 'mansa', 'mehsana', 'cash'),
(13, 'user', '111111', 'user@gmail.com', '2023-04-13', '23:41', 'round_trip', 'Sedan', 'u', 's', 'cash'),
(14, 'user 2', '111111', 'user@gmail.com', '2023-04-13', '23:41', 'round_trip', 'Sedan', 'u', 's', 'cash'),
(15, 'a', '1', 'a@gmail.com', '2023-04-21', '20:46', 'round_trip', 'Economy or Compact', 'k', 'm', 'cash'),
(16, 'don', '333', 'don@gmail.com', '2023-04-09', '20:53', 'oneway', 'Economy or Compact', 'd', 'a', 'cash'),
(17, 'BHARGAV', '1111', 'bhargav19503@gmail.com', '2023-04-14', '23:24', 'round_trip', 'SUV', 'b', 'k', 'cash');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `msn_bvngr`
--
ALTER TABLE `msn_bvngr`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msn_dwk`
--
ALTER TABLE `msn_dwk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msn_jnd`
--
ALTER TABLE `msn_jnd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msn_ranuja`
--
ALTER TABLE `msn_ranuja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msn_smnth`
--
ALTER TABLE `msn_smnth`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msn_ujn`
--
ALTER TABLE `msn_ujn`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registered_users`
--
ALTER TABLE `registered_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taxi_booking_form`
--
ALTER TABLE `taxi_booking_form`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `msn_bvngr`
--
ALTER TABLE `msn_bvngr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `msn_dwk`
--
ALTER TABLE `msn_dwk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `msn_jnd`
--
ALTER TABLE `msn_jnd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `msn_ranuja`
--
ALTER TABLE `msn_ranuja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `msn_smnth`
--
ALTER TABLE `msn_smnth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `msn_ujn`
--
ALTER TABLE `msn_ujn`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registered_users`
--
ALTER TABLE `registered_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `taxi_booking_form`
--
ALTER TABLE `taxi_booking_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
