-- phpMyAdmin SQL Dump
-- version 2.11.6
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 16, 2025 at 01:53 PM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `1_indust_tb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `name` varchar(25) NOT NULL,
  `psw` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`name`, `psw`) VALUES
('admin', 'admin'),
('admin', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(255) NOT NULL auto_increment,
  `team_member_id` varchar(255) NOT NULL,
  `attendance_status` varchar(255) NOT NULL,
  `attendance_date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `team_member_id`, `attendance_status`, `attendance_date`) VALUES
(1, '3', 'Present', '2025-04-02');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_1`
--

CREATE TABLE `attendance_1` (
  `id` int(255) NOT NULL auto_increment,
  `employee_id` varchar(255) NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `attendance_status` varchar(255) NOT NULL,
  `attendance_date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `attendance_1`
--

INSERT INTO `attendance_1` (`id`, `employee_id`, `employee_name`, `attendance_status`, `attendance_date`) VALUES
(1, '4', 'admin', 'Present', '2025-04-02');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(25) NOT NULL auto_increment,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `joining_date` varchar(255) NOT NULL,
  `salary` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `name`, `email`, `contact`, `address`, `department`, `joining_date`, `salary`, `password`, `role`, `status`, `created_at`) VALUES
(4, 'admin', 'sandy@gmail.com', '9638527410', '00-E0-4D-B9-27-BC', 'emp', '2025-04-25', '50000', '1212', 'Employee', 'Active', '2025-04-02 08:13:19'),
(5, 'ak', 'sandy@gmail.com', '9638527410', 'trichy', 'emp', '2025-04-01', '23000', '1212', 'Employee', 'Active', '2025-04-02 10:33:31');

-- --------------------------------------------------------

--
-- Table structure for table `hwdata`
--

CREATE TABLE `hwdata` (
  `id` int(255) NOT NULL auto_increment,
  `voltage` varchar(55) NOT NULL,
  `current` varchar(55) NOT NULL,
  `temp` varchar(55) NOT NULL,
  `humi` varchar(55) NOT NULL,
  `light` varchar(55) NOT NULL,
  `sta` varchar(55) NOT NULL,
  `time` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `hwdata`
--

INSERT INTO `hwdata` (`id`, `voltage`, `current`, `temp`, `humi`, `light`, `sta`, `time`) VALUES
(1, '22', '22', '22', '22', '22', '1', '0000-00-00 00:00:00'),
(2, '22', '22', '22', '22', '22', '1', '2025-04-16 19:08:11'),
(3, '22', '22', '22', '22', '22', '1', '2025-04-16 19:08:24'),
(4, '22', '22', '22', '22', '22', '0', '2025-04-16 19:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

CREATE TABLE `manager` (
  `id` int(25) NOT NULL auto_increment,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `joining_date` varchar(255) NOT NULL,
  `salary` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`id`, `name`, `email`, `contact`, `address`, `department`, `joining_date`, `salary`, `password`, `role`, `status`, `created_at`) VALUES
(3, 'admin', 'sandy@gmail.com', '9638527410', 'trichy', 'TL', '2025-05-08', '50000', '1234', 'Manager', 'Active', '2025-04-01 23:21:14');

-- --------------------------------------------------------

--
-- Table structure for table `msg`
--

CREATE TABLE `msg` (
  `id` int(255) NOT NULL auto_increment,
  `name` varchar(255) NOT NULL,
  `msg` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `msg`
--

INSERT INTO `msg` (`id`, `name`, `msg`, `date`) VALUES
(1, 'test', 'test', '2025-04-02');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(255) NOT NULL auto_increment,
  `task_title` varchar(255) NOT NULL,
  `task_description` varchar(255) NOT NULL,
  `assigned_to` varchar(255) NOT NULL,
  `deadline` varchar(255) NOT NULL,
  `priority` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_title`, `task_description`, `assigned_to`, `deadline`, `priority`, `status`, `created_at`) VALUES
(1, 'test', 'dasdzs', '3', '2025-04-11', 'Medium', 'In Progress', '2025-04-02 00:23:20'),
(2, 'exam', 'test', '3', '2025-04-17', 'Medium', 'In Progress', '2025-04-02 13:04:35');

-- --------------------------------------------------------

--
-- Table structure for table `tasks_1`
--

CREATE TABLE `tasks_1` (
  `id` int(255) NOT NULL auto_increment,
  `task_title` varchar(255) NOT NULL,
  `task_description` varchar(255) NOT NULL,
  `assigned_to` varchar(255) NOT NULL,
  `deadline` varchar(255) NOT NULL,
  `priority` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `tasks_1`
--

INSERT INTO `tasks_1` (`id`, `task_title`, `task_description`, `assigned_to`, `deadline`, `priority`, `status`, `created_at`) VALUES
(1, 'hdgjgjg', 'CFLKJDHLJ', '1', '2025-04-17', 'Medium', 'Pending', '2025-04-02 07:41:56'),
(2, 'hdgjgjg', 'ewdad', '4', '2025-05-10', 'Medium', 'In Progress', '2025-04-02 08:49:08');

-- --------------------------------------------------------

--
-- Table structure for table `teamleader`
--

CREATE TABLE `teamleader` (
  `id` int(25) NOT NULL auto_increment,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `joining_date` varchar(255) NOT NULL,
  `salary` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `teamleader`
--

INSERT INTO `teamleader` (`id`, `name`, `email`, `contact`, `address`, `department`, `joining_date`, `salary`, `password`, `role`, `status`, `created_at`) VALUES
(3, 'admin', 'sandy@gmail.com', '9638527410', '00-E0-4D-B9-27-BC', 'TL', '2025-05-08', '50000', '1234', 'Team Leader', 'Active', '2025-04-02 00:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `time_temperature`
--

CREATE TABLE `time_temperature` (
  `id` int(255) NOT NULL auto_increment,
  `start_time` varchar(255) NOT NULL,
  `on_time` varchar(255) NOT NULL,
  `end_time` varchar(255) NOT NULL,
  `temperature` varchar(255) NOT NULL,
  `load_type` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `time_temperature`
--

INSERT INTO `time_temperature` (`id`, `start_time`, `on_time`, `end_time`, `temperature`, `load_type`, `created_at`) VALUES
(1, '16:30', '18:30', '18:30', '12', 'Heat', '2025-04-02 15:30:32');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(25) NOT NULL auto_increment,
  `video_name` varchar(255) NOT NULL,
  `video_path` varchar(30000) NOT NULL,
  `uploaded_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `videos`
--


-- --------------------------------------------------------

--
-- Table structure for table `work_conditions`
--

CREATE TABLE `work_conditions` (
  `id` int(255) NOT NULL auto_increment,
  `humidity` varchar(255) NOT NULL,
  `temperature` varchar(255) NOT NULL,
  `air_quality` varchar(255) NOT NULL,
  `noise_level` varchar(255) NOT NULL,
  `lighting` varchar(255) NOT NULL,
  `work_environment` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `work_conditions`
--

INSERT INTO `work_conditions` (`id`, `humidity`, `temperature`, `air_quality`, `noise_level`, `lighting`, `work_environment`, `created_at`) VALUES
(5, '23', '23', '23', '23', 'Normal', 'Factory', '2025-04-02 15:56:05');
