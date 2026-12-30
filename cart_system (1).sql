-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2024 at 12:31 PM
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
-- Database: `cart_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int(20) NOT NULL,
  `username` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `username`, `password`) VALUES
(1, 'admin', '1234567');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `ID` int(21) NOT NULL,
  `Product_Name` varchar(100) NOT NULL,
  `Product_Price` varchar(50) NOT NULL,
  `Product_Image` varchar(255) NOT NULL,
  `Qty` int(10) NOT NULL,
  `Total_Price` varchar(100) NOT NULL,
  `Product_Code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`ID`, `Product_Name`, `Product_Price`, `Product_Image`, `Qty`, `Total_Price`, `Product_Code`) VALUES
(74, 'Men\'s Jacket', '599', 'jacket1.jpg', 1, '599', 'Leather1');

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
(17, 'Aadarsh Gour', 'hello', '1234', '1234', 'aadarshgour116@gmail.com', '9984848313', '2006-11-11', 'on', 'Sanjay Nagar');

-- --------------------------------------------------------

--
-- Table structure for table `mencatgory`
--

CREATE TABLE `mencatgory` (
  `ID` int(25) NOT NULL,
  `Product_Name` varchar(100) NOT NULL,
  `Product_Price` varchar(50) NOT NULL,
  `Product_Image` varchar(255) NOT NULL,
  `Product_Code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mencatgory`
--

INSERT INTO `mencatgory` (`ID`, `Product_Name`, `Product_Price`, `Product_Image`, `Product_Code`) VALUES
(1, 'Men Shirt', '599', 'image/products-image/man shirt1.webp', 'p1001'),
(2, 'Men Shirt', '499', 'image/products-image/man shirt.jpeg', 'p1003'),
(3, 'Mens T-Shirt', '399', 'image/products-image/man t-shirt1.webp', 'p1005'),
(4, 'Mens kurta', '449', 'image/products-image/man kurtas1.jpeg', 'p1007'),
(5, 'Mens T-Shirt', '249', 'image/products-image/man t-shirt2.webp', 'p1009'),
(6, 'Mens T-Shirt', '329', 'image/products-image/man t-shirt 3.jpeg', 'p1011'),
(7, 'Mens Jeans', '579', 'image/products-image/man jeans2.jpeg', 'p1013'),
(8, 'Mens Shirt', '529', 'image/products-image/man shirt3.jpeg', 'p1015'),
(9, 'Mens T-Shirt', '379', 'image/products-image/man t-shirt5.jpeg', 'p1017'),
(10, 'Mens Shirt', '519', 'image/products-image/man shirt4.jpeg', 'p1019'),
(11, 'Mens Jacket', '399', 'image/products-image/jacket.jpg', 'p1021'),
(12, 'Mens Jacket', '499', 'image/products-image/jacket1.jpg', 'p1023');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ID` int(21) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `clothes` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pmode` varchar(50) NOT NULL,
  `products` varchar(255) NOT NULL,
  `amount_paid` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ID`, `Name`, `Email`, `clothes`, `address`, `pmode`, `products`, `amount_paid`) VALUES
(1, 'Aadarshgour', 'Aadarshgour112@gamil.com', '9946615466', 'Home no. B36 Sanjay Nagar', 'cod', 'Men Shirt(1), Mens Jeans(2), Woman Dress(2)', '3055'),
(2, 'Aadarshgour', 'Aadarshgour112@gamil.com', '9946615466', 'Home no.B36 Sanjay Nagar', 'cards', 'Men Shirt(3)', '1797'),
(3, 'Aadarshgour', 'Aadarshgour112@gamil.com', '9946615466', 'Home no. B36 Sanjay Nagar', 'netbanking', 'Woman Dress(1)', '699'),
(4, 'Aadarshgour', 'Aadarshgour112@gamil.com', '9946615466', 'Home no. B36 Sanjay Nagar', 'cod', 'Mens Jacket(2), Woman Top(2)', '1956'),
(11, 'Aadarsh Gour', 'aadarshgour116@gmail.com', '09981624005', 'Sanjay Nagar', 'cod', 'Men\'s Jacket(1)', '599');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ID` int(30) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Category` varchar(100) NOT NULL,
  `Price` int(40) NOT NULL,
  `Discount` varchar(30) NOT NULL,
  `IMG` varchar(400) NOT NULL,
  `Description` varchar(700) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ID`, `ProductName`, `Category`, `Price`, `Discount`, `IMG`, `Description`) VALUES
(3, 'Men\'s T-Shirt', 'Men', 200, '5', 'jacket1.jpg', 'cotton'),
(4, 'Women T-Shirt', 'women', 200, '5', 'woman T-Shirt2.jpeg', 'cotton'),
(6, 'Men\'s Jacket', 'Men', 599, '7', 'jacket1.jpg', 'Leather1');

-- --------------------------------------------------------

--
-- Table structure for table `womancategory`
--

CREATE TABLE `womancategory` (
  `ID` int(25) NOT NULL,
  `Product_Name` varchar(100) NOT NULL,
  `Product_Price` varchar(50) NOT NULL,
  `Product_Image` varchar(255) NOT NULL,
  `Product_Code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `womancategory`
--

INSERT INTO `womancategory` (`ID`, `Product_Name`, `Product_Price`, `Product_Image`, `Product_Code`) VALUES
(1, 'Woman T-Shirt', '399', 'image/products-image/img-3.jpeg', 'p1000'),
(2, 'Woman Dress', '699', 'image/products-image/woman dress.jpeg', 'p1002'),
(3, 'Girls Top', '549', 'image/products-image/girls tops1.jpeg', 'p1004'),
(4, 'Woman Dress', '499', 'image/products-image/woman dress2', 'p1006'),
(5, 'Girls Top', '349', 'image/products-image/girls tops2.jpeg', 'p1008'),
(6, 'Woman Geans', '349', 'image/products-image/woman jeans1.jpeg', 'p1010'),
(7, 'Woman Dress', '529', 'image/products-image/woman dress1.jpeg', 'p1012'),
(8, 'Woman Top', '479', 'image/products-image/girls tops3.jpeg', 'p1014'),
(9, 'Woman T-Shirt', '529', 'image/products-image/woman T-Shirt1.jpeg', 'p1016'),
(10, 'Woman Jeans', '729', 'image/products-image/woman jeans2', 'p1018'),
(11, 'Woman T-Shirt', '319', 'image/products-image/woman T-Shirt2.jpeg', 'p1020'),
(12, 'Woman Saree', '495', 'image/products-image/saree.jpg', 'p1022');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `mencatgory`
--
ALTER TABLE `mencatgory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `womancategory`
--
ALTER TABLE `womancategory`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `ID` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `ID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ID` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ID` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
