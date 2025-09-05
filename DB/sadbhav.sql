-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2024 at 07:23 AM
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
-- Database: `sadbhav`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_patient`
--

CREATE TABLE `add_patient` (
  `id` int(11) NOT NULL,
  `sno` varchar(11) NOT NULL,
  `dept_name` varchar(30) NOT NULL,
  `dr` varchar(20) NOT NULL,
  `cdate` varchar(15) NOT NULL,
  `name` varchar(150) NOT NULL,
  `gender` varchar(7) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `dob` date NOT NULL,
  `age` int(11) NOT NULL,
  `wno` varchar(10) NOT NULL,
  `ono` varchar(10) NOT NULL,
  `weight` varchar(4) NOT NULL,
  `height` varchar(4) NOT NULL,
  `temprature` varchar(20) NOT NULL,
  `pulse` varchar(20) NOT NULL,
  `rr` varchar(20) NOT NULL,
  `bp` varchar(20) NOT NULL,
  `spo2` varchar(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `case_type` varchar(10) NOT NULL,
  `fees` varchar(5) NOT NULL,
  `ref` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL,
  `status` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `dlt` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_patient`
--

INSERT INTO `add_patient` (`id`, `sno`, `dept_name`, `dr`, `cdate`, `name`, `gender`, `last_name`, `dob`, `age`, `wno`, `ono`, `weight`, `height`, `temprature`, `pulse`, `rr`, `bp`, `spo2`, `address`, `case_type`, `fees`, `ref`, `time`, `status`, `created_at`, `dlt`) VALUES
(1, 'M-1', 'Medicine', 'Dr. Mahesh Rathod', '2024-10-04', 'Vibha Ben Patel', 'Female', '', '0000-00-00', 0, '9099531811', '1234567890', '11', '11', '', '', '', '', '', '                                                                                ', 'New Case', '500', '11', '18:27', 'ARRIVED', '2024-10-04 12:57:31', 0),
(2, 'G-1', 'Gaynec', 'Dr. Chintan Rathod', '2024-10-04', 'Meera Ben Vaghela', 'female', '', '0000-00-00', 20, '9099531811', '', '', '', '', '', '', '', '', '                                        ', 'New Case', '500', '', '18:59', 'ARRIVED', '2024-10-04 13:29:44', 0),
(3, 'O-1', 'Orthopedic', 'Dr. Fenil Shah', '2024-10-04', 'Saloni Ben Soni', 'female', '', '0000-00-00', 25, '9256874582', '', '', '', '', '', '', '', '', '', 'New Case', '500', '', '18:59', 'ARRIVED', '2024-10-04 13:30:47', 0);

-- --------------------------------------------------------

--
-- Table structure for table `admit_patient`
--

CREATE TABLE `admit_patient` (
  `id` int(11) NOT NULL,
  `sno` varchar(255) NOT NULL,
  `dr_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `room_no` varchar(255) NOT NULL,
  `room_price` varchar(20) NOT NULL,
  `room_type` varchar(255) NOT NULL,
  `bed_no` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `id` int(11) NOT NULL,
  `sno` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `bill_no` varchar(255) NOT NULL,
  `charge_name` varchar(50) NOT NULL,
  `charge_price` varchar(10) NOT NULL,
  `total_charge` varchar(20) NOT NULL,
  `discharge_date` varchar(255) NOT NULL,
  `date` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(11) NOT NULL,
  `dept_name` varchar(30) NOT NULL,
  `dr_name` varchar(30) NOT NULL,
  `qualification` varchar(30) NOT NULL,
  `dlt` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `dept_name`, `dr_name`, `qualification`, `dlt`) VALUES
(1, 'Medicine', 'Dr. Mahesh Rathod', 'M.D.(Medicine)', 0),
(2, 'Gaynec', 'Dr. Chintan Rathod', 'M.B.DGO', 0),
(3, 'Orthopedic', 'Dr. Fenil Shah', 'M.B.D.ortho', 0),
(4, 'Surgery', 'Dr. Mohit Maniya', 'M.B.DNB', 0),
(5, 'ENT', 'Dr. Krupa Vora', 'M.S (ENT)', 0),
(6, 'Pediatric', '-', '-', 0),
(7, 'Dental', 'Dr. Druvraj Chauhan', 'M.D.S', 0),
(8, 'Psychiatric', 'Dr. Prathmesh Shah', 'M.D (Psychiatric)', 0),
(9, 'General', '-', '-', 0);

-- --------------------------------------------------------

--
-- Table structure for table `discharge_summary`
--

CREATE TABLE `discharge_summary` (
  `id` int(11) NOT NULL,
  `sno` varchar(255) NOT NULL,
  `dr_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `doa` varchar(255) NOT NULL,
  `toa` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `provisional_diagnosis` longtext NOT NULL,
  `final_diagnosis` longtext NOT NULL,
  `clinical_history` longtext NOT NULL,
  `significant_past` longtext NOT NULL,
  `history_alcohlism` longtext NOT NULL,
  `investigation` longtext NOT NULL,
  `course` longtext NOT NULL,
  `opration` longtext NOT NULL,
  `treatment` longtext NOT NULL,
  `treatment_discharge` longtext NOT NULL,
  `condition_discharge` longtext NOT NULL,
  `advice_discharge` longtext NOT NULL,
  `diet_advice` longtext NOT NULL,
  `treating_dr` varchar(100) NOT NULL,
  `followup_date` varchar(255) NOT NULL,
  `followup_time` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opd_bill`
--

CREATE TABLE `opd_bill` (
  `id` int(11) NOT NULL,
  `sno` varchar(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `bill_no` varchar(10) NOT NULL,
  `charge_name` varchar(30) NOT NULL,
  `charge_price` varchar(5) NOT NULL,
  `total_charge` varchar(20) NOT NULL,
  `bill_date` varchar(20) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `dlt` varchar(10) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `date`, `name`, `email`, `password`, `created_at`, `dlt`) VALUES
(1, '2024-09-20', 'Admin', 'admin@gmail.com', '1234', '2024-09-20 10:50:15', '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_patient`
--
ALTER TABLE `add_patient`
  ADD PRIMARY KEY (`id`),
  ADD KEY `a_sno` (`sno`),
  ADD KEY `a_i` (`id`),
  ADD KEY `a_d` (`dr`),
  ADD KEY `a_c` (`cdate`),
  ADD KEY `a_n` (`name`),
  ADD KEY `a_w` (`wno`),
  ADD KEY `a_f` (`fees`),
  ADD KEY `a_s` (`status`),
  ADD KEY `a_case` (`case_type`),
  ADD KEY `a_cre` (`created_at`);

--
-- Indexes for table `admit_patient`
--
ALTER TABLE `admit_patient`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discharge_summary`
--
ALTER TABLE `discharge_summary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opd_bill`
--
ALTER TABLE `opd_bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_patient`
--
ALTER TABLE `add_patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admit_patient`
--
ALTER TABLE `admit_patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `discharge_summary`
--
ALTER TABLE `discharge_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `opd_bill`
--
ALTER TABLE `opd_bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
