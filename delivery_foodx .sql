
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";




CREATE DATABASE delivery_foodx;
USE delivery_foodx;




CREATE TABLE `admin_dashboard_summary` (
`total_customers` bigint(21)
,`total_orders` bigint(21)
,`completed_orders` bigint(21)
,`pending_orders` bigint(21)
,`total_income` decimal(32,2)
,`total_riders` bigint(21)
,`total_vehicles` bigint(21)
,`total_items` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`admin_id`, `username`, `password`, `full_name`, `email`, `role`, `created_at`) VALUES
(6, 'admin', '$2y$10$hIuSXuaAnQWCAmx94M8fLufxykSxrZaW0tuZeDDdVIgHr/XR5rqr6', 'System Administrator', 'admin@foodhub.com', 'admin', '2025-11-29 15:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Fast Food', 'Burgers, fries, pizza, etc.', '2025-11-07 09:37:10'),
(2, 'Drinks', 'Soft drinks, juices, shakes', '2025-11-07 09:37:10'),
(3, 'Desserts', 'Cakes, ice cream, sweets', '2025-11-07 09:37:10');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `nic` varchar(20) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `location_no` varchar(50) DEFAULT NULL,
  `lane` varchar(100) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `username`, `password`, `full_name`, `nic`, `contact_no`, `dob`, `location_no`, `lane`, `street`, `city`, `created_at`) VALUES
('FH-328610', 'sample', '$2y$10$vTK2nFus6KgqvXcZwUlH9uXJBmve780dX3Kw0kZSYAAjkA/3FRBKW', 'Dhananjaya Dilshan', '111111111111', '11111111111111111111', '2025-11-13', '11111', '1111', 'NO:32/6,NEAR THE SCHOOL,', 'Rammalawarapitiya', '2025-11-10 04:38:08'),
('FH-526226', 'demo', '$2y$10$RsxBpfenG2FB67mBVwPPw.UZdKS8upxYp.RmEl55FosdmOQWuOj32', 'Dhananjaya Dilshan', '111111111111', '11111111111111111111', '2025-10-29', '11111', '1111', 'NO:32/6,NEAR THE SCHOOL,', 'Rammalawarapitiya', '2025-11-24 05:56:46');

-- --------------------------------------------------------

--
-- Table structure for table `dependents`
--

CREATE TABLE `dependents` (
  `dependent_id` varchar(50) NOT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `dependent_name` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_id` int(11) NOT NULL,
  `item_id` varchar(50) DEFAULT NULL,
  `ingredient_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` varchar(50) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `item_image` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `item_name`, `price`, `category_id`, `description`, `item_image`, `status`, `created_at`) VALUES
('ITM003', 'Chocolate Milkshake', 550.00, 2, 'Thick chocolate shake.', 'uploads/choco_milkshake.jpg', 'active', '2025-11-07 09:37:10'),
('ITM010', 'Chicken Burger', 750.00, 1, 'Crispy chicken patty with cheese and mayo.', 'uploads/items/item_1764562344_692d15a8c01e1.jpg', 'active', '2025-12-01 03:49:39'),
('ITM011', 'Beef Burger', 850.00, 1, 'Juicy beef patty with lettuce and cheese.', 'uploads/items/item_1764562354_692d15b237bae.jpg', 'active', '2025-12-01 03:49:39'),
('ITM012', 'Cheese Pizza', 1450.00, 1, 'Large cheese pizza with extra cheese.', 'uploads/items/item_1764562107_692d14bb75bd8.jpg', 'active', '2025-12-01 03:49:39'),
('ITM013', 'Veggie Pizza', 1350.00, 1, 'Fresh vegetables with mozzarella cheese.', 'uploads/items/item_1764562128_692d14d029f79.jpg', 'active', '2025-12-01 03:49:39'),
('ITM014', 'Chicken Shawarma', 550.00, 1, 'Grilled chicken wrapped with garlic sauce.', 'uploads/items/item_1764562440_692d16088b8bb.jpg', 'active', '2025-12-01 03:49:39'),
('ITM015', 'French Fries', 350.00, 1, 'Crispy golden fries with seasoning.', 'uploads/items/item_1764562159_692d14ef9be45.jpg', 'active', '2025-12-01 03:49:39'),
('ITM016', 'Hotdog', 600.00, 1, 'Classic hotdog with mustard and sauces.', 'uploads/items/item_1764562217_692d1529969de.jpg', 'active', '2025-12-01 03:49:39'),
('ITM017', 'Chicken Submarine', 900.00, 1, 'Long chicken submarine with salad.', 'uploads/items/item_1764562229_692d153536da0.jpg', 'active', '2025-12-01 03:49:39'),
('ITM018', 'BBQ Chicken Wings', 950.00, 1, 'Spicy BBQ wings with dipping sauce.', 'uploads/items/item_1764562240_692d1540254dc.jpg', 'active', '2025-12-01 03:49:39'),
('ITM019', 'Grilled Sandwich', 500.00, 1, 'Grilled bread stuffed with vegetables.', 'uploads/items/item_1764562413_692d15ed05d20.jpg', 'active', '2025-12-01 03:49:39'),
('ITM020', 'Mango Juice', 450.00, 2, 'Fresh mango juice served chilled.', 'uploads/items/item_1764563686_692d1ae6cd8cb.jpg', 'active', '2025-12-01 03:49:39'),
('ITM021', 'Lime Soda', 300.00, 2, 'Sparkling lime soda with ice.', 'uploads/items/item_1764563799_692d1b5711b88.jpg', 'active', '2025-12-01 03:49:39'),
('ITM022', 'Iced Coffee', 550.00, 2, 'Cold coffee with milk and ice.', 'uploads/items/item_1764563708_692d1afcc850a.jpg', 'active', '2025-12-01 03:49:39'),
('ITM023', 'Pepsi Can', 250.00, 2, 'Chilled Pepsi can.', 'uploads/items/item_1764563717_692d1b0543a39.jpg', 'active', '2025-12-01 03:49:39'),
('ITM024', 'Orange Juice', 420.00, 2, 'Freshly squeezed orange juice.', 'uploads/items/item_1764563726_692d1b0eb6eb0.jpg', 'active', '2025-12-01 03:49:39'),
('ITM025', 'Chocolate Milkshake', 600.00, 2, 'Thick chocolate shake.', 'uploads/items/item_1764563762_692d1b328fc68.jpg', 'active', '2025-12-01 03:49:39'),
('ITM026', 'Strawberry Milkshake', 620.00, 2, 'Creamy strawberry milkshake.', 'uploads/items/item_1764563773_692d1b3d7ce72.jpg', 'active', '2025-12-01 03:49:39'),
('ITM027', 'Faluda', 700.00, 2, 'A sweet Sri Lankan faluda drink.', 'uploads/items/item_1764563751_692d1b2733f4e.jpg', 'active', '2025-12-01 03:49:39'),
('ITM028', 'Vanilla Milkshake', 580.00, 2, 'Smooth vanilla shake with ice cream.', 'uploads/items/item_1764563784_692d1b48c1924.jpg', 'active', '2025-12-01 03:49:39'),
('ITM029', 'Energy Drink', 350.00, 2, 'Refreshing energy drink.', 'uploads/items/item_1764563811_692d1b63deaf8.jpg', 'active', '2025-12-01 03:49:39'),
('ITM030', 'Chocolate Cake', 650.00, 3, 'Rich chocolate layered cake.', 'uploads/items/item_1764562990_692d182e042fc.jpg', 'active', '2025-12-01 03:49:39'),
('ITM031', 'Cheesecake', 700.00, 3, 'Creamy cheesecake slice.', 'uploads/items/item_1764563035_692d185b5310a.jpg', 'active', '2025-12-01 03:49:39'),
('ITM032', 'Ice Cream Cup', 300.00, 3, 'Vanilla and chocolate mix.', 'uploads/items/item_1764563056_692d18708c739.jpg', 'active', '2025-12-01 03:49:39'),
('ITM033', 'Fruit Salad', 550.00, 3, 'Mixed fresh fruits with cream.', 'uploads/items/item_1764563015_692d1847bad7b.jpg', 'active', '2025-12-01 03:49:39'),
('ITM034', 'Brownie', 400.00, 3, 'Chocolate brownie with nuts.', 'uploads/items/item_1764563070_692d187ec8cd9.jpg', 'active', '2025-12-01 03:49:39'),
('ITM035', 'Waffle with Honey', 750.00, 3, 'Warm waffle topped with honey.', 'uploads/items/item_1764563084_692d188cb20ab.jpg', 'active', '2025-12-01 03:49:39'),
('ITM036', 'Pudding', 350.00, 3, 'Caramel pudding dessert.', 'uploads/items/item_1764563113_692d18a9bfad1.jpg', 'active', '2025-12-01 03:49:39'),
('ITM037', 'Doughnut', 200.00, 3, 'Sugar-glazed doughnut.', 'uploads/items/item_1764563173_692d18e509bf0.jpg', 'active', '2025-12-01 03:49:39'),
('ITM038', 'Cupcake', 250.00, 3, 'Cream-topped chocolate cupcake.', 'uploads/items/item_1764563160_692d18d8bb5a4.jpg', 'active', '2025-12-01 03:49:39'),
('ITM039', 'Ice Cream Sundae', 700.00, 3, 'Ice cream with chocolate topping.', 'uploads/items/item_1764563146_692d18caa58e3.jpg', 'active', '2025-12-01 03:49:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(50) NOT NULL,
  `customer_id` varchar(50) DEFAULT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `order_status` varchar(50) DEFAULT 'Pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `employee_id`, `total_amount`, `order_status`, `payment_method`, `created_at`) VALUES
('OD-137431', 'FH-328610', NULL, 2113.50, 'Confirmed', 'Cash on Delivery', '2025-11-10 05:31:42'),
('OD-254836', 'FH-328610', NULL, 937.50, 'Confirmed', 'Cash on Delivery', '2025-11-11 06:55:21'),
('OD-296970', 'FH-328610', NULL, 1410.00, 'Confirmed', 'Cash on Delivery', '2025-11-10 08:50:53'),
('OD-992292', 'FH-328610', NULL, 4450.00, 'Confirmed', 'Cash on Delivery', '2025-11-13 03:42:33'),
('ORD-897907', 'FH-526226', NULL, 750.00, 'Pending', NULL, '2025-11-24 05:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `item_id` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `quantity`, `price`, `created_at`) VALUES
(3, 'OD-137431', 'ITM003', 4, 467.50, '2025-11-10 05:38:14'),
(18, 'OD-992292', 'ITM003', 1, 550.00, '2025-11-26 07:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `customer_id` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `card_type` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `customer_id`, `amount`, `card_type`, `payment_status`, `created_at`) VALUES
(2, 'OD-137431', 'FH-328610', 2113.50, NULL, 'pending', '2025-11-10 06:53:48'),
(3, 'OD-296970', 'FH-328610', 1410.00, NULL, 'pending', '2025-11-10 08:51:24'),
(4, 'OD-296970', 'FH-328610', 1410.00, NULL, 'pending', '2025-11-10 08:51:24'),
(5, 'OD-254836', 'FH-328610', 937.50, NULL, 'pending', '2025-11-11 06:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `riders`
--

CREATE TABLE `riders` (
  `employee_id` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `license_no` varchar(50) DEFAULT NULL,
  `location_no` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riders`
--

INSERT INTO `riders` (`employee_id`, `first_name`, `middle_name`, `last_name`, `dob`, `age`, `contact_no`, `license_no`, `location_no`, `status`, `created_at`) VALUES
('EMP-091393', 'Dhananjaya', 'ssdsd', 'Dilshan', '2025-11-05', 0, '11111111111111111111', 'saads', NULL, 'active', '2025-11-27 03:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `vehicle_id` varchar(50) NOT NULL,
  `vehicle_no` varchar(50) NOT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `assigned_rider` varchar(50) DEFAULT NULL,
  `current_meter` decimal(10,2) DEFAULT 0.00,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_meter`
--

CREATE TABLE `vehicle_meter` (
  `meter_id` int(11) NOT NULL,
  `vehicle_id` varchar(50) DEFAULT NULL,
  `total_distance` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure for view `admin_dashboard_summary`
--
DROP TABLE IF EXISTS `admin_dashboard_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `admin_dashboard_summary`  AS SELECT (select count(0) from `customers`) AS `total_customers`, (select count(0) from `orders`) AS `total_orders`, (select count(0) from `orders` where `orders`.`order_status` = 'Completed') AS `completed_orders`, (select count(0) from `orders` where `orders`.`order_status` = 'Pending') AS `pending_orders`, (select ifnull(sum(`payments`.`amount`),0) from `payments` where `payments`.`payment_status` = 'completed') AS `total_income`, (select count(0) from `riders` where `riders`.`status` = 'active') AS `total_riders`, (select count(0) from `vehicles` where `vehicles`.`status` = 'active') AS `total_vehicles`, (select count(0) from `items` where `items`.`status` = 'active') AS `total_items` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `dependents`
--
ALTER TABLE `dependents`
  ADD PRIMARY KEY (`dependent_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `riders`
--
ALTER TABLE `riders`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD UNIQUE KEY `vehicle_no` (`vehicle_no`),
  ADD KEY `assigned_rider` (`assigned_rider`);

--
-- Indexes for table `vehicle_meter`
--
ALTER TABLE `vehicle_meter`
  ADD PRIMARY KEY (`meter_id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicle_meter`
--
ALTER TABLE `vehicle_meter`
  MODIFY `meter_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dependents`
--
ALTER TABLE `dependents`
  ADD CONSTRAINT `dependents_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `riders` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `riders` (`employee_id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_ibfk_1` FOREIGN KEY (`assigned_rider`) REFERENCES `riders` (`employee_id`) ON DELETE SET NULL;

--
-- Constraints for table `vehicle_meter`
--
ALTER TABLE `vehicle_meter`
  ADD CONSTRAINT `vehicle_meter_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
