-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2019 at 09:50 AM
-- Server version: 10.1.28-MariaDB
-- PHP Version: 5.6.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lawyer_android_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `act_detail`
--

CREATE TABLE `act_detail` (
  `ActId` int(8) NOT NULL,
  `ActNumber` varchar(50) NOT NULL,
  `AppliedYear` varchar(10) NOT NULL,
  `Description` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `act_detail`
--

INSERT INTO `act_detail` (`ActId`, `ActNumber`, `AppliedYear`, `Description`) VALUES
(1, '11', '11', 'aa'),
(2, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `AdminId` int(8) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`AdminId`, `UserName`, `Password`, `Email`, `Phone`) VALUES
(1, 'ad', 'ad', 'ad', 'ad');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `LawyerId` int(8) NOT NULL,
  `start` varchar(50) NOT NULL,
  `end` varchar(50) NOT NULL,
  `AppointmentTime` varchar(50) NOT NULL,
  `title` varchar(2000) NOT NULL,
  `VarifyStatus` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `CustomerId`, `LawyerId`, `start`, `end`, `AppointmentTime`, `title`, `VarifyStatus`) VALUES
(1, 0, 0, '2017-01-22 07:00:00', '2017-01-22 07:30:00', '', 'ccc', ''),
(2, 0, 0, '2016-12-24 11:00:00', '1970-01-01 00:00:00', '', 'ddddd', ''),
(3, 0, 0, '2017-01-24 11:00:00', '2017-01-24 11:30:00', '', 'eeeee', ''),
(4, 0, 0, '2018-01-28 01:00:00', '2018-01-28 01:30:00', '', 'aaaaaaa', ''),
(5, 0, 0, '2018-01-28 03:00:00', '2018-01-28 03:30:00', '', 'bbbbbb', ''),
(6, 0, 0, '2018-03-25 05:00:00', '2018-03-25 05:30:00', '', 'i want to book appointment', '');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_new`
--

CREATE TABLE `appointment_new` (
  `appointmentid` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `LawyerId` int(8) NOT NULL,
  `AppointmentDate` varchar(20) NOT NULL,
  `Time` varchar(10) NOT NULL,
  `Subject` varchar(500) NOT NULL,
  `VarifyStatus` varchar(10) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointment_new`
--

INSERT INTO `appointment_new` (`appointmentid`, `CustomerId`, `LawyerId`, `AppointmentDate`, `Time`, `Subject`, `VarifyStatus`) VALUES
(3, 0, 1, '3/4/2017', '9To10', 'dd', 'Varify'),
(4, 6, 1, '3/4/2017', '9To10', 'gg', 'pending'),
(5, 6, 1, '3/4/2017', '11To12', 'yy', 'pending'),
(6, 6, 1, '3/15/2017', '9To10', 'aaa', 'Varify'),
(7, 6, 1, '2018/03/31', '10:43 am', 'hi, lawyer', 'pending'),
(8, 6, 1, '2018/03/31', '01:07 pm', 'I want to meet u for accident case,today.', 'pending'),
(9, 6, 1, '2018/08/13', '02:36 pm', 'my name is bhavesh, I want to meet u regarding case', 'Varify'),
(10, 6, 5, '2018/08/28', '02:54 pm', 'hi, mohit , I want to book appointment with u.....I want to meet u on tomorrow in evening. ', 'Varify');

-- --------------------------------------------------------

--
-- Table structure for table `case_detail`
--

CREATE TABLE `case_detail` (
  `CaseId` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `LawyerId` int(8) NOT NULL,
  `BookingDate` varchar(50) NOT NULL,
  `Description` varchar(200) NOT NULL,
  `TotalFees` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `case_type`
--

CREATE TABLE `case_type` (
  `CaseTypeId` int(8) NOT NULL,
  `CaseType` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `case_type`
--

INSERT INTO `case_type` (`CaseTypeId`, `CaseType`) VALUES
(1, 'CyberCrime'),
(2, 'Divorce'),
(3, 'Property'),
(4, 'Criminal'),
(5, 'aa'),
(6, 'Vehicle');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id` int(8) NOT NULL,
  `username1` varchar(50) NOT NULL,
  `username2` varchar(50) NOT NULL,
  `message` varchar(200) NOT NULL,
  `chat_time` varchar(20) NOT NULL,
  `chat_date` varchar(10) NOT NULL,
  `userimage` varchar(100) NOT NULL,
  `usertype` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `username1`, `username2`, `message`, `chat_time`, `chat_date`, `userimage`, `usertype`) VALUES
(23, 'aa', 'Admin', 'hi', '05:15 pm', '2019/02/05', '', 'u1'),
(24, 'aa', 'Admin', 'admin1', '05:16 pm', '2019/02/05', '', 'u2'),
(25, 'aa', 'Admin', 'hi admin', '05:16 pm', '2019/02/05', '', 'u1');

-- --------------------------------------------------------

--
-- Table structure for table `courttrialdetail`
--

CREATE TABLE `courttrialdetail` (
  `TrialId` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `LawyerId` int(8) NOT NULL,
  `TrailDate` varchar(10) NOT NULL,
  `OppositionPerson` varchar(50) NOT NULL,
  `OppositionLawer` varchar(50) NOT NULL,
  `Conclusion` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerId` int(50) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `City` varchar(50) NOT NULL,
  `State` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerId`, `UserName`, `Password`, `Name`, `Address`, `City`, `State`, `Email`, `Phone`) VALUES
(6, 'aa', 'aa', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `discussion_question`
--

CREATE TABLE `discussion_question` (
  `QuestionId` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `QuestionName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `discussion_question`
--

INSERT INTO `discussion_question` (`QuestionId`, `CustomerId`, `QuestionName`) VALUES
(1, 0, 'test'),
(2, 6, 'test'),
(3, 6, 'test1'),
(4, 6, 'aaaaaaaaaaaa');

-- --------------------------------------------------------

--
-- Table structure for table `discussion_reply`
--

CREATE TABLE `discussion_reply` (
  `ReplyId` int(8) NOT NULL,
  `QuestionId` int(8) NOT NULL,
  `CustomerId` int(8) NOT NULL,
  `LawyerId` int(8) NOT NULL,
  `Reply` varchar(500) NOT NULL,
  `WhoIs` varchar(1) NOT NULL,
  `UserName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `discussion_reply`
--

INSERT INTO `discussion_reply` (`ReplyId`, `QuestionId`, `CustomerId`, `LawyerId`, `Reply`, `WhoIs`, `UserName`) VALUES
(11, 2, 6, 1, 'aaa', 'T', 'aa'),
(12, 2, 6, 1, 'bbb', 'T', 'aa'),
(14, 2, 6, 1, 'user first', 'U', ''),
(15, 2, 6, 1, 'aaaaaaaaaa', 'U', ''),
(16, 2, 6, 1, 'bbbbb', 'T', 'aa');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(8) NOT NULL,
  `start` varchar(50) NOT NULL,
  `end` varchar(50) NOT NULL,
  `title` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `start`, `end`, `title`) VALUES
(1, '2017-01-22 05:00:00', '2017-01-22 05:30:00', 'dfd'),
(2, '2017-01-22 05:00:00', '2017-01-22 05:30:00', 'fffff'),
(3, '2017-01-22 06:00:00', '2017-01-22 06:30:00', 'dddd'),
(4, '2017-01-22 06:30:00', '2017-01-22 07:00:00', 'dfd');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_detail`
--

CREATE TABLE `lawyer_detail` (
  `LawyerId` int(8) NOT NULL,
  `case_type_Id` int(8) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `City` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Mobile` varchar(50) NOT NULL,
  `Designation` varchar(50) NOT NULL,
  `ImageName` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lawyer_detail`
--

INSERT INTO `lawyer_detail` (`LawyerId`, `case_type_Id`, `UserName`, `Password`, `Name`, `Address`, `City`, `Email`, `Mobile`, `Designation`, `ImageName`, `status`) VALUES
(1, 1, 'aa', 'aa', 'aa', 'aa', 'baroda', 'aa', 'aa', 'aa', '1.gif', 'reject'),
(2, 1, 'bb', 'bb', 'bb', 'bb', 'bb', 'bb', 'bb', 'bb', '2.gif', ''),
(4, 1, 'cc', 'cc', 'cc', 'cc', 'cc', 'cc', '9898163779', 'cc', '1.gif', ''),
(5, 3, 'mohit', '1234', 'mohit', 'dabhoi', 'baroda', 'mohit@gmail.com', '9898111111', 'sr. lawyer', 'chat_icon.jpg', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `act_detail`
--
ALTER TABLE `act_detail`
  ADD PRIMARY KEY (`ActId`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`AdminId`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment_new`
--
ALTER TABLE `appointment_new`
  ADD PRIMARY KEY (`appointmentid`);

--
-- Indexes for table `case_detail`
--
ALTER TABLE `case_detail`
  ADD PRIMARY KEY (`CaseId`);

--
-- Indexes for table `case_type`
--
ALTER TABLE `case_type`
  ADD PRIMARY KEY (`CaseTypeId`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courttrialdetail`
--
ALTER TABLE `courttrialdetail`
  ADD PRIMARY KEY (`TrialId`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerId`);

--
-- Indexes for table `discussion_question`
--
ALTER TABLE `discussion_question`
  ADD PRIMARY KEY (`QuestionId`);

--
-- Indexes for table `discussion_reply`
--
ALTER TABLE `discussion_reply`
  ADD PRIMARY KEY (`ReplyId`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lawyer_detail`
--
ALTER TABLE `lawyer_detail`
  ADD PRIMARY KEY (`LawyerId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `act_detail`
--
ALTER TABLE `act_detail`
  MODIFY `ActId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `AdminId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `appointment_new`
--
ALTER TABLE `appointment_new`
  MODIFY `appointmentid` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `case_detail`
--
ALTER TABLE `case_detail`
  MODIFY `CaseId` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_type`
--
ALTER TABLE `case_type`
  MODIFY `CaseTypeId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `courttrialdetail`
--
ALTER TABLE `courttrialdetail`
  MODIFY `TrialId` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerId` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `discussion_question`
--
ALTER TABLE `discussion_question`
  MODIFY `QuestionId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `discussion_reply`
--
ALTER TABLE `discussion_reply`
  MODIFY `ReplyId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lawyer_detail`
--
ALTER TABLE `lawyer_detail`
  MODIFY `LawyerId` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
