-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2025 at 11:41 AM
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
-- Database: `organic_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(22) NOT NULL,
  `a_name` varchar(222) NOT NULL,
  `a_email` varchar(222) NOT NULL,
  `a_pass` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `a_name`, `a_email`, `a_pass`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$qn3VHV3ORrXkgTRBQFd6ferFNWi7m3jY0omFBoiPyiFU7hFrBUphm');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cr_id` int(22) NOT NULL,
  `p_id` int(22) NOT NULL,
  `c_id` int(22) NOT NULL,
  `cr_qty` int(222) NOT NULL,
  `cr_date` date NOT NULL,
  `cr_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cr_id`, `p_id`, `c_id`, `cr_qty`, `cr_date`, `cr_status`) VALUES
(47, 5, 1, 1, '2025-04-16', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `ct_id` int(22) NOT NULL,
  `ct_name` varchar(222) NOT NULL,
  `ct_pic` varchar(222) NOT NULL,
  `ct_caption` varchar(222) NOT NULL,
  `ct_date` date NOT NULL,
  `ct_status` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`ct_id`, `ct_name`, `ct_pic`, `ct_caption`, `ct_date`, `ct_status`) VALUES
(1, 'oil', 'uploads/mustard.jpg', 'kgugkhvgh', '2025-03-28', 'active'),
(2, 'flours', 'uploads/flours.jpg', 'flours is \r\n', '2025-03-28', 'active'),
(3, 'Dairy', 'uploads/organic-oils.jpg', 'jhgf', '2025-04-14', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `c_id` int(22) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `c_email` varchar(255) NOT NULL,
  `c_pass` varchar(255) NOT NULL,
  `c_phone` bigint(10) NOT NULL,
  `c_address` varchar(255) NOT NULL,
  `c_date` date NOT NULL,
  `c_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`c_id`, `c_name`, `c_email`, `c_pass`, `c_phone`, `c_address`, `c_date`, `c_status`) VALUES
(1, 'user ', 'user@gmail.com', '$2y$10$gcpcMItFzH8sRiX7QZMAWul9pqGw/4HwpKqAEWvKoRg26jJ1E4smK', 9873246789, 'mangalore', '2025-03-15', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(22) NOT NULL,
  `c_id` int(22) NOT NULL,
  `c_email` varchar(222) NOT NULL,
  `message` varchar(222) NOT NULL,
  `ratings` varchar(222) NOT NULL,
  `p_id` int(22) NOT NULL,
  `f_date` date NOT NULL,
  `o_id` int(22) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `c_id`, `c_email`, `message`, `ratings`, `p_id`, `f_date`, `o_id`) VALUES
(1, 1, 'user@gmail.com', 'cxbx', '3', 1, '2025-03-28', 1),
(2, 1, 'user@gmail.com', 'hjhj', '5', 1, '2025-04-15', 4),
(3, 1, 'user@gmail.com', 'good', '5', 3, '2025-04-15', 2),
(4, 1, 'user@gmail.com', 'gh', '5', 1, '2025-04-15', 5),
(6, 1, 'user@gmail.com', 'hjkggh', '5', 2, '2025-04-15', 7),
(7, 1, 'user@gmail.com', 'good', '5', 5, '2025-04-15', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `o_id` int(22) NOT NULL,
  `o_no` int(222) NOT NULL,
  `c_id` int(22) NOT NULL,
  `c_name` varchar(222) NOT NULL,
  `c_phone` bigint(10) NOT NULL,
  `c_email` varchar(222) NOT NULL,
  `c_address` varchar(222) NOT NULL,
  `city` varchar(255) NOT NULL,
  `zip_code` int(222) NOT NULL,
  `p_id` int(22) NOT NULL,
  `o_qty` int(222) NOT NULL,
  `o_total` int(222) NOT NULL,
  `o_date` date NOT NULL,
  `o_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`o_id`, `o_no`, `c_id`, `c_name`, `c_phone`, `c_email`, `c_address`, `city`, `zip_code`, `p_id`, `o_qty`, `o_total`, `o_date`, `o_status`) VALUES
(2, 313067, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 3, 1, 100, '2025-04-14', 'Delivered'),
(4, 186667, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 1, 1, 280, '2025-04-14', 'Delivered'),
(5, 282167, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 1, 1, 280, '2025-04-15', 'Delivered'),
(6, 282167, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 2, 1, 433, '2025-04-15', 'Delivered'),
(7, 629467, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 2, 1, 433, '2025-04-15', 'Delivered'),
(8, 629467, 1, 'user ', 9873246789, 'user@gmail.com', 'mangalore', 'Mangalore', 575001, 5, 1, 20, '2025-04-15', 'Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `py_id` int(22) NOT NULL,
  `o_no` int(222) NOT NULL,
  `c_id` int(22) NOT NULL,
  `o_id` int(22) NOT NULL,
  `py_total` int(222) NOT NULL,
  `trans_id` int(222) NOT NULL,
  `py_method` varchar(222) NOT NULL,
  `py_date` date NOT NULL,
  `py_status` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`py_id`, `o_no`, `c_id`, `o_id`, `py_total`, `trans_id`, `py_method`, `py_date`, `py_status`) VALUES
(2, 313067, 1, 2, 100, 897654, 'upi', '2025-04-14', 'Paid'),
(4, 186667, 1, 4, 280, 0, 'cash', '2025-04-14', 'Paid'),
(5, 282167, 1, 5, 280, 0, 'cash', '2025-04-15', 'Paid'),
(6, 282167, 1, 6, 433, 0, 'cash', '2025-04-15', 'Paid'),
(7, 629467, 1, 7, 433, 2147483647, 'upi', '2025-04-15', 'Paid'),
(8, 629467, 1, 8, 20, 2147483647, 'upi', '2025-04-15', 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(22) NOT NULL,
  `p_name` varchar(222) NOT NULL,
  `p_pic` varchar(222) NOT NULL,
  `p_caption` varchar(222) NOT NULL,
  `p_price` int(222) NOT NULL,
  `p_qty` int(222) NOT NULL,
  `ct_id` int(22) NOT NULL,
  `p_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `p_status` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `p_name`, `p_pic`, `p_caption`, `p_price`, `p_qty`, `ct_id`, `p_date`, `p_status`) VALUES
(1, 'screen shot', 'uploads/Coconut oil.png', '01. Heart Health : Rich in monounsaturated fats, which can help reduce bad cholesterol (LDL) and increase good cholesterol (HDL).  \r\n02. Anti-Inflammatory Properties : Contains antioxidants like oleocanthal, which reduce', 280, 7, 1, '2025-04-01 18:30:00', 'Available'),
(2, 'hgjgj', 'uploads/besan.jpg', 'GULITTUYFUY,', 433, 4, 2, '2025-04-13 18:30:00', 'Available'),
(3, 'sunflower oil', 'uploads/Olive oil.png', 'the sunflwer oil', 100, 2, 1, '2025-04-13 18:30:00', 'Available'),
(5, 'Milk', 'uploads/Canola oil.png', 'kjhgf', 20, 11, 3, '2025-04-14 11:06:15', 'Not available'),
(6, 'Milk2', 'uploads/Almond.jpg', 'kjhgf', 20, 12, 3, '2025-04-16 04:00:42', 'Not available'),
(7, 'Milk3', 'uploads/organic-oils.jpg', 'lkjhgfhjkl', 20, 12, 3, '2025-04-17 08:57:16', 'Not available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cr_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`o_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`py_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cr_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `ct_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `c_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `o_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `py_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
