-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 07, 2025 at 03:04 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `strike` int(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`name`, `price`, `strike`, `image`, `id`) VALUES
('bungee jumping in srinagar', 1, 3, 'file/bungee jumping/bemina.jpg', 1),
('cycling in srinagar', 500, 1, 'file/cycling/Srinagar To Mamer.png', 2),
('gondola cable', 850, 1, 'file/gondola cable/Shikara Rides.png', 3),
('hourse riding in Aru Valley', 1, 2, 'file/hourse riding/Doodhpathri.png', 4),
('river rafting', 1, 2, 'file/river rafting/pahelgam.png', 5),
('paragliding in all valley', 3, 4, 'file/paragliding/gulmarg.png', 6),
('skiing in gulmarg', 4, 5, 'file/skiing/Pahalgam.png', 7),
('trekking', 20, 25, 'file/trekking/khilanmarg.png', 8);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`) VALUES
('admin', 'password');

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `price` text NOT NULL,
  `image` text NOT NULL,
  `strike` int(30) NOT NULL,
  `discount` varchar(30) NOT NULL,
  `nights_days` varchar(100) NOT NULL,
  `location` varchar(50) NOT NULL,
  `facility` varchar(200) NOT NULL,
  `plan` varchar(100) NOT NULL,
  `rating` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`id`, `name`, `price`, `image`, `strike`, `discount`, `nights_days`, `location`, `facility`, `plan`, `rating`) VALUES
(1, 'Kashmir Tour Package', ' 12900', 'kashmir.png', 16000, '18', '3N/4D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '2D-Srinagar > 1D-Gulmarg > 1D-Pahalgam', 'Superb 4.6 To 4.9'),
(2, 'Srinagar Tour Package', '17500', 'srinagar ture.png', 22000, '21', '4N/5D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '2D-Srinagar > 2D-Pahalgam > 1D-Gulmarg', 'Superb 4.6 To 4.8'),
(3, 'Srinagar Tour With Gulmarg & Pahalgam ', '21000', 'srinagar with gulmarg and pahalgam.png', 26000, '19', '5N/6D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '2D-Srinagar > 2D-Pahalgam > 1D-Gulmarg > 1D-Sonamarg', 'Superb 4.7 to 4.9'),
(4, 'honey moon tour package', '25600', 'honey moon tour.png', 32500, '21', '6N/7D', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '3D-Srinagar > 2D-Pahalgam > 1D-Gulmarg > 1D-Sonamarg', 'Superb 4.5 To 4.8'),
(5, 'winter tour package', '21000', 'winter tour.png', 26000, '19', ' 7N/8D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '3D-Srinagar > 2D-Pahalgam > 1D-Gulmarg > 1D-Sonamarg > 1D-Dodhpathri', 'Superb 4.5 To 4.8'),
(6, 'family tour Package', '28700', 'family tour.png', 35000, '18', '6N/7D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '3D-Srinagar > 2D-Pahalgam > 1D-Gulmarg > 1D-Sonamarg', 'Superb 4.4 To 4.8'),
(7, 'leh ladakh tour Package', ' 27700', 'leh ladakh tour.png', 34000, '18', '10N/11D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', 'all time leh ladakh', 'Superb 4.4 To 4.6'),
(8, 'ladies tour Package', ' 16500', 'ladis tour.png', 21000, '21', ' 5N/6D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '2D-Srinagar > 2D-Pahalgam > 2D-Gulmarg', 'Superb 4.5 To 4.8'),
(9, 'luxury tour Package', ' 44400', 'luxury tour.png ', 53500, '17', '6N/7D ', 'Kashmir', ' 🚗 Transport\r\n🍽 Meals\r\n👁 Sightseeing\r\n🏨 Accomodation', '2D-Srinagar > 2D-Pahalgam > 2D-Gulmarg > 1D-Sonamarg', 'Superb 4.8 To 4.9');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `payment_id` text DEFAULT NULL,
  `payer_id` text DEFAULT NULL,
  `payer_name` text DEFAULT NULL,
  `payer_email` text DEFAULT NULL,
  `item_id` text DEFAULT NULL,
  `item_name` text DEFAULT NULL,
  `currency` text DEFAULT NULL,
  `amount` text DEFAULT NULL,
  `status` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `payment_id`, `payer_id`, `payer_name`, `payer_email`, `item_id`, `item_name`, `currency`, `amount`, `status`, `created_at`) VALUES
(14, '7U71987462065153R', 'WFXP3GQRC9YZL', 'John Doe', 'sb-bfhw845255538@personal.example.com', '', 'ladies tour Package', 'USD', '16500.00', 'Completed', '2025-08-30 01:04:55'),
(15, '0UP58510EV7074703', 'WFXP3GQRC9YZL', 'John Doe', 'sb-bfhw845255538@personal.example.com', '', 'Kashmir Tour Package', 'USD', '12900.00', 'Completed', '2025-09-03 11:22:29'),
(16, '7BE35082DF1664824', 'WFXP3GQRC9YZL', 'John Doe', 'sb-bfhw845255538@personal.example.com', '', 'Kashmir Tour Package', 'USD', '12900.00', 'Completed', '2025-09-04 01:22:28'),
(17, '68L098835H7160035', 'WFXP3GQRC9YZL', 'John Doe', 'sb-bfhw845255538@personal.example.com', '', 'family tour Package', 'USD', '28700.00', 'Completed', '2025-09-04 09:11:52'),
(18, '53L81462LV502821U', 'WFXP3GQRC9YZL', 'John Doe', 'sb-bfhw845255538@personal.example.com', '', 'Kashmir Tour Package', 'USD', '12900.00', 'Completed', '2025-09-05 07:13:20');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `Name` varchar(40) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Phoneno` varchar(10) NOT NULL,
  `Age` varchar(5) NOT NULL,
  `Gender` varchar(20) NOT NULL,
  `Departure` varchar(30) NOT NULL,
  `Rdate` varchar(30) NOT NULL,
  `activities` varchar(70) NOT NULL,
  `Package` varchar(50) NOT NULL,
  `transport` varchar(50) NOT NULL,
  `id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`Name`, `Email`, `Phoneno`, `Age`, `Gender`, `Departure`, `Rdate`, `activities`, `Package`, `transport`, `id`) VALUES
('aryan', 'aryan@gmail.com', '0816061462', '11', 'Female', '2025-09-17', '2025-09-23', 'banana boat ride,skiing,snow bike', 'family tour', 'Sedans For Rent In Kashmir', 2),
('aryan', 'aryan@gmail.com', '0816061462', '11', 'Male', '2025-09-17', '2025-09-23', 'bungee jumping,river rafting,paragliding', 'kashmir tour', 'Sedans For Rent In Kashmir', 3),
('riya', 'rs@gmai.com', '0909947824', '10', 'Male', '2025-09-30', '2025-10-11', 'bungee jumping,paragliding', 'luxury tour', 'Sedans For Rent In Kashmir', 6),
('riya', 'rs@gmai.com', '0909947824', '10', 'Male', '2025-09-30', '2025-10-11', 'bungee jumping', 'family tour', 'SUVs For Rent In Kashmir', 7),
('riya', 'rs@gmai.com', '0909947824', '10', 'other', '2025-09-30', '2025-10-11', 'hourse riding', 'srinagar tour', 'Minibuses For Rent In Kashmir', 8),
('riya', 'rs@gmai.com', '0909947824', '10', 'Male', '2025-09-30', '2025-10-11', 'banana boat ride', 'Srinagar Ladies Tour', 'Sedans For Rent In Kashmir', 9),
('riya', 'rs@gmai.com', '0909947824', '10', 'Female', '2025-09-30', '2025-10-11', 'banana boat ride,trekking', 'honey moon tour', 'Sedans For Rent In Kashmir', 10),
('riya', 'rs@gmai.com', '0909947824', '10', 'other', '2025-09-30', '2025-10-11', 'cycling,banana boat ride', 'leh ladakh tour', 'SUVs For Rent In Kashmir', 11),
('riya', 'rs@gmai.com', '0909947824', '10', 'Female', '2025-09-30', '2025-10-11', 'paragliding', 'family tour', 'Sedans For Rent In Kashmir', 12),
('riya', 'rs@gmai.com', '0909947824', '10', 'Female', '2025-09-30', '2025-10-11', 'cycling,skiing', 'family tour', 'SUVs For Rent In Kashmir', 13),
('riya', 'rs@gmai.com', '0909947824', '10', 'Female', '2025-09-30', '2025-10-11', 'bungee jumping', 'leh ladakh tour', 'Minibuses For Rent In Kashmir', 14),
('riya', 'rs@gmai.com', '0909947824', '10', 'Male', '2025-09-30', '2025-10-11', 'bungee jumping', 'family tour', 'Sedans For Rent In Kashmir', 15),
('riya', 'rs@gmai.com', '0909947824', '10', 'Male', '2025-09-30', '2025-10-11', 'bungee jumping', 'srinagar tour', 'Motorbikes For Rent In Kashmir', 16);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `password` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`password`, `username`, `id`) VALUES
('jjj', 'drashti', 2037),
('erryfff', 'sdfghjkl', 2038);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package`
--
ALTER TABLE `package`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `package`
--
ALTER TABLE `package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2039;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
