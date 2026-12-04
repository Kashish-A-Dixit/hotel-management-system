-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 05:04 PM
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
-- Database: `hotel_management`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `Booking_Report` ()   BEGIN
   SELECT c.Customer_name, r.Room_type
   FROM Booking b
   JOIN Customer c ON b.Customer_id = c.Customer_id
   JOIN Rooms r ON b.Room_id = r.Room_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(11) NOT NULL,
  `Username` varchar(50) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_id`, `Username`, `Password`) VALUES
(1, 'admin', '$2y$10$8vI6pPq7/RkGwfJjN6LKzOvZVaBxr4d7uI7JL7R0Q7PqZ5xL6Z7Lq');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `Booking_id` int(11) NOT NULL,
  `Customer_id` int(11) DEFAULT NULL,
  `Room_id` int(11) DEFAULT NULL,
  `Booking_date` date DEFAULT NULL,
  `Check_In_Date` date DEFAULT NULL,
  `Check_Out_Date` date DEFAULT NULL,
  `Booking_status` varchar(20) DEFAULT 'Pending',
  `Created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`Booking_id`, `Customer_id`, `Room_id`, `Booking_date`, `Check_In_Date`, `Check_Out_Date`) VALUES
(1, 1, 1, '2026-02-11', '2026-02-15', '2026-02-18'),
(2, 1, 1, '2026-02-13', '2026-03-20', '2026-03-22'),
(3, 1, 3, '2026-02-13', '2026-02-14', '2026-02-15');

--
-- Triggers `booking`
--
DELIMITER $$
CREATE TRIGGER `after_booking_insert` AFTER INSERT ON `booking` FOR EACH ROW BEGIN
   UPDATE Rooms
   SET Status = 'Booked'
   WHERE Room_id = NEW.Room_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `booking_details`
-- (See below for the actual view)
--
CREATE TABLE `booking_details` (
`Booking_id` int(11)
,`Customer_name` varchar(100)
,`Room_type` varchar(50)
,`Room_price` decimal(10,2)
,`Check_In_Date` date
,`Check_Out_Date` date
);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_id` int(11) NOT NULL,
  `Customer_name` varchar(100) DEFAULT NULL,
  `Phone_no` varchar(15) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Address` varchar(200) DEFAULT NULL,
  `Marital_Status` varchar(20) DEFAULT NULL,
  `Created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Customer_id`, `Customer_name`, `Phone_no`, `Email`, `Address`) VALUES
(1, 'Rahul Sharma', '9999999999', 'rahul@gmail.com', 'Delhi'),
(2, 'Priya Mehta', '8888888888', 'priya@gmail.com', 'Mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `Hotel_id` int(11) NOT NULL,
  `Hotel_name` varchar(100) DEFAULT NULL,
  `Hotel_location` varchar(100) DEFAULT NULL,
  `Hotel_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`Hotel_id`, `Hotel_name`, `Hotel_location`, `Hotel_phone`) VALUES
(1, 'Taj Hotel', 'Mumbai', '9876543210'),
(2, 'Oberoi', 'Delhi', '9876541111');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `Payment_id` int(11) NOT NULL,
  `Booking_id` int(11) DEFAULT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `Payment_status` varchar(20) DEFAULT 'Pending',
  `Created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `Payment_date` date DEFAULT NULL,
  `Method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`Payment_id`, `Booking_id`, `Amount`, `Payment_date`, `Method`) VALUES
(1, 1, 15000.00, '2026-02-11', 'Credit Card');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `Room_id` int(11) NOT NULL,
  `Hotel_id` int(11) DEFAULT NULL,
  `Room_type` varchar(50) DEFAULT NULL,
  `Room_price` decimal(10,2) DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`Room_id`, `Hotel_id`, `Room_type`, `Room_price`, `Status`) VALUES
(1, 1, 'Deluxe', 1000.00, 'Booked'),
(2, 1, 'Suite', 8000.00, 'Available'),
(3, 2, 'Standard', 3000.00, 'Booked'),
(7, 2, 'deluxe', 5000.00, 'Available');

--
-- Triggers `rooms`
--
DELIMITER $$
CREATE TRIGGER `before_room_update` BEFORE UPDATE ON `rooms` FOR EACH ROW BEGIN
   IF NEW.Room_price < 1000 THEN
      SET NEW.Room_price = 1000;
   END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure for view `booking_details`
--
DROP TABLE IF EXISTS `booking_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `booking_details`  AS SELECT `b`.`Booking_id` AS `Booking_id`, `c`.`Customer_name` AS `Customer_name`, `r`.`Room_type` AS `Room_type`, `r`.`Room_price` AS `Room_price`, `b`.`Check_In_Date` AS `Check_In_Date`, `b`.`Check_Out_Date` AS `Check_Out_Date` FROM ((`booking` `b` join `customer` `c` on(`b`.`Customer_id` = `c`.`Customer_id`)) join `rooms` `r` on(`b`.`Room_id` = `r`.`Room_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`Booking_id`),
  ADD KEY `Customer_id` (`Customer_id`),
  ADD KEY `Room_id` (`Room_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_id`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`Hotel_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`Payment_id`),
  ADD KEY `Booking_id` (`Booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`Room_id`),
  ADD KEY `Hotel_id` (`Hotel_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `Booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `Hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `Payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `Room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`Customer_id`) REFERENCES `customer` (`Customer_id`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`Room_id`) REFERENCES `rooms` (`Room_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`Booking_id`) REFERENCES `booking` (`Booking_id`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`Hotel_id`) REFERENCES `hotel` (`Hotel_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
