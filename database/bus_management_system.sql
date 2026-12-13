-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 05:50 PM
-- Server version: 5.6.17-log
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bus_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Administrator', 'admin@bus.com', 'Nami@4696', '2026-12-10 13:45:52');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `passenger_phone` varchar(20) NOT NULL,
  `travel_date` date NOT NULL,
  `seats` int(11) NOT NULL DEFAULT '1',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Pending','Paid') DEFAULT 'Pending',
  `payment_method` varchar(30) NOT NULL DEFAULT 'Cash at Counter',
  `booking_status` enum('Booked','Cancelled') DEFAULT 'Booked',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_no` (`ticket_no`),
  KEY `user_id` (`user_id`),
  KEY `bus_id` (`bus_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `ticket_no`, `user_id`, `bus_id`, `passenger_name`, `passenger_phone`, `travel_date`, `seats`, `total_amount`, `payment_status`, `payment_method`, `booking_status`, `created_at`) VALUES
(1, 'BMS202606030001', 1, 1, 'Namira Saiyed', '9876543210', '2026-12-12', 2, '360.00', 'Paid', 'Cash at Counter', 'Cancelled', '2026-12-10 13:45:52'),
(2, 'BMS202606030002', 2, 4, 'Aarav Patel', '9876500001', '2026-12-11', 1, '520.00', 'Pending', 'Cash at Counter', 'Booked', '2026-12-10 13:45:52'),
(3, 'BMS202606030003', 3, 7, 'Meera Shah', '9876500002', '2026-12-14', 3, '2100.00', 'Paid', 'Cash at Counter', 'Booked', '2026-12-10 13:45:52'),
(4, 'BMS20261212D2383A', 11, 6, 'Namira Saiyed', '9712588084', '2026-12-12', 2, '840.00', 'Pending', 'Cash at Counter', 'Booked', '2026-12-12 15:58:08'),
(5, 'BMS202612135A6D98', 11, 6, 'Namira Saiyed', '9712588084', '2026-12-14', 3, '1260.00', 'Pending', 'Cash at Counter', 'Cancelled', '2026-12-13 13:22:13'),
(6, 'BMS20261213322900', 11, 4, 'Namira Saiyed', '9712588088', '2026-12-13', 1, '520.00', 'Paid', 'Online Payment', 'Booked', '2026-12-13 13:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `booking_seats`
--

CREATE TABLE IF NOT EXISTS `booking_seats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `travel_date` date NOT NULL,
  `seat_number` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_booking_seat` (`booking_id`,`seat_number`),
  KEY `idx_bus_date_seat` (`bus_id`,`travel_date`,`seat_number`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `booking_seats`
--

INSERT INTO `booking_seats` (`id`, `booking_id`, `bus_id`, `travel_date`, `seat_number`, `created_at`) VALUES
(1, 4, 6, '2026-12-12', 2, '2026-12-12 15:58:08'),
(2, 4, 6, '2026-12-12', 3, '2026-12-12 15:58:08'),
(3, 5, 6, '2026-12-14', 2, '2026-12-13 13:22:13'),
(4, 5, 6, '2026-12-14', 3, '2026-12-13 13:22:13'),
(5, 5, 6, '2026-12-14', 4, '2026-12-13 13:22:13'),
(6, 6, 4, '2026-12-13', 1, '2026-12-13 13:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE IF NOT EXISTS `buses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bus_number` varchar(50) NOT NULL,
  `bus_name` varchar(120) NOT NULL,
  `bus_type` varchar(80) NOT NULL,
  `total_seats` int(11) NOT NULL,
  `driver_name` varchar(100) NOT NULL,
  `driver_phone` varchar(20) NOT NULL,
  `route_id` int(11) NOT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bus_number` (`bus_number`),
  KEY `route_id` (`route_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `bus_number`, `bus_name`, `bus_type`, `total_seats`, `driver_name`, `driver_phone`, `route_id`, `departure_time`, `arrival_time`, `status`, `created_at`) VALUES
(1, 'GJ16AB1234', 'Narmada Express', 'AC Sleeper', 40, 'Ramesh Patel', '9876543210', 1, '08:00:00', '10:00:00', 'Active', '2026-12-10 13:45:52'),
(2, 'GJ05CD5678', 'Surat City Bus', 'Non AC Seater', 45, 'Mahesh Shah', '9876501234', 2, '09:30:00', '11:30:00', 'Active', '2026-12-10 13:45:52'),
(3, 'GJ01EF9012', 'Gujarat Travel', 'AC Seater', 36, 'Imran Shaikh', '9876511111', 3, '22:00:00', '03:30:00', 'Active', '2026-12-10 13:45:52'),
(4, 'GJ16GH4455', 'Golden Arrow', 'Volvo Multi Axle', 48, 'Ketan Parmar', '9876522222', 4, '06:15:00', '11:45:00', 'Active', '2026-12-10 13:45:52'),
(5, 'GJ06JK7788', 'Sardar Cruiser', 'Luxury Sleeper', 32, 'Vijay Rana', '9876533333', 5, '21:30:00', '05:15:00', 'Active', '2026-12-10 13:45:52'),
(6, 'GJ16LM3344', 'Bharuch Intercity', 'AC Seater', 40, 'Nilesh Yadav', '9876544444', 6, '07:00:00', '11:20:00', 'Active', '2026-12-10 13:45:52'),
(7, 'MH04NP2299', 'Western Star', 'Volvo Multi Axle', 44, 'Akshay More', '9876555555', 7, '23:00:00', '05:30:00', 'Active', '2026-12-10 13:45:52'),
(8, 'GJ06QR8899', 'Metro Link', 'AC Sleeper', 36, 'Hitesh Solanki', '9876566666', 8, '20:00:00', '04:45:00', 'Active', '2026-12-10 13:45:52'),
(9, 'GJ16ST1122', 'Ankleshwar Shuttle', 'Mini Bus', 28, 'Jignesh Vasava', '9876577777', 9, '13:15:00', '14:35:00', 'Active', '2026-12-10 13:45:52'),
(10, 'GJ16UV5566', 'Royal Rajkot', 'Luxury Sleeper', 34, 'Sameer Khan', '9876588888', 10, '19:45:00', '04:20:00', 'Active', '2026-12-10 13:45:52'),
(11, 'GJ05WX7788', 'Morning Pearl', 'AC Seater', 40, 'Paresh Desai', '9876599999', 1, '06:30:00', '08:25:00', 'Active', '2026-12-10 13:45:52'),
(12, 'GJ01YZ9900', 'Night Queen', 'AC Sleeper', 36, 'Altaf Mansuri', '9876512345', 6, '23:15:00', '03:45:00', 'Inactive', '2026-12-10 13:45:52'),
(13, 'GJ1619587', 'Local', 'Mini Bus', 20, 'Aasif Patel', '9662866118', 11, '07:00:00', '07:25:00', 'Active', '2026-12-13 14:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE IF NOT EXISTS `routes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `source_city` varchar(100) NOT NULL,
  `destination_city` varchar(100) NOT NULL,
  `distance_km` int(11) NOT NULL DEFAULT '0',
  `fare` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_route` (`source_city`,`destination_city`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `source_city`, `destination_city`, `distance_km`, `fare`, `created_at`) VALUES
(1, 'Bharuch', 'Surat', 75, '180.00', '2026-12-10 13:45:52'),
(2, 'Bharuch', 'Vadodara', 80, '200.00', '2026-12-10 13:45:52'),
(3, 'Ankleshwar', 'Ahmedabad', 205, '450.00', '2026-12-10 13:45:52'),
(4, 'Surat', 'Ahmedabad', 265, '520.00', '2026-12-10 13:45:52'),
(5, 'Vadodara', 'Rajkot', 290, '650.00', '2026-12-10 13:45:52'),
(6, 'Bharuch', 'Ahmedabad', 200, '420.00', '2026-12-10 13:45:52'),
(7, 'Surat', 'Mumbai', 285, '700.00', '2026-12-10 13:45:52'),
(8, 'Vadodara', 'Mumbai', 420, '850.00', '2026-12-10 13:45:52'),
(9, 'Ankleshwar', 'Surat', 65, '160.00', '2026-12-10 13:45:52'),
(10, 'Bharuch', 'Rajkot', 340, '780.00', '2026-12-10 13:45:52'),
(11, 'Bharuch', 'Nabipur', 15, '50.00', '2026-12-13 14:34:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Namira Saiyed', 'namira@bus.com', '9876543210', 'b7ef39c3aed3e5495ae5d5def153eefa', '2026-12-10 13:45:52'),
(2, 'Aarav Patel', 'aarav@bus.com', '9876500001', '6ad14ba9986e3615423dfca256d04e3f', '2026-12-10 13:45:52'),
(3, 'Meera Shah', 'meera@bus.com', '9876500002', '6ad14ba9986e3615423dfca256d04e3f', '2026-12-10 13:45:52'),
(10, 'Nameera Saiyed', 'saiyednamira4696@gmail.com', '9712588085', '$2y$10$GRe00URNEycx3Fg8svqrO.3b4gLUzPuaRfdlQEP6BfyMni1EXoAOy', '2026-12-10 14:11:09'),
(11, 'Namira Saiyed', 'saiyednamira@gmail.com', '9712588084', '$2y$10$7k364X/BzKCV5loo4.RX.OgQDJP8LsBKIX1VM5KdKEH2rB0eUQZjK', '2026-12-12 03:56:09');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD CONSTRAINT `fk_booking_seats_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_seats_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
