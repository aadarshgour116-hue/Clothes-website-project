-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2024 at 07:00 PM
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
-- Database: `register`
--

-- --------------------------------------------------------

--
-- Table structure for table `form`
--

CREATE TABLE `form` (
  `ID` int(50) NOT NULL,
  `Full_Name` varchar(50) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Confirm_Password` varchar(50) NOT NULL,
  `Email_Address` varchar(50) NOT NULL,
  `Phone_Number` varchar(50) NOT NULL,
  `Birth_Date` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form`
--

INSERT INTO `form` (`ID`, `Full_Name`, `Username`, `Password`, `Confirm_Password`, `Email_Address`, `Phone_Number`, `Birth_Date`, `gender`, `Address`) VALUES
(1, 'Sai choudary', 'Sai choudary@123', '12345678', '12345678', 'Sai choudary@123gmail.com', '9876543219', '2006-07-01', 'on', 'Saraswati Nager Burhanpur(m.p)'),
(2, '', 'Rohit@123', '43214321', '', '', '', '', '', ''),
(3, '', 'Rohit@123', '43214321', '', '', '', '', '', ''),
(4, 'Rohit choudary', 'Rohit choudary@777', '456456', '456456', 'Rohit choudary@777gmail.com', '478651519199', '2001-05-08', 'on', 'village'),
(5, '', 'spana123@', '6454466466', '', '', '', '', '', ''),
(6, 'om', 'om@123', '123456', '123456', 'om@123', '815554654115', '2004-04-04', 'on', 'Sanjay Nagar'),
(7, '', 'om@123', '123456', '', '', '', '', '', ''),
(8, '', 'Aadarshgour111@', '123123', '', '', '', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `ID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
