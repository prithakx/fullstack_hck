-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 05:47 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250239`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) DEFAULT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `Image` varchar(100) DEFAULT NULL,
  `Alt` varchar(100) DEFAULT NULL,
  `Level` varchar(20) DEFAULT NULL,
  `Length` int(11) DEFAULT NULL,
  `SubjectID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `Image`, `Alt`, `Level`, `Length`, `SubjectID`) VALUES
(1, 'HTML Beginner Guide', 'Learn the basics of HTML and how to create webpages.', 'html.png', 'HTML logo on a dark screen', 'Beginner', 4, 1),
(2, 'CSS Beginner Guide', 'Understand how to style and layout webpages using CSS.', 'css.png', 'CSS stylesheet with coloured rules', 'Beginner', 5, 1),
(3, 'JavaScript Beginner Guide', 'Add buttons, effects, and interactivity to your site.', 'js.png', 'JavaScript code open in a code editor', 'Intermediate', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `Subject`
--

CREATE TABLE `Subject` (
  `SubjectID` int(11) NOT NULL,
  `SubjectName` varchar(100) DEFAULT NULL,
  `Description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Subject`
--

INSERT INTO `Subject` (`SubjectID`, `SubjectName`, `Description`) VALUES
(1, 'Computer Science', 'Computer Science is not just about computers. It is the study of computation and information'),
(2, 'Mathematics', 'Mathematics is the foundation of logic, problem solving, and modern technology.'),
(3, 'English', 'Strong English skills open doors in academia, careers, and global communication.');

-- --------------------------------------------------------

--
-- Stand-in structure for view `subject_courses`
-- (See below for the actual view)
--
CREATE TABLE `subject_courses` (
`Title` varchar(100)
,`SubjectName` varchar(100)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `SubjectID` (`SubjectID`);

--
-- Indexes for table `Subject`
--
ALTER TABLE `Subject`
  ADD PRIMARY KEY (`SubjectID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Subject`
--
ALTER TABLE `Subject`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `subject_courses`
--
DROP TABLE IF EXISTS `subject_courses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250239`@`localhost` SQL SECURITY DEFINER VIEW `subject_courses`  AS SELECT `c`.`Title` AS `Title`, `s`.`SubjectName` AS `SubjectName` FROM (`Course` `c` join `Subject` `s` on(`c`.`SubjectID` = `s`.`SubjectID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`SubjectID`) REFERENCES `Subject` (`SubjectID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
