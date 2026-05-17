-- Member: Muneera alkhaldi

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2026 at 02:38 PM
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
-- Database: `bloom_bake`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`, `email`) VALUES
(223000, 'Muneera', '12345', 'Muneera@example.com'),
(223111, 'Shaden', '1111', 'Shaden@example.com'),
(223222, 'Ranad', '1212', 'Ranad@example.com'),
(223333, 'Layan', '121233', 'Layan@example.com'),
(223444, 'Reema', '5544212', 'Reema@example.com'),
(223555, 'Dema', '667732', 'Dema@example.com'),
(223666, 'Renad', '656542', 'Renad@example.com'),
(223777, 'Rand', '676788', 'Rand@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `customer_id`) VALUES
(2, 7),
(3, 8);

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `product_id`, `quantity`) VALUES
(3, 2, 521, 2),
(4, 2, 337, 3),
(5, 2, 226, 1),
(6, 3, 543, 2);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `customer_name`, `Password`, `customer_phone`, `customer_email`, `customer_address`) VALUES
(6, 'Noura saad', '$2y$10$Oa6Q7CQ/qSB6uOcphOfyiukqFsgRZdnjrBkQs2bSrsGymXJR8LxYW', '0502050397', '2230003747@iau.edu.sa', 'AAAA2999'),
(7, 'sara', '$2y$10$DY0eDi1/cU3ZnpZeO7gQI.a7y/g/R3XgND.OyVGg4.ldYzXN2e/Uu', '0502050397', '223000374@iau.edu.sa', 'AAAA2222'),
(8, 'Naren', '$2y$10$rPMFOorz16DcQpIwGcEr9uLuu2GnCA61.2Q3U9DU7Zg6ZDGSLBMu2', '0502050397', '223000@iau.edu.sa', 'AAAA2222');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `order_status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `admin_id`, `total_price`, `order_date`, `order_status`) VALUES
(16, 7, NULL, 150.00, '2026-05-16 23:04:25', 'Pending'),
(17, 7, NULL, 160.00, '2026-05-16 23:38:25', 'Pending'),
(18, 7, NULL, 150.00, '2026-05-17 03:08:00', 'Pending'),
(19, 7, NULL, 650.00, '2026-05-17 03:11:03', 'Pending'),
(20, 8, NULL, 220.00, '2026-05-17 04:10:49', 'Pending'),
(21, 8, NULL, 220.00, '2026-05-17 13:40:39', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `item_total` decimal(10,2) NOT NULL,
  `item_note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price`, `item_total`, `item_note`) VALUES
(8, 16, 521, 1, 150.00, 150.00, 'write for soso'),
(9, 17, 337, 1, 160.00, 160.00, ''),
(10, 18, 521, 1, 150.00, 150.00, ''),
(11, 19, 226, 1, 650.00, 650.00, ''),
(12, 20, 543, 1, 220.00, 220.00, ''),
(13, 21, 543, 1, 220.00, 220.00, '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `admin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `category`, `description`, `price`, `stock`, `image`, `best_seller`, `admin_id`) VALUES
(226, 'Caramel Wedding Cake', 'Cakes', 'A delicious wedding cake for your special day', 650.00, 7, 'product-226.jpeg', 1, 223111),
(337, 'Carrot Cake', 'Cakes', 'A delicious carrot cake for any celebration.', 160.00, 6, 'product-337.jpeg', 0, 223000),
(521, 'Red Roses Bouquet', 'Flowers', 'Bright and cheerful, perfect for any occasion.', 150.00, 0, 'product-521.jpeg', 1, 223111),
(528, 'Soft Lily Vase', 'Flowers', 'Elegant lily arrangement, timeless beauty', 360.00, 5, 'product-528.jpeg', 0, 223555),
(543, 'Blush Peony Bouquet', 'Flowers', 'Beautiful blush peonies in a lovely bouquet', 220.00, 5, 'product-543.jpeg', 0, 223333),
(553, 'Red Velvet Cake', 'Cakes', 'A delicious red velvet cake for your special day', 150.00, 5, 'product-553.jpeg', 0, 223111),
(554, 'Birthday Cake', 'Cakes', 'A delicious birthday cake for any celebration', 150.00, 5, 'product-554.jpeg', 0, 223000),
(564, 'Pink Rose Garden Bouquet', 'Flowers', 'Freshly cut pink roses in a elegant bouquet', 540.00, 6, 'product-564.jpeg', 0, 223444),
(566, 'Pastel Garden Vase', 'Flowers', 'Bright and cheerful, perfect for any occasion.', 340.00, 8, 'product-566.jpeg', 0, 223333),
(568, 'Spring Delight Bouquet', 'Flowers', 'Bright and cheerful, perfect for any occasion', 330.00, 8, 'product-568.jpeg', 0, 223444),
(577, 'Peach Blossom Vase', 'Flowers', 'Elegant peach blossom arrangement, timeless beauty', 670.00, 5, 'product-577.jpeg', 1, 223222),
(579, 'Soft Floral Vase', 'Flowers', 'A delightful floral arrangement', 180.00, 8, 'product-579.jpeg', 0, 223000),
(778, 'Bow Cake', 'Cakes', 'A delicious bow cake for any celebration', 150.00, 10, 'product-778.jpeg', 0, 223000),
(787, 'Kids Cake', 'Cakes', 'Bright and cheerful, perfect for kids\' parties', 195.00, 5, 'product-787.jpeg', 0, 223555),
(887, 'Chocolate Cake', 'Cakes', 'A delicious chocolate cake for any celebration', 220.00, 6, 'product-887.jpeg', 1, 223222),
(999, 'Fruit Cake', 'Cakes', 'A delicious fruit cake for any celebration', 170.00, 7, 'product-999.jpeg', 0, 223444);

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `wishlist_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_type` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD UNIQUE KEY `customer_product` (`customer_id`,`product_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=223778;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1000;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`);

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
