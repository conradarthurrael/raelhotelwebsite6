-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 02:28 AM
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
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `room_no` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `booking_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `room_no`, `price`, `booking_status`) VALUES
(1, 1, 260, 'Unavailable'),
(2, 2, 260, 'Available'),
(3, 5, 1360, 'Unavailable'),
(4, 6, 250, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `hotel_id` int(11) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `hotel_location` varchar(255) NOT NULL,
  `hotel_class` varchar(255) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`hotel_id`, `hotel_name`, `hotel_location`, `hotel_class`, `date_created`) VALUES
(1, 'Galvin\'s Hotel', 'San Francisco California', 'Business Class', '2026-01-30'),
(3, 'Pandora Wonderland', 'Tel Aviv Israel', 'A Class', '2026-02-19'),
(4, 'Dorido Paradise', 'Denver Colorado', 'A Class', '2026-02-20'),
(5, 'Atlantic Paradise', 'San Francisco California', 'Royal Class', '2026-02-20');

-- --------------------------------------------------------

--
-- Table structure for table `hotelusers`
--

CREATE TABLE `hotelusers` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contactno` int(11) NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotelusers`
--

INSERT INTO `hotelusers` (`user_id`, `name`, `email`, `password`, `age`, `sex`, `address`, `contactno`, `user_type`, `date_of_birth`, `status`) VALUES
(1, 'Harold N. Osbourne', 'haroldosbourne@email.com', '1234', 26, 'Male', 'Unknown', 1859685768, 'guest', '1998-05-06', 'approved'),
(2, 'Conrad Arthur A. Rael', 'conradarthurrael@email.com', '1234', 24, 'Male', 'Unknown', 1849586897, 'manager', '2001-05-28', 'approved'),
(3, 'Mikaela S. Connell', 'mikaelaconnell@email.com', '1234', 24, 'female', 'unknown', 1857485768, 'manager', '2001-05-29', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_no` int(11) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `room_floor` varchar(255) NOT NULL,
  `room_status` varchar(255) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `datehotel_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_no`, `room_name`, `room_floor`, `room_status`, `hotel_id`, `datehotel_created`) VALUES
(1, 'Room1', '1st floor', 'Normal', 1, '2026-01-30 12:44:01'),
(2, 'Room2', '1st floor', 'Normal', 1, '2026-01-30 12:44:16'),
(5, 'Room5', '1st floor', 'Normal', 1, '2026-01-30 13:11:36'),
(6, 'Room1', '1st floor', 'Normal', 3, '2026-02-19 12:52:28'),
(7, 'Room1', '1st floor', 'Normal', 4, '2026-02-20 12:49:45'),
(8, 'Room1', '1st floor', 'Normal', 5, '2026-02-20 12:50:04');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `card_number` int(11) NOT NULL,
  `card_pin` int(11) NOT NULL,
  `transaction_date` datetime DEFAULT current_timestamp(),
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `booking_id`, `card_number`, `card_pin`, `transaction_date`, `status`) VALUES
(2, 1, 1, 2147483647, 1234, '2026-02-20 12:03:43', 'SOLD');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `room_no` (`room_no`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `hotelusers`
--
ALTER TABLE `hotelusers`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_no`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotelusers`
--
ALTER TABLE `hotelusers`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`room_no`) REFERENCES `rooms` (`room_no`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`hotel_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `hotelusers` (`user_id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
