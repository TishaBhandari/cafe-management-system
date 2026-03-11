-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2024 at 06:28 PM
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
-- Database: `minor_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `aid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `contact` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`aid`, `name`, `email`, `password`, `contact`) VALUES
(1, 'Admin', 'admin123@gmail.com', 'admin123', 1234546756);

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `categoryid` int(11) NOT NULL,
  `categoryname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`categoryid`, `categoryname`) VALUES
(1, 'veg'),
(3, 'Non-veg'),
(5, 'beverages'),
(7, 'Desserts');

-- --------------------------------------------------------

--
-- Table structure for table `tblorder`
--

CREATE TABLE `tblorder` (
  `orderid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `odate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblorder`
--

INSERT INTO `tblorder` (`orderid`, `productid`, `userid`, `odate`) VALUES
(22, 14, 0, '2024-09-28'),
(23, 4, 0, '2024-09-28'),
(24, 8, 0, '2024-09-28'),
(25, 4, 0, '2024-09-28'),
(26, 8, 0, '2024-09-28'),
(27, 4, 2, '2024-09-28'),
(28, 25, 2, '2024-09-28'),
(29, 22, 0, '2024-09-28');

-- --------------------------------------------------------

--
-- Table structure for table `tblproduct`
--

CREATE TABLE `tblproduct` (
  `productid` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `categoryname` varchar(50) NOT NULL,
  `desc` varchar(50) NOT NULL,
  `img` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblproduct`
--

INSERT INTO `tblproduct` (`productid`, `title`, `price`, `categoryname`, `desc`, `img`) VALUES
(4, 'pasta', 250, 'veg', 'penne pasta with tomato basil sauce', 'food3.jpg'),
(5, 'pan cakes', 250, 'Desserts', 'sweet with blue berries and strawberry', 'food1.jpeg'),
(8, 'Sandwich', 150, 'veg', 'veggie stuffed sandwich', 'IN FRAME VEG CLUB SANDWICH FORK IT CAFE DRIVE IN….jpeg'),
(9, 'Hakka Noodels', 100, 'veg', 'veg spicy hakka noodel', 'Hakka Noodles _ Food Styling and Photography.jpeg'),
(10, 'Margherita pizza', 450, 'veg', 'veg cheese burst margerita pizza', 'Margherita Pizza.jpeg'),
(11, 'Penne pasta', 350, 'veg', 'flavoured and cheesy', 'Penne for your thoughts.jpeg'),
(12, 'Momos', 80, 'veg', 'veg paneer stuffed momos', 'Momos.jpeg'),
(13, 'Mexican pizza', 450, 'veg', 'veggie mexican pizza', 'Pizza __ Food photography __ Foodies __ Food porn.jpeg'),
(14, 'Matcha latte', 300, 'beverages', 'Super Blends matcha latte ', 'David Rio Super Blends Matcha Latte Mix 10_6 oz_.jpeg'),
(15, 'Espresso', 180, 'beverages', 'Orange Espresso', 'Espresso Orange.jpeg'),
(16, 'Caramel latte', 150, 'beverages', 'Iced caramel latte', 'Iced Caramel Macchiato.jpeg'),
(17, 'Peach iced tea', 150, 'beverages', 'Peach iced tea', 'Refreshing 3 ingredient Peach Iced Tea recipe.jpeg'),
(18, 'Churros', 250, 'Desserts', 'Churros with chocolate dip', 'Churros Recipe.jpeg'),
(19, 'chocolate brownie', 450, 'Desserts', 'Chocolate brownie with ice cream', '7238c1c3-4126-4e3b-aba8-7c93a535b687.jpeg'),
(20, 'ice cream', 100, 'Desserts', 'ice cream with toppings', 'Ice cream.jpeg'),
(21, 'Molten chocolate cake', 550, 'Desserts', 'Molten Chocolate cake', 'Grand Marnier Molten Chocolate Cakes - Baker by Nature.jpeg'),
(22, 'chocolate brownie sundae', 500, 'Desserts', 'vegan chocolate brownie sundae', 'Vegan Chocolate Brownie Sundae.jpeg'),
(23, 'cocktail', 100, 'beverages', 'three different flavours available', 'Summer cocktails.jpeg'),
(24, 'chicken lolipop', 250, 'Non-veg', 'crispy chicken lolipop', 'food2.jpg'),
(25, 'Chicken burger', 250, 'Non-veg', 'chicken burger with crispy chicken pattie', 'Delicious Chicken Sandwich Recipe.jpeg'),
(26, 'Chicken Malai tikka ', 300, 'Non-veg', 'mughlai chicken malai tikka', 'Murgh Malai Tikka.jpeg'),
(27, 'Shrimp with creamy pasta', 500, 'Non-veg', 'butter garlic shrimp with creamy pesto pasta', 'Cajun Garlic Butter Shrimp with Creamy Pesto Pasta_.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `userid` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`userid`, `username`, `password`, `email`, `gender`) VALUES
(2, 'Megha Joshi', 'megha123', 'megha@gmail.com', 'Female'),
(3, 'Prachi Vithani', 'prachi234', 'prachi@gmail.com', 'Female'),
(10, 'tisha anajwala', 'tisha123', 'tisha@gmail.com', 'Female'),
(12, 'Foziya Hakim', 'foziya123', 'foziya@gmail.com', 'Female');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`categoryid`);

--
-- Indexes for table `tblorder`
--
ALTER TABLE `tblorder`
  ADD PRIMARY KEY (`orderid`);

--
-- Indexes for table `tblproduct`
--
ALTER TABLE `tblproduct`
  ADD PRIMARY KEY (`productid`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `categoryid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblorder`
--
ALTER TABLE `tblorder`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tblproduct`
--
ALTER TABLE `tblproduct`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
