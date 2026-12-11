-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 02:14 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smartflow`
--

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_ref` char(5) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `job_type` varchar(30) NOT NULL,
  `salary_min` int(11) NOT NULL,
  `salary_max` int(11) NOT NULL,
  `location` varchar(50) NOT NULL,
  `employment_type` varchar(50) NOT NULL,
  `closing_date` date NOT NULL DEFAULT '2027-01-31',
  `reports_to` varchar(100) NOT NULL,
  `work_arrangement` varchar(100) NOT NULL,
  `summary` text NOT NULL,
  `responsibilities` text NOT NULL,
  `essential` text NOT NULL,
  `preferable` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_ref`, `title`, `category`, `subtitle`, `job_type`, `salary_min`, `salary_max`, `location`, `employment_type`, `closing_date`, `reports_to`, `work_arrangement`, `summary`, `responsibilities`, `essential`, `preferable`) VALUES
('SF101', 'Front-End Web Developer', 'Digital Platforms', 'Smart Transport Platforms', 'Full-time', 95000, 110000, 'Melbourne, VIC · hybrid', 'Permanent', '2027-01-23', 'Lead Front-End Developer, Digital Platforms team', 'Two days on site; hybrid', 'Build and maintain public-facing web interfaces for council transport dashboards, including live bus and tram arrivals, car-park availability and road-works notices. Your work must be fast, clear and accessible to residents and council staff.', 'Build responsive, accessible interfaces using HTML5, CSS3 and JavaScript.\nTurn designer wireframes into reusable front-end components.\nWork with data engineers to display live transport feeds.\nTest pages against WCAG 2.1 AA and resolve accessibility issues.\nTake part in sprint planning, reviews and retrospectives.', 'Degree or diploma in web development, computer science or IT.\nAt least two years\' experience with HTML5, CSS3 and JavaScript.\nExperience building responsive and accessible websites.\nConfidence using Git for version control.', 'Experience with web mapping libraries such as Leaflet or Mapbox.\nPrevious work on public-sector or council projects.\nFamiliarity with Jira and agile delivery.'),
('SF102', 'Data Visualisation and UX Designer', 'Data & Insights', 'Energy Monitoring', '12-month contract', 85000, 100000, 'Melbourne, VIC · hybrid', 'Contract, option to extend', '2027-02-06', 'Head of Data & Insights', 'Two days on site; hybrid', 'Design dashboards councils use to monitor energy consumption across public buildings, street lighting and EV charging networks. Turn thousands of sensor readings into charts and maps that facilities managers can understand and act on.', 'Produce wireframes and clickable prototypes for dashboard features.\nDesign charts, maps and alerts for non-technical council staff.\nRun usability testing with council users and apply the findings.\nMaintain the Smart-flow design system and component library.\nWork alongside front-end developers from first sketch to launch.', 'Degree in design, human-computer interaction or a related field.\nA portfolio showing data-heavy or dashboard design work.\nProficiency in Figma or a similar design tool.\nWorking knowledge of colour contrast and accessibility in visual design.', 'Experience with Power BI, Tableau or D3.js.\nBackground in energy, utilities or sustainability.\nExperience planning and running user research.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
