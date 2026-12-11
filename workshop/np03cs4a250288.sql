-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 09:35 AM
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
-- Database: `np03cs4a250288`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` smallint(5) UNSIGNED NOT NULL,
  `category_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(2, 'Data and databases'),
(3, 'Design'),
(1, 'Web development');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` smallint(5) UNSIGNED NOT NULL,
  `category_id` smallint(5) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `level` varchar(20) NOT NULL,
  `duration_weeks` smallint(5) UNSIGNED NOT NULL,
  `instructor` varchar(120) NOT NULL,
  `course_url` varchar(500) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `image_alt` varchar(255) NOT NULL,
  `price_label` varchar(80) NOT NULL DEFAULT 'Free learning guide'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `category_id`, `title`, `description`, `level`, `duration_weeks`, `instructor`, `course_url`, `image_path`, `image_alt`, `price_label`) VALUES
(1, 1, 'Introduction to HTML', 'Learn how to structure a web page with common HTML elements.', 'Beginner', 6, 'MDN Web Docs', 'https://developer.mozilla.org/en-US/docs/Learn_web_development', 'images/resource-html.svg', 'Illustration of an HTML page and a browser window', 'Free learning guide'),
(2, 2, 'Your First Database Table', 'Read the basics of creating and working with a database table.', 'Beginner', 5, 'MySQL Reference Guide', 'https://dev.mysql.com/doc/refman/8.4/en/create-table.html', 'images/resource-data.svg', 'Illustration of connected data tables and a magnifying glass', 'Free learning guide'),
(3, 3, 'Design Thinking Basics', 'Explore a simple process for understanding design problems and ideas.', 'Beginner', 4, 'Nielsen Norman Group', 'https://www.nngroup.com/articles/design-thinking/', 'images/resource-design.svg', 'Illustration of a notebook with an idea sketch and notes', 'Free learning guide'),
(4, 1, 'JavaScript Essentials', 'Start learning how JavaScript adds interaction to web pages.', 'Intermediate', 8, 'MDN Web Docs', 'https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting', 'images/resource-html.svg', 'Illustration of code in a browser window for a JavaScript lesson', 'Free learning guide');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`course_id` smallint(5) unsigned
,`course_title` varchar(150)
,`category_name` varchar(80)
,`level` varchar(20)
,`resource_id` smallint(5) unsigned
,`resource_title` varchar(150)
,`resource_type` varchar(40)
,`resource_url` varchar(500)
);

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` smallint(5) UNSIGNED NOT NULL,
  `course_id` smallint(5) UNSIGNED NOT NULL,
  `resource_title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `resource_type` varchar(40) NOT NULL,
  `resource_url` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `course_id`, `resource_title`, `description`, `resource_type`, `resource_url`) VALUES
(1, 1, 'HTML learning guide', 'A guided introduction to HTML and web page structure.', 'Guide', 'https://developer.mozilla.org/en-US/docs/Learn_web_development'),
(2, 1, 'HTML element reference', 'Reference pages for common HTML elements.', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/HTML'),
(3, 2, 'Create a MySQL table', 'Reference for creating a table in MySQL.', 'Documentation', 'https://dev.mysql.com/doc/refman/8.4/en/create-table.html'),
(4, 4, 'JavaScript scripting guide', 'An introduction to JavaScript for web pages.', 'Guide', 'https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_categories_name` (`category_name`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `uq_courses_title` (`title`),
  ADD KEY `idx_courses_category` (`category_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `idx_resources_course` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250288`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`title` AS `course_title`, `cat`.`category_name` AS `category_name`, `c`.`level` AS `level`, `r`.`resource_id` AS `resource_id`, `r`.`resource_title` AS `resource_title`, `r`.`resource_type` AS `resource_type`, `r`.`resource_url` AS `resource_url` FROM ((`courses` `c` join `categories` `cat` on(`cat`.`category_id` = `c`.`category_id`)) join `resources` `r` on(`r`.`course_id` = `c`.`course_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `fk_resources_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
