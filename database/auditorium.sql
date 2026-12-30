-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2023 at 02:02 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `auditorium`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id_event` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `title` varchar(500) NOT NULL,
  `responsavel` varchar(500) NOT NULL,
  `phone_nu` varchar(20) NOT NULL,
  `date` date NOT NULL DEFAULT '1999-01-01',
  `start` time NOT NULL DEFAULT '00:00:00',
  `end` time NOT NULL DEFAULT '00:00:00',
  `desk` varchar(1000) NOT NULL,
  `status` enum('accept','not_accept') NOT NULL DEFAULT 'not_accept'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id_event`, `id_user`, `title`, `responsavel`, `phone_nu`, `date`, `start`, `end`, `desk`, `status`) VALUES
(4, NULL, 'lksvnjdcv', 'SEJD', '78901234', '2023-06-23', '03:09:00', '15:09:00', 'nsjdbnksfjdnfsjkfhbdsjkdfncksjdbf', 'not_accept');

-- --------------------------------------------------------

--
-- Table structure for table `tbla_avizu`
--

CREATE TABLE `tbla_avizu` (
  `id_avizu` int(11) NOT NULL AUTO_INCREMENT,
  `loron` varchar(50) NOT NULL,
  `titulu_avizu` varchar(500) NOT NULL,
  `deskrisaun_avizu` text NOT NULL,
  `data_publika` date NOT NULL,
  `user` varchar(255) NOT NULL,
  `priority` enum('normal','important','urgent') NOT NULL DEFAULT 'normal',
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id_avizu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `detail`
--

CREATE TABLE `detail` (
  `name` varchar(100) NOT NULL,
  `location` varchar(500) NOT NULL,
  `capacity` varchar(5) NOT NULL,
  `days_opened` varchar(500) NOT NULL,
  `open` time NOT NULL DEFAULT '00:00:00',
  `close` time NOT NULL DEFAULT '00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail`
--

INSERT INTO `detail` (`name`, `location`, `capacity`, `days_opened`, `open`, `close`) VALUES
('Auditorium Faculdade Engenharia, Ciencia e Tecnologia, UNTL', 'Hera, Cristo-Rei, Dili', '500', 'Segunda-Feira ate Sabado', '08:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(5000) NOT NULL,
  `password` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `nivel` enum('admin','normal') NOT NULL DEFAULT 'normal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `email`, `nivel`) VALUES
(1, 'Marcelino', 'izuranes', 'izuranes85@gmail.com', 'normal'),
(2, 'Pedro', 'pedroalres', 'pedroalres112@gmail.com', 'admin'),
(3, 'Rivaldo', 'rivaldosancho', 'richatica@gmail.com', 'normal');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id_event`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id_event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
