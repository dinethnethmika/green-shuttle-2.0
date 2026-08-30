-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 30, 2026 at 04:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `green_shuttle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL DEFAULT 'admin@greenshuttle.com'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`) VALUES
(1, 'admin', '123', 'admin@greenshuttle.com');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'confirmed',
  `payment_status` varchar(20) DEFAULT 'Unpaid',
  `payment_method` varchar(20) DEFAULT 'Cash',
  `ticket_code` varchar(20) DEFAULT NULL,
  `drop_off_point` varchar(100) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `student_id`, `driver_id`, `booking_date`, `status`, `payment_status`, `payment_method`, `ticket_code`, `drop_off_point`, `paid_amount`) VALUES
(1, 1, 1, '2025-12-14', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(2, 1, 1, '2025-12-17', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(3, 1, 2, '2025-12-15', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(4, 2, 2, '2025-12-15', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(5, 3, 2, '2025-12-15', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(6, 3, 2, '2025-12-16', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(7, 3, 2, '2025-12-16', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(8, 3, 3, '2025-12-16', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(9, 3, 3, '2025-12-16', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(10, 3, 3, '2025-12-17', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(11, 3, 1, '2025-12-18', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(12, 3, 3, '2025-12-19', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(13, 3, 2, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(14, 1, 2, '2026-01-13', 'cancelled', 'Unpaid', 'Cash', NULL, NULL, NULL),
(15, 3, 2, '2026-01-15', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(16, 1, 2, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-6108', NULL, NULL),
(17, 1, 2, '2026-01-17', 'confirmed', 'Unpaid', 'Cash', 'TKT-4854', NULL, NULL),
(18, 1, 2, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-6972', NULL, NULL),
(19, 1, 1, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-4726', NULL, NULL),
(20, 1, 2, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-3816', NULL, NULL),
(21, 1, 2, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-4833', NULL, NULL),
(22, 3, 3, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-9331', NULL, NULL),
(23, 3, 2, '2026-01-17', 'confirmed', 'Paid', 'Online', 'TKT-1582', NULL, NULL),
(24, 3, 2, '2026-01-19', 'confirmed', 'Unpaid', 'Cash', 'TKT-6369', NULL, NULL),
(25, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(26, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL),
(27, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', 'TKT-2503', NULL, NULL),
(28, 1, 2, '2026-01-21', 'confirmed', 'Paid', 'Online', 'TKT-4563', NULL, NULL),
(29, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', 'TKT-5505', NULL, NULL),
(30, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', 'TKT-5885', NULL, NULL),
(31, 1, 3, '2026-01-22', 'confirmed', 'Paid', 'Online', 'TKT-7284', NULL, NULL),
(32, 1, 2, '2026-01-21', 'confirmed', 'Paid', 'Online', 'TKT-3159', NULL, NULL),
(33, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', 'TKT-2748', NULL, NULL),
(34, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', 'TKT-2445', NULL, NULL),
(35, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', 'TKT-4566', NULL, NULL),
(36, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', 'TKT-7339', NULL, NULL),
(37, 1, 2, '2026-01-21', 'confirmed', 'Paid', 'Online', 'TKT-7972', NULL, NULL),
(38, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', 'TKT-8712', NULL, NULL),
(39, 1, 2, '2026-01-21', 'confirmed', 'Paid', 'Online', 'TKT-5436', NULL, NULL),
(40, 1, 3, '2026-01-22', 'confirmed', 'Unpaid', 'Cash', 'TKT-1557', NULL, NULL),
(41, 1, 2, '2026-01-21', 'confirmed', 'Unpaid', 'Cash', 'TKT-5652', NULL, NULL),
(42, 1, 2, '2026-01-22', 'confirmed', 'Paid', 'Online', 'TKT-7951', NULL, NULL),
(43, 1, 2, '2026-01-22', 'confirmed', 'Paid', 'Online', 'TKT-9189', 'End Route', 180.00),
(44, 1, 2, '2026-01-24', 'cancelled', 'Unpaid', 'Cash', 'TKT-7697', 'End Route', 180.00),
(45, 1, 2, '2026-01-25', 'cancelled', 'Unpaid', 'Cash', 'TKT-9907', 'End Route', 180.00),
(46, 1, 2, '2026-01-25', 'confirmed', 'Unpaid', 'Cash', 'TKT-8400', 'End Route', 180.00),
(47, 3, 2, '2026-08-28', 'confirmed', 'Unpaid', 'Cash', 'TKT-3545', NULL, NULL),
(48, 3, 2, '2026-08-28', 'confirmed', 'Unpaid', 'Cash', 'TKT-7733', NULL, NULL),
(49, 3, 2, '2026-08-28', 'confirmed', 'Unpaid', 'Cash', 'TKT-4266', NULL, NULL),
(50, 3, 2, '2026-08-29', 'cancelled', 'Unpaid', 'Cash', 'TKT-9725', NULL, NULL),
(51, 3, 2, '2026-08-29', 'cancelled', 'Unpaid', 'Cash', 'TKT-8004', NULL, NULL),
(52, 3, 1, '2026-08-29', 'cancelled', 'Unpaid', 'Cash', 'TKT-8727', NULL, NULL),
(53, 3, 5, '2026-08-29', 'confirmed', 'Unpaid', 'Cash', 'TKT-8186', NULL, NULL),
(54, 3, 1, '2026-08-29', 'confirmed', 'Unpaid', 'Cash', 'TKT-7726', NULL, NULL),
(56, 5, 13, '2026-08-29', 'cancelled', 'Unpaid', 'Cash', 'TKT-6541', NULL, NULL),
(57, 5, 13, '2026-08-30', 'cancelled', 'Unpaid', 'Cash', 'TKT-6744', NULL, NULL),
(59, 5, 13, '2026-08-30', 'cancelled', 'Unpaid', 'Cash', 'TKT-6989', NULL, NULL),
(60, 5, 6, '2026-08-31', 'confirmed', 'Unpaid', 'Cash', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `route_from` varchar(100) NOT NULL,
  `route_to` varchar(100) NOT NULL,
  `departure_time` time NOT NULL,
  `total_seats` int(11) NOT NULL DEFAULT 40,
  `ticket_price` decimal(10,2) DEFAULT 150.00,
  `nic_number` varchar(20) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `emergency_name` varchar(100) DEFAULT NULL,
  `emergency_phone` varchar(20) DEFAULT NULL,
  `alt_driver_details` text DEFAULT NULL,
  `current_child_count` int(11) DEFAULT 0,
  `route_cities` text DEFAULT NULL,
  `availability_time` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `stop_1` varchar(100) DEFAULT NULL,
  `price_1` decimal(10,2) DEFAULT NULL,
  `stop_2` varchar(100) DEFAULT NULL,
  `price_2` decimal(10,2) DEFAULT NULL,
  `stop_3` varchar(100) DEFAULT NULL,
  `price_3` decimal(10,2) DEFAULT NULL,
  `stop_4` varchar(100) DEFAULT NULL,
  `price_4` decimal(10,2) DEFAULT NULL,
  `stop_5` varchar(100) DEFAULT NULL,
  `price_5` decimal(10,2) DEFAULT NULL,
  `driver_role` varchar(20) DEFAULT 'driver',
  `licence_photo` varchar(255) DEFAULT NULL,
  `driver_photo` varchar(255) DEFAULT NULL,
  `time_morning_start` time DEFAULT NULL,
  `time_morning_arrival` time DEFAULT NULL,
  `time_afternoon_start` time DEFAULT NULL,
  `time_afternoon_arrival` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `bus_number`, `password`, `email`, `mobile_number`, `route_from`, `route_to`, `departure_time`, `total_seats`, `ticket_price`, `nic_number`, `whatsapp_number`, `emergency_name`, `emergency_phone`, `alt_driver_details`, `current_child_count`, `route_cities`, `availability_time`, `status`, `stop_1`, `price_1`, `stop_2`, `price_2`, `stop_3`, `price_3`, `stop_4`, `price_4`, `stop_5`, `price_5`, `driver_role`, `licence_photo`, `driver_photo`, `time_morning_start`, `time_morning_arrival`, `time_afternoon_start`, `time_afternoon_arrival`) VALUES
(1, 'Saman Perera', 'NB-1234', '1234', 'driver@test.com', '0771234567', 'Kandy', 'Main Gate', '07:30:00', 40, 150.00, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'driver', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'dineth', 'nd - 1111', '1212', 'dnethmika9@gmail.com', '0712345678', 'Mathugama', 'Main Gate', '20:56:00', 40, 180.00, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'driver', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'nilaksha chathuranga ', 'NB-7777', 'qwer1234', 'qwer1@gmail.com', '1234566787', 'Kadawatha', 'Main Gate', '00:00:00', 40, 400.00, '200331813664', '1111111111', 'dineth nethmika', '12345678', 'bfcgfc - 46447', 20, 'matugama , sfgnvjvnb , gfgfcb', NULL, '0', 'chfchg', 345.00, 'ytfhc', 543.00, '', 0.00, '', 0.00, '', 0.00, 'driver', 'uploads/1769264912_licence.png', 'uploads/1769264912_photo.png', '19:57:00', '20:57:00', '07:57:00', '08:57:00'),
(13, 'Amal Perera', 'NB-1234', '123123', 'nethmikadineth6@gmail.com', '0735683348', 'Mathugama', 'Main Gate', '00:00:00', 40, 500.00, '200987262525', '1111111111', 'dineth nethmika', '1234567898', 'vrthfbfgn', 20, 'matugama - dodangoda - makubura - nsbm', NULL, 'active', '', 0.00, '', 0.00, '', 0.00, '', 0.00, '', 0.00, 'driver', 'uploads/1788016092_licence.jpg', 'uploads/1788016092_photo.jpg', '08:33:00', '09:33:00', '18:33:00', '19:33:00'),
(14, 'Piyal Perera', 'NB-1234', '098890', 'pkdnethmika@gmail.com', '0735683348', 'Mathugama', 'Main Gate', '00:00:00', 40, 500.00, '200987262525', '0714455646', 'dineth nethmika', '12345678', '', 20, 'matugama - dodangoda - makubura - nsbm', NULL, 'active', '', 0.00, '', 0.00, '', 0.00, '', 0.00, '', 0.00, 'driver', 'uploads/1788026071_licence.jpg', 'uploads/1788026071_photo.jpg', '11:23:00', '00:24:00', '23:24:00', '12:24:00');

-- --------------------------------------------------------

--
-- Table structure for table `event_buses`
--

CREATE TABLE `event_buses` (
  `id` int(11) NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `route` varchar(100) NOT NULL,
  `driver_name` varchar(100) NOT NULL,
  `driver_phone` varchar(20) NOT NULL,
  `bus_stand` varchar(100) NOT NULL,
  `event_date` date NOT NULL,
  `departure_time` time NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `ticket_price` decimal(10,2) DEFAULT 200.00,
  `total_seats` int(11) NOT NULL DEFAULT 45,
  `destination` varchar(100) DEFAULT 'Main Campus'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_buses`
--

INSERT INTO `event_buses` (`id`, `bus_number`, `route`, `driver_name`, `driver_phone`, `bus_stand`, `event_date`, `departure_time`, `contact_email`, `ticket_price`, `total_seats`, `destination`) VALUES
(2, 'dn - 1234', 'ambare', 'dineth', '123456789', 'main gate', '2026-01-21', '22:00:00', 'dnethmika9@gmail.com', 500.00, 45, 'Main Campus'),
(3, 'dn - 1234', 'ambare', 'yohani', '12345667', 'main gate', '2026-01-22', '22:02:00', 'yohaniranawaka63@gmail.com', 500.00, 45, 'Main Campus'),
(6, 'NB-1234', 'Green Fiesta', 'Amal', '07876764534', 'Main Gate ', '2026-08-31', '23:11:00', 'pkdnethmika@gmail.com', 500.00, 45, 'Matugama');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `student_id`, `driver_id`, `rating`, `comment`) VALUES
(1, 1, 2, 5, 'you are soo good'),
(2, 3, 2, 5, 'good');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `start_location` varchar(100) NOT NULL,
  `end_location` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `start_location`, `end_location`) VALUES
(1, 'Kandy', 'Colombo'),
(2, 'Galle', 'Matara'),
(3, 'Main Gate', 'Science Complex'),
(4, 'Hostels', 'Main Gate'),
(5, 'Mathugama', 'Main Gate'),
(6, 'Maathara', 'Main Gate'),
(7, 'Mathara', 'Main Gate');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `faculty` varchar(100) NOT NULL,
  `batch` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `student_id`, `email`, `password`, `mobile_number`, `faculty`, `batch`) VALUES
(1, 'John Doe', 'S001', 'student@test.com', '1234', '0712345678', 'Computing', '22.1'),
(2, 'nethmika', '36704', 'pkdnethmika@students.nsbm.ac.lk', '1313', '0719878324', 'Computing', '25.1'),
(3, 'Dineth', '34567', 'asdf@gmail.com', '4321', '0712345678', 'Computing', '25.1'),
(5, 'Nethmika', '111111', 'dnethmika9@gmail.com', '121212', '12354567', 'Computing', '25.1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_buses`
--
ALTER TABLE `event_buses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `event_buses`
--
ALTER TABLE `event_buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
