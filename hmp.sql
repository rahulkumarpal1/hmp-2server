-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 25, 2026 at 08:54 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hmp`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `address_line_1` text,
  `address_line_2` text,
  `address_line_3` text,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `reason_code` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_shipping` tinyint(1) NOT NULL DEFAULT '0',
  `is_billing` tinyint(1) NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patientId` int DEFAULT NULL,
  `doctorId` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'Scheduled',
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `patientId` (`patientId`),
  KEY `doctorId` (`doctorId`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patientId`, `doctorId`, `date`, `time`, `status`, `createdAt`, `updatedAt`) VALUES
(1, 4, NULL, '2026-08-26', '10:00 AM', 'Arrived', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 6, NULL, '0000-00-00', '11:30 AM', 'Scheduled', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 7, 29, '0000-00-00', '10:30 AM', 'Completed', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 7, 29, '0000-00-00', '11:30 AM', 'Completed', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 7, 29, '2025-06-11', '10:00 AM', 'Scheduled', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `followups`
--

DROP TABLE IF EXISTS `followups`;
CREATE TABLE IF NOT EXISTS `followups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patientId` int DEFAULT NULL,
  `doctorId` int DEFAULT NULL,
  `appointmentId` int DEFAULT NULL,
  `notes` text,
  `prescription` text,
  `nextAppointmentDate` date DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `patientId` (`patientId`),
  KEY `doctorId` (`doctorId`),
  KEY `appointmentId` (`appointmentId`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `followups`
--

INSERT INTO `followups` (`id`, `patientId`, `doctorId`, `appointmentId`, `notes`, `prescription`, `nextAppointmentDate`, `createdAt`, `updatedAt`) VALUES
(1, 7, 29, 4, 'Sesdfds', '', '2025-06-11', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `passwords`
--

DROP TABLE IF EXISTS `passwords`;
CREATE TABLE IF NOT EXISTS `passwords` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `password_status` varchar(255) DEFAULT NULL,
  `discarded_reason` text,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `passwords`
--

INSERT INTO `passwords` (`id`, `user_id`, `password`, `password_status`, `discarded_reason`, `is_active`, `createdAt`, `updatedAt`) VALUES
(8, 8, '$2y$12$rsFdIaydXMQWrn6Mwmbso.Ahw8jKkGbHkRXIFD6h.6IWOdl9FYdzq', NULL, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(25, 26, '$2y$12$ST7ttztqZ2ajC4HJ9QmBKeulLFu1vbO9H/WGCDO8tEUfPdgVPsw4u', NULL, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(26, 27, '$2y$12$ST7ttztqZ2ajC4HJ9QmBKeulLFu1vbO9H/WGCDO8tEUfPdgVPsw4u', NULL, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(27, 28, '$2y$12$ST7ttztqZ2ajC4HJ9QmBKeulLFu1vbO9H/WGCDO8tEUfPdgVPsw4u', NULL, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(28, 29, '$2y$12$ST7ttztqZ2ajC4HJ9QmBKeulLFu1vbO9H/WGCDO8tEUfPdgVPsw4u', NULL, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 30, '$2y$12$wMo8yR68Hs86DKN.RIpgPOArhnSnjQFzj76WRVGKwxPSx6rGjtvW6', NULL, NULL, 0, '2026-08-25 13:18:35', '2026-08-25 13:18:35'),
(30, 30, '$2y$12$CVQxjMxTIQIw1V8rolMPs.Zmay6LYwrjsbrfVF0f2BW1wuD.nPaSu', NULL, NULL, 1, '2026-08-25 13:19:42', '2026-08-25 13:19:42');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `token` text,
  `status` tinyint(1) DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patientName` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `age` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `tataId` varchar(255) DEFAULT NULL,
  `opdType` varchar(255) DEFAULT NULL,
  `opdNo` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `consultant` varchar(255) DEFAULT NULL,
  `consultantId` int DEFAULT NULL,
  `diagnosis` varchar(255) DEFAULT NULL,
  `diseaseStage` varchar(255) DEFAULT NULL,
  `protocol` varchar(255) DEFAULT NULL,
  `suitableForClinicalTrial` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'registered',
  `registeredBy` int DEFAULT NULL,
  `extractedText` text,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patientName`, `gender`, `age`, `mobile`, `address`, `city`, `state`, `country`, `tataId`, `opdType`, `opdNo`, `department`, `consultant`, `consultantId`, `diagnosis`, `diseaseStage`, `protocol`, `suitableForClinicalTrial`, `status`, `registeredBy`, `extractedText`, `createdAt`, `updatedAt`) VALUES
(1, 'Armand Price', 'Other', 'Voluptatem laborum ', 'Sint adipisicing qu', 'Voluptatem qui cons', 'Et ex minima dolor s', 'Ex assumenda dolorib', 'Voluptas quod ut eum', 'Quam dicta eiusmod e', 'general', 'Aut nesciunt at mol', 'neuro', 'Itaque voluptatum ei', NULL, 'Ut in facere dicta a', 'Cum dolorum enim eni', 'curative', 'Yes', 'registered', NULL, '', '2026-08-21 02:02:36', '2026-08-21 02:02:36'),
(2, 'August Cruz', 'Female', 'Officiis ipsum labo', 'Laborum Non veritat', 'Ad non obcaecati eni', 'Earum quia laborum q', 'Dolore sapiente dolo', 'Quas non delectus d', 'Ipsum tempora cum m', 'general', 'Provident velit sed', 'head_neck', 'Temporibus soluta vo', NULL, 'Enim possimus aut n', 'Sapiente consequuntu', 'curative', 'No', 'registered', NULL, '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 'Hamilton Chan', 'Other', 'Quis cillum aut irur', 'Rerum molestias odit', 'Fuga Accusamus enim', 'Amet obcaecati sint', 'Eum ipsam reprehende', 'Illo soluta dolorem ', 'Nisi fugiat maxime s', 'private', 'Excepturi veritatis ', 'thoracic', 'Dolore earum sint ra', NULL, 'Dolor est ea autem ', 'Ut a rerum molestiae', 'curative', 'No', 'registered', NULL, '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 'John Doe Updated', 'Male', '45', '9998887770', 'Main Street', 'Mumbai', 'Maharashtra', 'India', 'TATA12345', 'general', 'OPD-101', 'thoracic', 'Dr. Sharma', NULL, 'Lung Cancer', 'II', 'curative', 'Yes', 'registered', NULL, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 'Fatima Butler', 'Female', 'Architecto fugiat cu', 'Et harum et eum dolo', 'Eius enim laboris ne', 'Nam totam earum occa', 'Distinctio Ea incid', 'Ex culpa quo sunt l', 'At nulla dicta molli', 'general', 'Et non qui voluptate', 'neuro', 'Molestiae similique ', NULL, 'Magna ut modi amet ', 'Deleniti ut sit sint', 'palliative', 'No', 'registered', NULL, '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 'Rahul Test', 'Male', '32', '8527419632', 'sdfsdfs', 'dfds', 'sdfds', 'sdf', 'sfsf', 'general', 'sdfds', '', 'sdfds', NULL, 'sdfsd', 'sdfds', 'palliative', 'Yes', 'registered', 1, '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 'Rahul Test', 'Male', '23', '8527419632', 'BBSC', 'sdsds', 'Uttar Pradesh', 'India', '123', 'general', '12345', 'neuro', '', 29, 'Jsdf', '4', 'palliative', 'Yes', 'registered', 30, '', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `createdAt`, `updatedAt`) VALUES
(1, 'Resident', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 'Staff', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 'Navigator', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 'Consultant', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 'super_admin', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sequelizemeta`
--

DROP TABLE IF EXISTS `sequelizemeta`;
CREATE TABLE IF NOT EXISTS `sequelizemeta` (
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`name`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `sequelizemeta`
--

INSERT INTO `sequelizemeta` (`name`) VALUES
('20221104075545-create_users_table.js'),
('20221104080251-create_role_table.js'),
('20221104082913-create_password_table.js'),
('20221104094358-create_password_reset_table.js'),
('20221108120907-modify_users_table.js'),
('20231118095243-addresses.js'),
('20240401104458-categories.js'),
('20240405065614-modifyCategoryTable.js'),
('20240405112818-postcategory.js'),
('20240405112830-posts.js'),
('20240405112922-post_comments.js'),
('20240412102632-category_faq.js'),
('20240413103854-products.js'),
('20240413103908-product_tags.js'),
('20240413103921-product_gallery.js'),
('20240413103940-product_category.js'),
('20240416104033-media.js'),
('20240511081138-review.js'),
('20240511103151-review_images.js'),
('20240617115857-wishlist.js'),
('20241205050741-variation.js'),
('20241212074335-category_attributes.js'),
('20241214055233-product_variation_images.js'),
('20250110084104-product_variation_contents.js'),
('20250124104219-settings.js'),
('20250203120722-cart.js'),
('20250217055806-specification.js'),
('20250217080547-product_specification.js'),
('20250311072451-product_faqs.js'),
('20250324124544-orders.js'),
('20250324130320-order_items.js'),
('20250327054536-menus.js'),
('20250328053811-menuItems.js'),
('20250516064936-payments.js'),
('20250527071126-coupons.js'),
('20250530072541-seo.js'),
('20250819101702-sessions.js'),
('20250820062849-order_notes.js'),
('20250827052420-refunds.js'),
('20250827052846-refund_items.js');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `phone` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `address` text,
  `address_line_2` text,
  `address_line_3` text,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `country_code` varchar(50) DEFAULT NULL,
  `reason_code` varchar(50) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `supervisorId` int DEFAULT NULL,
  `providerId` varchar(255) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expires_at` datetime DEFAULT NULL,
  `otp_resend_count` int NOT NULL DEFAULT '0',
  `otp_last_sent_at` date DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `email_2` (`email`),
  UNIQUE KEY `email_3` (`email`),
  UNIQUE KEY `email_4` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `gender`, `phone`, `address`, `address_line_2`, `address_line_3`, `city`, `state`, `pin_code`, `country`, `country_code`, `reason_code`, `status`, `supervisorId`, `providerId`, `provider`, `otp`, `otp_expires_at`, `otp_resend_count`, `otp_last_sent_at`, `createdAt`, `updatedAt`) VALUES
(8, 'Super Admin', 'superadmin@test.com', NULL, '9876543215', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, 0, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(26, 'Test Staff', 'staff@test.com', NULL, '9876543211', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, 0, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(27, 'Test Resident', 'resident@test.com', NULL, '9876543212', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, 0, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(28, 'Test Navigator', 'navigator@test.com', NULL, '9876543213', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, 0, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 'Test Consultant', 'consultant@test.com', NULL, '9876543214', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, 0, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(30, 'Rahul Kumar Pal', 'rahultest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 26, NULL, NULL, NULL, NULL, 0, NULL, '2026-08-25 13:18:35', '2026-08-25 13:19:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE IF NOT EXISTS `user_roles` (
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `roleId` int NOT NULL,
  `userId` int NOT NULL,
  PRIMARY KEY (`roleId`,`userId`),
  KEY `userId` (`userId`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`createdAt`, `updatedAt`, `roleId`, `userId`) VALUES
('0000-00-00 00:00:00', '0000-00-00 00:00:00', 1, 27),
('2026-08-25 13:19:42', '2026-08-25 13:19:42', 1, 30),
('0000-00-00 00:00:00', '0000-00-00 00:00:00', 2, 26),
('0000-00-00 00:00:00', '0000-00-00 00:00:00', 3, 28),
('0000-00-00 00:00:00', '0000-00-00 00:00:00', 4, 29),
('0000-00-00 00:00:00', '0000-00-00 00:00:00', 5, 8);

-- --------------------------------------------------------

--
-- Table structure for table `user_verifications`
--

DROP TABLE IF EXISTS `user_verifications`;
CREATE TABLE IF NOT EXISTS `user_verifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `uniqueString` varchar(255) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `expireAt` datetime DEFAULT NULL,
  `updatedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniqueString` (`uniqueString`),
  UNIQUE KEY `uniqueString_2` (`uniqueString`),
  UNIQUE KEY `uniqueString_3` (`uniqueString`),
  UNIQUE KEY `uniqueString_4` (`uniqueString`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patientId`) REFERENCES `patients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctorId`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `followups`
--
ALTER TABLE `followups`
  ADD CONSTRAINT `followups_ibfk_1` FOREIGN KEY (`patientId`) REFERENCES `patients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `followups_ibfk_2` FOREIGN KEY (`doctorId`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `followups_ibfk_3` FOREIGN KEY (`appointmentId`) REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `passwords`
--
ALTER TABLE `passwords`
  ADD CONSTRAINT `passwords_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`roleId`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_verifications`
--
ALTER TABLE `user_verifications`
  ADD CONSTRAINT `user_verifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
