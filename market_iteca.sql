-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2026 at 07:35 PM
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
-- Database: `market_iteca`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `Cart_id` int(11) NOT NULL,
  `Buyer_id` int(11) NOT NULL,
  `Product_id` int(11) NOT NULL,
  `Quantity` int(11) DEFAULT 1,
  `Added_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`Cart_id`, `Buyer_id`, `Product_id`, `Quantity`, `Added_at`) VALUES
(3, 3, 5, 1, '2026-06-12 18:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `Category_id` int(11) NOT NULL,
  `Category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`Category_id`, `Category_name`) VALUES
(1, 'Gadgets'),
(2, 'Toys'),
(3, 'Clothing'),
(4, 'Furniture'),
(5, 'Books'),
(6, 'Equipment'),
(7, 'Accessories'),
(8, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Order_id` int(11) NOT NULL,
  `Buyer_id` int(11) NOT NULL,
  `Product_id` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Total_price` decimal(10,2) NOT NULL,
  `Status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `Product_id` int(11) NOT NULL,
  `Seller_id` int(11) NOT NULL,
  `Category_id` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Condition_type` enum('new','used') NOT NULL,
  `Stock` int(11) DEFAULT 1,
  `Status` enum('pending','active','removed') DEFAULT 'pending',
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`Product_id`, `Seller_id`, `Category_id`, `Title`, `Description`, `Price`, `Condition_type`, `Stock`, `Status`, `Created_at`) VALUES
(1, 2, 1, 'iPhone 12 128GB', 'Clean phone, no cracks, battery 90%', 8500.00, 'used', 5, 'active', '2026-06-11 20:28:42'),
(2, 2, 3, 'Nike Air Max Shoes', 'Size 9, lightly used running shoes', 1200.00, 'used', 8, 'active', '2026-06-11 20:28:42'),
(3, 2, 4, 'Study Desk Wooden', 'Strong desk suitable for students', 1500.00, 'used', 3, 'active', '2026-06-11 20:28:42'),
(4, 4, 1, 'Samsung Galaxy S22', 'Brand new sealed device', 11000.00, 'new', 6, 'active', '2026-06-11 20:28:42'),
(5, 4, 2, 'Barbie playhouse', 'Complete set, unopened box', 900.00, 'new', 10, 'active', '2026-06-11 20:28:42'),
(6, 4, 5, 'Python Programming Book', 'Beginner to advanced guide', 300.00, 'used', 15, 'active', '2026-06-11 20:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `Review_id` int(11) NOT NULL,
  `Buyer_id` int(11) NOT NULL,
  `Seller_id` int(11) NOT NULL,
  `Rating` int(11) DEFAULT NULL CHECK (`Rating` between 1 and 5),
  `Comment` text DEFAULT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_id` int(11) NOT NULL,
  `Full_name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `Role_id` int(11) NOT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_id`, `Full_name`, `Email`, `Password`, `Phone`, `Address`, `Role_id`, `Created_at`) VALUES
(1, 'Pheli Makavelu', 'Test01@test.com', '$2y$10$u7GUF19JpofCdqcPFjlFFOaqA6Lzly.TBJiqR4CiD2q374ohQVsB.', '1234567890', '              Edu              ', 3, '2026-06-05 07:12:49'),
(2, 'Jeff Harlow', 'test02@test.com', '$2y$10$OEO3IotZNCkTvE6UrFZDTeVZ8VWlK0pSl/YyVPIszBmC2TXi7ux7y', '0987654321', '0987654321                            ', 2, '2026-06-05 07:14:07'),
(3, 'Admin User', 'admin@test.com', '123456', '0810000000', 'Admin Office', 4, '2026-06-11 20:15:41'),
(4, 'John Dough', 'test03s@test.com', '123456', '0821111111', 'Johannesburg', 3, '2026-06-11 20:15:41'),
(5, 'Sarah Saharah', 'test04s@test.com', '123456', '0822222222', 'Pretoria', 3, '2026-06-11 20:15:41'),
(6, 'Mike Angelor', 'test05b@test.com', '123456', '0833333333', 'Soweto', 2, '2026-06-11 20:15:41'),
(7, 'Lebo Maynly', 'test06b@test.com', '123456', '0844444444', 'Durban', 2, '2026-06-11 20:15:41'),
(8, 'James Bondage', 'tester01@test.com', '$2y$10$D5dQ0SDUXG27YhHYv6qSjuWJRjEyrcGZ.yqFUwy.KixWAVRKTdi9y', '0987654321', '                            Pretoria', 3, '2026-06-11 20:38:11');

-- --------------------------------------------------------

--
-- Table structure for table `user_level`
--

CREATE TABLE `user_level` (
  `Role_id` int(11) NOT NULL,
  `Role_name` varchar(20) NOT NULL CHECK (`Role_name` in ('New User','Buyer','Seller','Admin'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_level`
--

INSERT INTO `user_level` (`Role_id`, `Role_name`) VALUES
(1, 'New User'),
(2, 'Buyer'),
(3, 'Seller'),
(4, 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`Cart_id`),
  ADD KEY `Buyer_id` (`Buyer_id`),
  ADD KEY `Product_id` (`Product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`Category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Order_id`),
  ADD KEY `Buyer_id` (`Buyer_id`),
  ADD KEY `Product_id` (`Product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`Product_id`),
  ADD KEY `Seller_id` (`Seller_id`),
  ADD KEY `Category_id` (`Category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`Review_id`),
  ADD KEY `Buyer_id` (`Buyer_id`),
  ADD KEY `Seller_id` (`Seller_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_id`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `Role_id` (`Role_id`);

--
-- Indexes for table `user_level`
--
ALTER TABLE `user_level`
  ADD PRIMARY KEY (`Role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `Cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `Category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `Product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `Review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_level`
--
ALTER TABLE `user_level`
  MODIFY `Role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`Buyer_id`) REFERENCES `users` (`User_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`Product_id`) REFERENCES `products` (`Product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Buyer_id`) REFERENCES `users` (`User_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`Product_id`) REFERENCES `products` (`Product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`Seller_id`) REFERENCES `users` (`User_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`Category_id`) REFERENCES `categories` (`Category_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`Buyer_id`) REFERENCES `users` (`User_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`Seller_id`) REFERENCES `users` (`User_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`Role_id`) REFERENCES `user_level` (`Role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
