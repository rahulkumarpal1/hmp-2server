<?php
// g:/hmp/backend_php/models/Schema.php

require_once __DIR__ . '/../config/database.php';

class Schema {
    public static function initTables() {
        $db = Database::getConnection();

        $queries = [
            // Users Table
            "CREATE TABLE IF NOT EXISTS `users` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(255) NULL,
                `email` VARCHAR(255) NOT NULL UNIQUE,
                `gender` VARCHAR(50) NULL,
                `phone` VARCHAR(50) NULL,
                `address` TEXT NULL,
                `address_line_2` TEXT NULL,
                `address_line_3` TEXT NULL,
                `city` VARCHAR(100) NULL,
                `state` VARCHAR(100) NULL,
                `pin_code` VARCHAR(50) NULL,
                `country` VARCHAR(100) NULL,
                `country_code` VARCHAR(50) NULL,
                `reason_code` VARCHAR(50) NULL,
                `status` TINYINT(1) NOT NULL DEFAULT 0,
                `providerId` VARCHAR(255) NULL,
                `provider` VARCHAR(255) NULL,
                `otp` VARCHAR(50) NULL,
                `otp_expires_at` DATETIME NULL,
                `otp_resend_count` INT NOT NULL DEFAULT 0,
                `otp_last_sent_at` DATETIME NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Roles Table
            "CREATE TABLE IF NOT EXISTS `roles` (
                `id` INT PRIMARY KEY,
                `name` VARCHAR(255) NOT NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // User Roles Junction Table
            "CREATE TABLE IF NOT EXISTS `user_roles` (
                `userId` INT NOT NULL,
                `roleId` INT NOT NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`userId`, `roleId`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Patients Table
            "CREATE TABLE IF NOT EXISTS `patients` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `patientName` VARCHAR(255) NULL,
                `gender` VARCHAR(50) NULL,
                `age` VARCHAR(50) NULL,
                `mobile` VARCHAR(50) NULL,
                `address` VARCHAR(255) NULL,
                `city` VARCHAR(100) NULL,
                `state` VARCHAR(100) NULL,
                `country` VARCHAR(100) NULL,
                `tataId` VARCHAR(100) NULL,
                `opdType` VARCHAR(100) NULL,
                `opdNo` VARCHAR(100) NULL,
                `department` VARCHAR(255) NULL,
                `consultant` VARCHAR(255) NULL,
                `diagnosis` VARCHAR(255) NULL,
                `diseaseStage` VARCHAR(255) NULL,
                `protocol` VARCHAR(255) NULL,
                `suitableForClinicalTrial` VARCHAR(100) NULL,
                `status` VARCHAR(100) DEFAULT 'registered',
                `extractedText` TEXT NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Appointments Table
            "CREATE TABLE IF NOT EXISTS `appointments` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `patientId` INT NULL,
                `doctorId` INT NULL,
                `date` DATE NULL,
                `time` VARCHAR(100) NULL,
                `status` VARCHAR(100) DEFAULT 'Scheduled',
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Followups Table
            "CREATE TABLE IF NOT EXISTS `followups` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `patientId` INT NULL,
                `doctorId` INT NULL,
                `appointmentId` INT NULL,
                `notes` TEXT NULL,
                `prescription` TEXT NULL,
                `nextAppointmentDate` DATE NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Addresses Table
            "CREATE TABLE IF NOT EXISTS `addresses` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `title` VARCHAR(100) NULL,
                `full_name` VARCHAR(255) NOT NULL,
                `address_line_1` TEXT NULL,
                `address_line_2` TEXT NULL,
                `address_line_3` TEXT NULL,
                `city` VARCHAR(100) NOT NULL,
                `state` VARCHAR(100) NULL,
                `pin_code` VARCHAR(50) NULL,
                `country` VARCHAR(100) NULL,
                `country_code` VARCHAR(50) NULL,
                `reason_code` VARCHAR(50) NULL,
                `phone_number` VARCHAR(50) NULL,
                `email` VARCHAR(255) NULL,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `is_shipping` TINYINT(1) NOT NULL DEFAULT 0,
                `is_billing` TINYINT(1) NOT NULL DEFAULT 0,
                `is_default` TINYINT(1) NOT NULL DEFAULT 0,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Passwords Table
            "CREATE TABLE IF NOT EXISTS `passwords` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `password` VARCHAR(255) NULL,
                `password_status` VARCHAR(100) NULL,
                `discarded_reason` TEXT NULL,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // Password Resets Table
            "CREATE TABLE IF NOT EXISTS `password_resets` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `token` TEXT NULL,
                `status` TINYINT(1) NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            // User Verifications Table
            "CREATE TABLE IF NOT EXISTS `user_verifications` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `uniqueString` VARCHAR(255) NOT NULL UNIQUE,
                `expireAt` DATETIME NULL,
                `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
        ];

        foreach ($queries as $sql) {
            $db->exec($sql);
        }

        // Seed roles if missing
        $rolesToSeed = [
            1 => 'super_admin',
            2 => 'admin',
            3 => 'customer',
            10 => 'Resident',
            11 => 'Staff',
            12 => 'Navigator',
            13 => 'Consultant'
        ];

        foreach ($rolesToSeed as $rid => $rname) {
            $rStmt = $db->prepare("INSERT IGNORE INTO `roles` (`id`, `name`) VALUES (?, ?)");
            $rStmt->execute([$rid, $rname]);
        }

        // Seed default test users
        $testUsers = [
            ['email' => 'admin@test.com', 'name' => 'Admin User', 'phone' => '9876543210', 'role' => 'admin'],
            ['email' => 'superadmin@test.com', 'name' => 'Super Admin', 'phone' => '9876543215', 'role' => 'super_admin'],
            ['email' => 'staff@test.com', 'name' => 'Test Staff', 'phone' => '9876543211', 'role' => 'Staff'],
            ['email' => 'resident@test.com', 'name' => 'Test Resident', 'phone' => '9876543212', 'role' => 'Resident'],
            ['email' => 'navigator@test.com', 'name' => 'Test Navigator', 'phone' => '9876543213', 'role' => 'Navigator'],
            ['email' => 'consultant@test.com', 'name' => 'Test Consultant', 'phone' => '9876543214', 'role' => 'Consultant'],
        ];

        $hashedPass = password_hash('123', PASSWORD_BCRYPT);

        foreach ($testUsers as $tu) {
            $checkStmt = $db->prepare("SELECT `id` FROM `users` WHERE `email` = ?");
            $checkStmt->execute([$tu['email']]);
            $u = $checkStmt->fetch();

            $roleQuery = $db->prepare("SELECT `id` FROM `roles` WHERE `name` = ? LIMIT 1");
            $roleQuery->execute([$tu['role']]);
            $rRow = $roleQuery->fetch();
            $roleId = $rRow ? $rRow['id'] : 3;

            if (!$u) {
                $ins = $db->prepare("INSERT INTO `users` (`name`, `email`, `phone`, `status`) VALUES (?, ?, ?, 1)");
                $ins->execute([$tu['name'], $tu['email'], $tu['phone']]);
                $userId = $db->lastInsertId();
            } else {
                $userId = $u['id'];
            }

            // Assign role
            $rStmt = $db->prepare("INSERT IGNORE INTO `user_roles` (`userId`, `roleId`) VALUES (?, ?)");
            $rStmt->execute([$userId, $roleId]);

            // Ensure active password '123'
            $passCheck = $db->prepare("SELECT `id` FROM `passwords` WHERE `user_id` = ? AND `is_active` = 1");
            $passCheck->execute([$userId]);
            if (!$passCheck->fetch()) {
                $pStmt = $db->prepare("INSERT INTO `passwords` (`user_id`, `password`, `is_active`) VALUES (?, ?, 1)");
                $pStmt->execute([$userId, $hashedPass]);
            }
        }
    }
}
