-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2022 at 06:33 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `igrej`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbla_avizu`
--

CREATE TABLE `tbla_avizu` (
  `id_avizu` int(11) NOT NULL,
  `loron` varchar(50) DEFAULT NULL,
  `titulu_avizu` varchar(100) DEFAULT NULL,
  `deskrisaun_avizu` text DEFAULT NULL,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `figura` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_avizu`
--

INSERT INTO `tbla_avizu` (`id_avizu`, `loron`, `titulu_avizu`, `deskrisaun_avizu`, `data_publika`, `user`, `status`, `figura`) VALUES
(2, 'Segunda-Feira', 'Avizu Geral Ba Universitario Sira', '<p>Paterno materno terno terno na terna</p>\r\n', '1212-12-12', 'Mestra andrea', 'Avizu Seri', '2 girar.PNG');

-- --------------------------------------------------------

--
-- Table structure for table `tbla_orario`
--

CREATE TABLE `tbla_orario` (
  `id_orario` int(11) NOT NULL,
  `orario_loron` varchar(50) DEFAULT NULL,
  `titulu` varchar(100) DEFAULT NULL,
  `deskrisaun` text DEFAULT NULL,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  `dadus_orario` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_orario`
--

INSERT INTO `tbla_orario` (`id_orario`, `orario_loron`, `titulu`, `deskrisaun`, `data_publika`, `user`, `status`, `dadus_orario`) VALUES
(3, 'Segunda-Feira', 'Avizu Geral Ba Universitario Sira', '<p>jvvjjhcvjcjghchhvhjjvvjjhcvjcjghchhvhjjvvjjhcvjcjghchhvhj</p>\r\n', '2022-02-04', 'Tito', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `user_name` varchar(40) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `user_name`, `password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbla_avizu`
--
ALTER TABLE `tbla_avizu`
  ADD PRIMARY KEY (`id_avizu`);

--
-- Indexes for table `tbla_orario`
--
ALTER TABLE `tbla_orario`
  ADD PRIMARY KEY (`id_orario`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbla_avizu`
--
ALTER TABLE `tbla_avizu`
  MODIFY `id_avizu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbla_orario`
--
ALTER TABLE `tbla_orario`
  MODIFY `id_orario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
