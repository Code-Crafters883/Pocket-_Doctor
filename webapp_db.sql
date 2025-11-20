-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 08:47 PM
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
-- Database: `webapp_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('super_admin','admin','moderator') DEFAULT 'admin',
  `phone` varchar(20) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `phone`, `last_login`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@pocketdoctor.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin', '+92-300-1234567', NULL, 'active', '2025-11-09 17:51:45', '2025-11-09 17:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_permissions`
--

CREATE TABLE `admin_permissions` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `permission_key` varchar(100) NOT NULL,
  `permission_value` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_permissions`
--

INSERT INTO `admin_permissions` (`id`, `role`, `permission_key`, `permission_value`, `created_at`) VALUES
(1, 'super_admin', 'manage_admins', 1, '2025-11-09 17:51:45'),
(2, 'super_admin', 'manage_doctors', 1, '2025-11-09 17:51:45'),
(3, 'super_admin', 'manage_patients', 1, '2025-11-09 17:51:45'),
(4, 'super_admin', 'manage_appointments', 1, '2025-11-09 17:51:45'),
(5, 'super_admin', 'view_reports', 1, '2025-11-09 17:51:45'),
(6, 'super_admin', 'system_settings', 1, '2025-11-09 17:51:45'),
(7, 'admin', 'manage_doctors', 1, '2025-11-09 17:51:45'),
(8, 'admin', 'manage_patients', 1, '2025-11-09 17:51:45'),
(9, 'admin', 'manage_appointments', 1, '2025-11-09 17:51:45'),
(10, 'admin', 'view_reports', 1, '2025-11-09 17:51:45'),
(11, 'admin', 'system_settings', 0, '2025-11-09 17:51:45'),
(12, 'moderator', 'manage_doctors', 0, '2025-11-09 17:51:45'),
(13, 'moderator', 'manage_patients', 1, '2025-11-09 17:51:45'),
(14, 'moderator', 'manage_appointments', 1, '2025-11-09 17:51:45'),
(15, 'moderator', 'view_reports', 1, '2025-11-09 17:51:45'),
(16, 'moderator', 'system_settings', 0, '2025-11-09 17:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `purpose` text DEFAULT NULL,
  `status` enum('BOOKED','COMPLETED','CANCELLED') DEFAULT 'BOOKED',
  `prescription` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `patient_name` varchar(100) DEFAULT NULL,
  `patient_email` varchar(100) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `doctor` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `purpose`, `status`, `prescription`, `created_at`, `patient_name`, `patient_email`, `department`, `doctor`) VALUES
(1, NULL, NULL, '2025-11-11', '03:06:00', NULL, 'BOOKED', NULL, '2025-11-07 19:09:02', 'AK', 'ak@gmail.com', 'Neurology', 'Dr. Tan'),
(2, NULL, NULL, '2025-11-11', '03:06:00', NULL, 'BOOKED', NULL, '2025-11-07 19:15:05', 'AK', 'ak@gmail.com', 'Neurology', 'Dr. Tan'),
(3, NULL, NULL, '2025-11-11', '14:27:00', NULL, 'BOOKED', NULL, '2025-11-08 06:24:45', 'mehak', 'mehak26@gmail.com', 'Dermatology', 'Dr. Batool'),
(4, NULL, NULL, '2025-11-18', '16:14:00', NULL, 'BOOKED', NULL, '2025-11-08 08:11:19', 'AK', 'ak@gmail.com', 'Dermatology', 'Dr. Batool'),
(5, NULL, NULL, '2025-11-12', '23:15:00', NULL, 'COMPLETED', NULL, '2025-11-09 14:11:18', 'AK', 'arefakaizar@gmail.com', 'Cardiology', 'Dr. Jinnah'),
(6, NULL, NULL, '2025-11-07', '23:02:00', NULL, 'BOOKED', 'ggg', '2025-11-09 14:58:09', 'mk', 'mk@gmail.com', 'Cardiology', 'Dr. Jinnah');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualifications` text DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `availability_days` varchar(50) DEFAULT NULL,
  `availability_start_time` time DEFAULT NULL,
  `availability_end_time` time DEFAULT NULL,
  `languages` varchar(200) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) DEFAULT 'password'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `email`, `department`, `specialization`, `qualifications`, `experience_years`, `consultation_fee`, `phone`, `address`, `bio`, `profile_image`, `availability_days`, `availability_start_time`, `availability_end_time`, `languages`, `status`, `created_at`, `updated_at`, `password`) VALUES
(18, 'Dr. Jinnah', 'dr.jinnah@hospital.com', 'Cardiology', 'Interventional Cardiology', 'MBBS, MD - Cardiology, DM - Cardiology', 15, 100.00, '+92-300-1234567', 'Medical Center, Cardiology Department, Karachi, Pakistan', 'Dr. Jinnah is a highly experienced cardiologist with over 15 years of practice. He specializes in interventional cardiology and has performed numerous successful heart surgeries.', NULL, 'Mon-Fri', '09:00:00', '17:00:00', 'English, Urdu, Hindi', 'active', '2025-11-09 15:11:12', '2025-11-09 15:11:12', 'password'),
(19, 'Dr. Liaquat Ali Khan', 'dr.liaquat@hospital.com', 'Neurology', 'Neurological Surgery', 'MBBS, MD - Neurology, DM - Neurology', 12, 120.00, '+92-300-1234568', 'Neuro Center, Neurology Department, Karachi, Pakistan', 'Dr. Liaquat Ali Khan is a renowned neurologist with extensive experience in treating complex neurological disorders.', NULL, 'Mon-Fri', '08:00:00', '16:00:00', 'English, Urdu', 'active', '2025-11-09 15:11:12', '2025-11-09 15:11:12', 'password'),
(20, 'Dr. Batool', 'batool@gmail.com', 'Neurology', 'nuerosurgeon', '10 years', 7, 300.00, '+92 300 1234567', NULL, NULL, NULL, NULL, NULL, NULL, 'English, Urdu', 'active', '2025-11-09 17:54:35', '2025-11-09 17:54:35', 'password');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'clinic_name', 'Pocket Doctor', 'Name of the medical clinic', NULL, '2025-11-09 17:51:45'),
(2, 'clinic_phone', '+92-300-1234567', 'Primary clinic phone number', NULL, '2025-11-09 17:51:45'),
(3, 'clinic_email', 'info@pocketdoctor.com', 'Primary clinic email', NULL, '2025-11-09 17:51:45'),
(4, 'clinic_address', 'Medical Center, Karachi, Pakistan', 'Clinic physical address', NULL, '2025-11-09 17:51:45'),
(5, 'working_hours_start', '09:00:00', 'Clinic opening time', NULL, '2025-11-09 17:51:45'),
(6, 'working_hours_end', '17:00:00', 'Clinic closing time', NULL, '2025-11-09 17:51:45'),
(7, 'appointment_duration', '30', 'Default appointment duration in minutes', NULL, '2025-11-09 17:51:45'),
(8, 'max_daily_appointments', '20', 'Maximum appointments per doctor per day', NULL, '2025-11-09 17:51:45'),
(9, 'system_maintenance', '0', 'System maintenance mode (0=off, 1=on)', NULL, '2025-11-09 17:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `age`) VALUES
(1, 'arefa', 'arefakaizar@gmail.com', 20),
(2, 'mehak', 'ak@gmail.com', 18);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `admin_permissions`
--
ALTER TABLE `admin_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_permissions`
--
ALTER TABLE `admin_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
