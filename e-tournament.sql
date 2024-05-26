-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2024 at 06:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e-tournament`
--

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `ClassID` varchar(4) NOT NULL,
  `Classname` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`ClassID`, `Classname`) VALUES
('1', '5KAA'),
('10', '5ZUHAL'),
('2', '5JUPITER'),
('3', '5KEJORA'),
('4', '5MUSYTARI'),
('5', '5NEPTUNE'),
('6', '5ORION'),
('7', '5PLUTO'),
('8', '5RIJEL'),
('9', '5UTARID');

-- --------------------------------------------------------

--
-- Table structure for table `houses`
--

CREATE TABLE `houses` (
  `HouseID` varchar(10) NOT NULL,
  `HouseName` varchar(50) DEFAULT NULL,
  `TotalPoints` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `houses`
--

INSERT INTO `houses` (`HouseID`, `HouseName`, `TotalPoints`) VALUES
('1', 'Nilam', 70),
('2', 'Topez ', NULL),
('3', 'Delima', 67),
('4', 'zamrud', 7);

-- --------------------------------------------------------

--
-- Table structure for table `houseteachers`
--

CREATE TABLE `houseteachers` (
  `TeacherID` varchar(4) NOT NULL,
  `TeacherName` varchar(100) DEFAULT NULL,
  `Password` varchar(12) DEFAULT NULL,
  `HouseID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `houseteachers`
--

INSERT INTO `houseteachers` (`TeacherID`, `TeacherName`, `Password`, `HouseID`) VALUES
('G001', 'ALI', '1000', '1'),
('G002', 'amil', '4000', '2'),
('G003', 'haziq', '5000', '3'),
('G004', 'ECAH', '6000', '4'),
('G005', 'MUHAMMAD', '1234', '2');

-- --------------------------------------------------------

--
-- Table structure for table `judges`
--

CREATE TABLE `judges` (
  `JudgeID` varchar(4) NOT NULL,
  `JudgeName` varchar(100) DEFAULT NULL,
  `Password` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `judges`
--

INSERT INTO `judges` (`JudgeID`, `JudgeName`, `Password`) VALUES
('J002', 'aziman', '1234'),
('J01', 'abu', '2000'),
('J011', 'id', '1234'),
('J03', 'BAKAR', '1234'),
('J04', 'ALI', '1234'),
('J05', 'ABU', '1234'),
('J06', 'ABI', '1234'),
('J07', 'ZARUL', '1234'),
('J08', 'AMIR', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `matches`
--

CREATE TABLE `matches` (
  `MatchID` int(11) NOT NULL,
  `MatchName` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `matches`
--

INSERT INTO `matches` (`MatchID`, `MatchName`) VALUES
(1, '100m'),
(2, '200m'),
(3, '400m'),
(4, '800m'),
(5, 'Lompat Tinggi'),
(6, 'Lompat Jauh'),
(7, 'Jompat kijang'),
(8, 'Lempar Cakera'),
(9, 'Lontar Peluru'),
(10, 'Rejam Lembing'),
(11, 'Tarik Tali'),
(12, '4x100m'),
(13, '4x200m'),
(14, '4x400m'),
(15, '4x800m'),
(16, 'rentas desa');

-- --------------------------------------------------------

--
-- Table structure for table `presence`
--

CREATE TABLE `presence` (
  `PresenceID` varchar(36) NOT NULL,
  `SportNumber` varchar(6) DEFAULT NULL,
  `MatchID` int(11) DEFAULT NULL,
  `JudgeID` varchar(4) NOT NULL,
  `Score` int(11) NOT NULL,
  `Distance` varchar(50) NOT NULL,
  `Duration` varchar(50) NOT NULL,
  `Category` varchar(10) NOT NULL,
  `Ranking` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `presence`
--

INSERT INTO `presence` (`PresenceID`, `SportNumber`, `MatchID`, `JudgeID`, `Score`, `Distance`, `Duration`, `Category`, `Ranking`) VALUES
('6652d35e5bb4e', 'N001', 1, 'J06', 5, '20', '12', 'L18', 2),
('6652d3cbeb9e9', 'Z003', 9, 'J06', 7, '20', '', 'L18', 1),
('6652d3fa37e7e', 'N003', 16, 'J01', 41, '', '12', 'L18', 1),
('6652d3fe5d35e', 'N004', 12, 'J04', 10, '', '20', 'L18', 1),
('6652d40326e84', 'N008', 12, 'J08', 10, '', '20', 'L18', 1),
('6652fc330a934', 'D005', 16, 'J04', 41, '', '56', 'L15', 1),
('66530abb89c94', 'T002', 16, 'J002', 39, '', '23', 'P18', 2),
('66530ac4944b5', 'N007', 16, 'J002', 41, '', '30', 'P18', 1),
('66530d38d3b1b', 'D003', 1, 'J07', 7, '', '23', 'L15', 1),
('66534ef738dbc', 'D001', 11, 'J002', 15, '', '', 'LELAKI', 1),
('66534efaced3c', 'D002', 11, 'J002', 15, '', '', 'LELAKI', 1),
('66534efeda4a3', 'D003', 11, 'J03', 15, '', '', 'LELAKI', 1),
('66534f023ff60', 'D005', 11, 'J05', 15, '', '', 'LELAKI', 1),
('66534f0e1ab0a', 'N006', 11, 'J08', 15, '', '', 'PEREMPUAN', 1),
('66534f18691c0', 'N007', 11, 'J002', 15, '', '', 'PEREMPUAN', 1),
('66534f9c22eac', 'N009', 11, 'J002', 15, '', '', 'PEREMPUAN', 1);

-- --------------------------------------------------------

--
-- Table structure for table `secretaries`
--

CREATE TABLE `secretaries` (
  `SecretaryID` varchar(4) NOT NULL,
  `SecretaryName` varchar(100) DEFAULT NULL,
  `Password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `secretaries`
--

INSERT INTO `secretaries` (`SecretaryID`, `SecretaryName`, `Password`) VALUES
('SU1', 'JAMAL', '3000');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `SportNumber` varchar(6) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `ClassID` varchar(10) DEFAULT NULL,
  `HouseID` varchar(10) DEFAULT NULL,
  `Members` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`SportNumber`, `Name`, `ClassID`, `HouseID`, `Members`) VALUES
('D001', 'NAFIZ', '7', '3', 'MEMBER'),
('D002', 'ajim', '5', '3', 'athletic'),
('D003', 'cik', '3', '3', 'athletic'),
('D005', 'faiz', '2', '3', 'Members'),
('N001', 'SYED NABIL AFIFI', '3', '1', 'athletic'),
('N002', 'SYED NAZMI AFIFI', '5', '1', 'athletic'),
('N003', 'NAZIM FARHAN', '2', '1', 'athletic'),
('N004', 'NAFIZ FARHAN', '2', '1', 'athletic'),
('N005', 'MAEYY', '6', '1', 'Members'),
('N006', 'ALIA', '6', '1', 'Members'),
('N007', 'NANA', '5', '1', 'Members'),
('N008', 'AIMI NAJIHA', '4', '1', 'athletic'),
('N009', 'NAFISA', '3', '1', 'athletic'),
('T002', 'ZAF', '7', '2', 'athletic'),
('T003', 'aimi', '4', '2', 'Members'),
('T005', 'mali', '3', '2', 'athletic'),
('T006', 'bubu', '7', '2', 'athletic'),
('T007', 'lukman', '2', '2', 'Members'),
('Z001', 'ain', '5', '4', 'MEMBER'),
('Z002', 'naf', '3', '4', 'MEMBER'),
('Z003', 'JARJIT', '5', '4', 'athletic'),
('Z004', 'id', '5', '1', 'athletic'),
('Z005', 'mail', '3', '4', 'athletic');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`ClassID`);

--
-- Indexes for table `houses`
--
ALTER TABLE `houses`
  ADD PRIMARY KEY (`HouseID`);

--
-- Indexes for table `houseteachers`
--
ALTER TABLE `houseteachers`
  ADD PRIMARY KEY (`TeacherID`),
  ADD KEY `HouseID` (`HouseID`);

--
-- Indexes for table `judges`
--
ALTER TABLE `judges`
  ADD PRIMARY KEY (`JudgeID`);

--
-- Indexes for table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`MatchID`);

--
-- Indexes for table `presence`
--
ALTER TABLE `presence`
  ADD PRIMARY KEY (`PresenceID`),
  ADD KEY `SportNumber` (`SportNumber`,`MatchID`),
  ADD KEY `JudgeID` (`JudgeID`),
  ADD KEY `MatchID` (`MatchID`);

--
-- Indexes for table `secretaries`
--
ALTER TABLE `secretaries`
  ADD PRIMARY KEY (`SecretaryID`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`SportNumber`),
  ADD KEY `ClassID` (`ClassID`,`HouseID`),
  ADD KEY `HouseID` (`HouseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `matches`
--
ALTER TABLE `matches`
  MODIFY `MatchID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `houseteachers`
--
ALTER TABLE `houseteachers`
  ADD CONSTRAINT `houseteachers_ibfk_1` FOREIGN KEY (`HouseID`) REFERENCES `houses` (`HouseID`);

--
-- Constraints for table `presence`
--
ALTER TABLE `presence`
  ADD CONSTRAINT `presence_ibfk_1` FOREIGN KEY (`SportNumber`) REFERENCES `students` (`SportNumber`),
  ADD CONSTRAINT `presence_ibfk_2` FOREIGN KEY (`MatchID`) REFERENCES `matches` (`MatchID`),
  ADD CONSTRAINT `presence_ibfk_3` FOREIGN KEY (`JudgeID`) REFERENCES `judges` (`JudgeID`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`ClassID`) REFERENCES `class` (`ClassID`),
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`HouseID`) REFERENCES `houses` (`HouseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
