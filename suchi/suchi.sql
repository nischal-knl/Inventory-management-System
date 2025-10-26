-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 06:01 AM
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
-- Database: `suchi`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `log_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action`, `log_time`) VALUES
(1, 1, 'Product added: Hex bolts A325', '2025-06-05 13:01:05'),
(2, 1, 'Product added: Adjustable Wrench', '2025-06-05 13:05:42'),
(3, 2, 'Product updated: Adjustable Wrench', '2025-06-06 12:20:57'),
(5, 2, 'Product deleted: ID 3', '2025-06-06 12:21:51'),
(6, 2, 'Product added: Lenox HackSaw', '2025-06-06 12:58:32'),
(7, 2, 'Product updated: Lenox HackSaw', '2025-06-06 12:59:08'),
(8, 2, 'Product updated: Lenox HackSaw', '2025-06-07 11:30:29'),
(9, 2, 'Product updated: Hex bolts A325', '2025-06-08 12:29:07'),
(10, 2, 'Product updated: Hex bolts A325', '2025-06-08 12:29:29'),
(11, 2, 'Product deleted: ID 1', '2025-06-08 12:29:33'),
(12, 2, 'Product added: Hex bolts A325', '2025-06-08 12:30:01'),
(13, 2, 'Product updated: Hex bolts A325', '2025-06-08 13:22:16'),
(14, 2, 'Product updated: Adjustable Wrench', '2025-06-08 13:33:59'),
(15, 2, 'Product added: Garden Pipe ', '2025-08-03 12:21:44'),
(16, 2, 'Product deleted: ID 6', '2025-08-03 12:29:43'),
(17, 3, 'Employee added product: Garden Pipe 1\'', '2025-08-03 12:39:32'),
(18, 2, 'Product added: flexible pipe', '2025-08-03 12:42:29'),
(19, 2, 'Product added: Cat Wire', '2025-08-03 12:45:10'),
(20, 2, 'Product added: Havells Light Bulb', '2025-08-03 12:47:56'),
(21, 2, 'Product added: Strip Light', '2025-08-03 12:50:33'),
(22, 2, 'Product added: Roof tile', '2025-08-03 12:58:39'),
(23, 2, 'Product added: Clare Paint: Flat White', '2025-08-03 13:01:37'),
(24, 2, 'Product added: Nowa Switch', '2025-08-03 13:04:25'),
(25, 2, 'Product added: 32 ampere MCB ', '2025-08-03 13:07:24'),
(26, 2, 'Product added: Wooden Chair', '2025-08-03 13:11:21'),
(27, 2, 'Product added: Wood Beam: 12 inches', '2025-08-03 13:16:46'),
(28, 2, 'Product updated: Garden Pipe 1\'', '2025-08-03 13:54:52'),
(29, 2, 'Product updated: Cat Wire', '2025-08-03 14:17:27'),
(30, 3, 'Product updated: Wood Beam: 12 inches', '2025-08-21 15:19:24'),
(31, 3, 'Product updated: Wood Beam: 12 inches', '2025-08-21 15:20:48'),
(32, 2, 'Product added: Pro grade Paint Brush', '2025-09-02 18:04:33'),
(33, 2, 'Product updated: Pro grade Paint Brush', '2025-09-02 18:06:50'),
(34, 2, 'Product added: Asus Router', '2025-09-02 18:08:19'),
(35, 2, 'Product added: Lamp Wire', '2025-09-02 18:10:42'),
(36, 2, 'Product added: Wooden frame ', '2025-09-02 18:12:43'),
(37, 2, 'Product added: Paint Thinner', '2025-09-02 18:15:32'),
(38, 2, 'Product added: RJ45 ', '2025-09-14 15:24:00');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `total_price`, `created_at`, `updated_at`) VALUES
(55, 1, 2, 1, 120.00, '2025-09-16 13:54:44', '2025-09-16 13:54:44');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_by` enum('admin','employee') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `created_by`, `created_at`) VALUES
(1, 'Construction Material', 'admin', '2025-06-05 12:41:17'),
(4, 'Wires', 'admin', '2025-08-03 12:29:56'),
(7, 'Plumbing Materials', 'admin', '2025-08-03 12:32:52'),
(8, 'Flooring and Tiles', 'admin', '2025-08-03 12:34:26'),
(9, 'Switch and Sockets', 'employee', '2025-08-03 12:37:19'),
(10, 'Wood item', 'employee', '2025-08-03 12:38:13'),
(11, 'Painting Material', 'employee', '2025-08-03 12:38:25'),
(12, 'Bulbs', 'admin', '2025-08-03 12:46:14'),
(13, 'Brushes', 'admin', '2025-08-21 14:33:01'),
(15, 'Routers', 'admin', '2025-09-02 18:02:13');

-- --------------------------------------------------------

--
-- Table structure for table `category_relations`
--

CREATE TABLE `category_relations` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `related_category_id` int(11) NOT NULL,
  `relation_strength` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_relations`
--

INSERT INTO `category_relations` (`id`, `category_id`, `related_category_id`, `relation_strength`) VALUES
(1, 12, 4, 5),
(2, 9, 4, 4),
(3, 1, 8, 5),
(4, 8, 7, 4),
(5, 13, 11, 4),
(6, 11, 13, 4),
(7, 4, 12, 5),
(8, 4, 9, 4),
(9, 8, 1, 5),
(10, 7, 8, 4),
(11, 15, 4, 5),
(12, 4, 15, 5);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `total_sales` int(11) DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `description`, `category_id`, `price`, `stock`, `total_sales`, `image_path`) VALUES
(2, 'Adjustable Wrench', 'An adjustable wrench is a must-have tool for every toolbox. This exceptional wrench is designed to handle a wide range of fastener sizes with ease, making it an indispensable companion for any DIY enthusiast or professional tradesperson. Equipped with a built-in tension spring, the wrench ensures jaw stabilization and offers effortless knurl adjustment. For added convenience, the wrench features a handle hole that allows for easy tethering, hanging, or storage. There is a laser-etched scale on the wrench, displaying both SAE standard and metric sizes.', 1, 120.00, 12, 0, 'uploads/wrench.webp'),
(4, 'Lenox HackSaw', 'This LENOX High Tension Hacksaw features a unique I-beam construction that allows blade to tension up to 50,000 PSI, resulting in fast, straight cuts. It has a convenient bagless storage where no tool is needed to store up to 5 extra blades.', 1, 190.00, 6, 0, 'uploads/hacksaw.jpg'),
(5, 'Hex bolts A325', 'The most common type of bolt used in structural connections offering a larger diameter hex head.', 1, 50.00, 20, 0, 'uploads/hexbolts.webp'),
(7, 'Garden Pipe 1\'', 'Garden Pipe 1 Inch 13 KG (± 500 gram) Price of the roll will be adjusted as per weigh of the roll.', 7, 999.00, 190, 0, 'uploads/gardenpipe.jpeg'),
(8, 'flexible pipe', 'Flexible Pipe 1inch 25mm 30Mtr per Roll', 7, 1000.00, 111, 0, 'uploads/flexible-pipe.jpeg'),
(9, 'Cat Wire', 'Cat 6 Wire 305 meter per Roll.(Drum)', 4, 22999.00, 63, 0, 'uploads/cat-6 wire.jpeg'),
(10, 'Havells Light Bulb', 'Havells: GLS Shape E27 20W: Day Light \r\nColor: Warm White\r\n12 Months Guarantee', 12, 450.00, 119, 0, 'uploads/havells.jpeg'),
(11, 'Strip Light', 'Max Strip Light 10 meters. Color changeable with flexible wiring.', 12, 220.00, 22, 0, 'uploads/StripLight.jpeg'),
(12, 'Roof tile', 'Terracota roof tile with weather protection and adhesive layer.', 8, 18.00, 6000, 0, 'uploads/rooftile.webp'),
(13, 'Clare Paint: Flat White', 'The perfect flat white paint for ceilings. Designed for the easiest above-your-head application with minimal splatter.', 11, 450.00, 124, 0, 'uploads/clairepaint.webp'),
(14, 'Nowa Switch', 'NOWA Socket 6/13A - International - 2M - White', 9, 456.00, 122, 0, 'uploads/NowaSocket.jpeg'),
(15, '32 ampere MCB ', 'Type: MCB\r\n\r\nPole: Double Pole\r\n\r\nAmpere: 32', 9, 650.00, 112, 0, 'uploads/mcb.webp'),
(16, 'Wooden Chair', 'Dimensions: Length 45.7 CM x Width 45.7 CM x Height 86.4 CM\r\nMaterial: Rosewood/ Sheesham Wood, Color: Walnut Finish.', 10, 4699.00, 221, 0, 'uploads/chair.jpg'),
(17, 'Wood Beam: 12 inches', '12 inches Wooden Dowel Rods, Pack of 5. Solid Hardwood Sticks for Crafting, Cotton, DIY & More.', 10, 598.00, 66, 0, 'uploads/wood.jpg'),
(18, 'Pro grade Paint Brush', 'Pro grade paint brushes set includes 5 high-quality brushes, offering a complete solution for all your painting projects, whether big or small.The set offers a variety of sizes – 0.5\", 1\", 1.5\", 2\", and 4\" – to meet your specific needs, from detailed trimming to larger area coverage.', 13, 499.00, 200, 0, 'uploads/brush_.webp'),
(19, 'Asus Router', 'ASUS Wireless AX3000 Dual-Band Mesh Wi-Fi 6 Router (RT-AX58U/CA)', 15, 1299.00, 122, 0, 'uploads/routerwebp.webp'),
(20, 'Lamp Wire', 'Grand bass wire for lamps. 18/2 SPT-1 White PVC Jacket - Stranded Copper Parallel Lamp and Lighting Wire.', 4, 150.00, 120, 0, 'uploads/grandbass.jpg'),
(21, 'Wooden frame ', 'Wooden hexagonal frame for aesthetic decoration and storage.', 10, 220.00, 49, 0, 'uploads/wallframe.webp'),
(22, 'Paint Thinner', 'Strong and fast-acting, Acetone based thinner is a highly effective thinner and remover for polyester and epoxy resins, ink, adhesives, contact cement and other specified coatings.', 11, 499.00, 123, 0, 'uploads/paintthinner.webp'),
(23, 'RJ45 ', 'CAT 6 connector for routers.', 15, 59.00, 220, 0, 'uploads/rj45.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_history`
--

CREATE TABLE `purchase_history` (
  `history_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `purchased_at` datetime NOT NULL,
  `payment_ref` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_history`
--

INSERT INTO `purchase_history` (`history_id`, `user_id`, `product_id`, `quantity`, `unit_price`, `total_amount`, `purchased_at`, `payment_ref`) VALUES
(1, 1, 5, 4, 50.00, 200.00, '2025-08-21 13:21:24', 'NaJwf6LoEMYiT3ap86nBsn'),
(2, 1, 11, 3, 220.00, 660.00, '2025-08-21 13:21:24', 'NaJwf6LoEMYiT3ap86nBsn'),
(3, 1, 16, 1, 4699.00, 4699.00, '2025-08-21 13:21:24', 'NaJwf6LoEMYiT3ap86nBsn'),
(4, 1, 13, 1, 450.00, 450.00, '2025-08-21 13:21:24', 'NaJwf6LoEMYiT3ap86nBsn');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `user_id`, `product_id`, `quantity`, `sale_date`, `amount`) VALUES
(1, 1, 5, 9, '2025-06-08 13:15:10', 450.00),
(2, 1, 4, 9, '2025-06-08 13:15:10', 1710.00),
(3, 1, 5, 15, '2025-06-08 13:20:25', 750.00),
(4, 1, 4, 1, '2025-06-08 13:23:13', 190.00),
(5, 1, 5, 2, '2025-06-10 08:25:26', 100.00),
(6, 1, 7, 28, '2025-08-03 13:50:06', 28.00),
(7, 1, 13, 3, '2025-08-03 13:53:45', 1350.00),
(8, 1, 11, 2, '2025-08-03 13:53:45', 440.00),
(9, 1, 7, 2, '2025-08-03 13:55:30', 1998.00),
(10, 1, 8, 1, '2025-08-05 14:12:45', 1000.00),
(11, 1, 16, 1, '2025-08-05 14:13:21', 4699.00),
(12, 1, 9, 2, '2025-08-05 14:13:21', 45998.00),
(13, 1, 10, 1, '2025-08-10 12:05:51', 450.00),
(14, 1, 11, 1, '2025-08-10 12:05:51', 220.00),
(16, 1, 17, 1, '2025-08-20 07:11:48', 598.00),
(17, 4, 11, 1, '2025-08-20 07:19:05', 220.00),
(18, 4, 13, 1, '2025-08-20 07:19:05', 450.00),
(19, 1, 5, 4, '2025-08-21 13:21:24', 200.00),
(20, 1, 11, 3, '2025-08-21 13:21:24', 660.00),
(21, 1, 16, 1, '2025-08-21 13:21:24', 4699.00),
(22, 1, 13, 1, '2025-08-21 13:21:24', 450.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employee','user') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'nischal_knl', '$2y$10$75v3WQwY83i0qfKIenFyl.nF3JuXBwT2ZK1x8thlKYd68NLHfsxF6', 'user', '2025-06-04 13:15:34'),
(2, 'nischal', '$2y$10$dQRvC8VlOOCxChoNVs7hGOlZ3fY/p8g8KIaBaQpElaeVjZVQiYiFG', 'admin', '2025-06-04 13:16:24'),
(3, 'rajib', '$2y$10$oTc8y635/vCaMOi3I6W6OeCI1MiSXFt8k4M84354YV7yKIqmSxoUy', 'employee', '2025-06-04 13:17:04'),
(4, 'Shristi', '$2y$10$rZN510OeIzE8yxzq9L4ltuuMglSd2MDh63zf861a/pLI4YEWX7LTi', 'user', '2025-08-20 07:16:39'),
(5, 'admin', '$2y$10$kP.bdkT982c55tkLqkRfhOiYQjFUwagwokLNRpiWch/yDWf9iMumG', 'admin', '2025-10-26 10:46:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `category_relations`
--
ALTER TABLE `category_relations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_relation` (`category_id`,`related_category_id`),
  ADD KEY `related_category_id` (`related_category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `purchase_history`
--
ALTER TABLE `purchase_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `idx_purchase_history_user_date` (`user_id`,`purchased_at`),
  ADD KEY `idx_purchase_history_product` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `category_relations`
--
ALTER TABLE `category_relations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `purchase_history`
--
ALTER TABLE `purchase_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `category_relations`
--
ALTER TABLE `category_relations`
  ADD CONSTRAINT `category_relations_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `category_relations_ibfk_2` FOREIGN KEY (`related_category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `purchase_history`
--
ALTER TABLE `purchase_history`
  ADD CONSTRAINT `purchase_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `purchase_history_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
