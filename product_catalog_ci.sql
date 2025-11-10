-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 01:48 PM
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
-- Database: `product_catalog_ci`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'default_product.jpg',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Aqua Bloom', '<ul><li>A refreshing floral fragrance with notes of jasmine, water lily, and citrus zest.</li><li>Perfect for daily wear.</li></ul>', 189.00, '1b8cb80d4d18aad352805f0620ed5412.png', '2025-10-30 22:06:44', '2025-10-30 16:10:52'),
(4, 'Velvet Noir', '<p>A deep, sensual perfume blending blackcurrant, vanilla, and patchouli for a luxurious evening scent.</p>', 200.00, '0232510e37c28bec80f0f0ae814e0522.jpeg', '2025-10-30 22:07:26', '2025-11-03 02:15:19'),
(5, 'Citrus Wave', '<ul><li>Light and energetic with a splash of lemon, bergamot, and orange blossom.</li><li>Ideal for active lifestyles.</li></ul>', 159.00, 'b337106b47fd61629517c9c5e1369a4e.jpg', '2025-10-30 22:07:58', '2025-10-30 16:22:56'),
(6, 'Rose Whisper', '<p>A romantic blend of fresh roses and white musk that leaves a soft, elegant trail.</p>', 199.00, '712ffeff812419e00ba99c78a7f508cb.png', '2025-10-30 22:08:23', '2025-10-30 16:11:44'),
(7, 'Amber Luxe', '<p>Warm amber and sandalwood mixed with hints of caramel, rich and captivating.</p>', 280.00, '53144ca4c930fbdc1151f79e963b4f8f.jpeg', '2025-10-30 22:08:50', '2025-11-03 02:15:43'),
(8, 'Ocean Mist', '<ul><li>Clean marine notes with lavender and driftwood&nbsp;</li><li>Reminiscent of a calm sea breeze.</li></ul>', 175.00, 'fbf7e1be142a083c320dde29ccd0c6b2.jpg', '2025-10-30 22:09:27', '2025-10-30 16:23:22'),
(9, 'Midnight Blossom', '<p>Dark cherry and plum wrapped in vanilla orchid, mysterious and charming.</p>', 230.00, '424251bd16aa17a7562de6a68ea70142.jpeg', '2025-10-30 22:09:53', '2025-10-30 16:15:11'),
(10, 'Pure Oud', '<p>Bold and timeless, made with real oud wood essence and spicy undertones for luxury seekers.</p>', 350.00, '33a2fad5b74c593ab0ff2075412b8493.jpg', '2025-10-30 22:10:10', '2025-10-30 16:12:43'),
(11, 'Lavender Sky', '<p>A soft blend of lavender, sage, and tonka bean for a soothing, fresh scent.</p>', 170.00, '8a3e4b95e005cd850883c74d6bfbe3ac.jpeg', '2025-10-30 22:10:34', '2025-10-30 16:15:36'),
(12, 'Golden Essence', '<ul><li>A unisex perfume with notes of amber, citrus, and honey.</li><li>Both elegant and warm.</li></ul>', 299.00, '8095037c1a8e46211373a20d89c7c72d.jpeg', '2025-10-30 22:11:05', '2025-10-30 16:23:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', 'admin', 'admin@example.com', 'admin', '2025-10-30 10:04:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
