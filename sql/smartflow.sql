-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 01:44 PM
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
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `member_id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `student_id` char(9) NOT NULL,
  `part1_contribution` text NOT NULL,
  `part2_contribution` text NOT NULL,
  `quote_text` text NOT NULL,
  `quote_lang` varchar(10) NOT NULL,
  `quote_dialect` varchar(30) NOT NULL,
  `quote_translation` text NOT NULL,
  `quote_source` varchar(50) DEFAULT NULL,
  `quote_source_ref` varchar(50) DEFAULT NULL,
  `dream_job` varchar(80) NOT NULL,
  `favourite_snack` varchar(60) NOT NULL,
  `hometown` varchar(60) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`member_id`, `full_name`, `student_id`, `part1_contribution`, `part2_contribution`, `quote_text`, `quote_lang`, `quote_dialect`, `quote_translation`, `quote_source`, `quote_source_ref`, `dream_job`, `favourite_snack`, `hometown`, `display_order`) VALUES
(1, 'Mohammed Sami Aljattal', '106218087', 'Home page (index.html) and its CSS, including the background graphic, merged-cell table, search box and footer links.', 'Converted index.html to index.php and built manage.php for displaying, filtering, searching and sorting EOIs.', 'الحلم ما له حدود، وكل خطوة صغيرة تقربني من مستقبلي.', 'ar-QA', 'Qatari Arabic', '\"Dreams have no limits, and every small step brings me closer to my future.\"', NULL, NULL, 'Doctor (now studying cybersecurity instead!)', 'Chips and Coca-Cola', 'Doha, Qatar', 1),
(2, 'Malik Al Badri', '106195601', 'Jobs page (jobs.html) and its CSS, including job research and the floated aside.', 'Converted jobs.html to jobs.php, created the jobs table so job descriptions load from the database, and built the job search.', 'ما تبدي تخسر إلا لمن تبدي تستسلم', 'ar-IQ', 'Iraqi Arabic', '\"You only start losing when you start giving up.\"', NULL, NULL, 'Chief AI security engineer', 'Grilled shrimp and coffee', 'Baghdad, Iraq', 2),
(3, 'Rabie Abdullah', '106242400', 'Application page (apply.html) and its CSS, including form validation and the Flexbox/Grid form layout.', 'Converted apply.html to apply.php, created the EOI table, and built process_eoi.php with server-side validation.', 'ما كان لله بقى و اتصل، وما كان لغيره انقطع وانفصل', 'ar-SY', 'Arabic', '\"Whatever is done for Allah stays and endures, and whatever is done for other than Him cuts off and fades away.\"', NULL, NULL, 'Leading a cybersecurity-oriented company', 'Strawberry milk and chips', 'Joulan, Syria', 3),
(4, 'Khadija Boussaha', '106237257', 'About page (about.html): its content and structure, including the team details, group photo and fun facts table, and the first draft of its CSS. Also set up and managed the team\'s Jira board (epics, user stories, tasks and sprints).', 'Converted about.html to about.php and created the about table, so member details, contributions and fun facts load from the database. Built deleting EOIs by job reference and changing EOI status, and managed the Jira board.', 'قريني وانا سيدك', 'ar-DZ', 'Algerian Arabic', '\"Teach me, and I will become your master.\" A student who is taught well can one day surpass the teacher.', NULL, NULL, 'Still deciding, and keeping my options open!', 'Schweppes', 'Constantine, Algeria', 4),
(5, 'Sara Kneina', '106214551', 'Shared CSS (styles.css) and the page-specific CSS files, the embedded and inline CSS, GitHub repository setup and GitHub Pages deployment.', 'Set up the project folder, GitHub repository and branches. Built the shared header, navigation and footer includes, settings.php, and the manager login, authentication and logout. Led the shared CSS, final integration and the ZIP and SQL submission.', 'وعسى أن تكرهوا شيئًا وهو خير لكم وعسى أن تحبوا شيئًا وهو شر لكم', 'ar', 'Arabic', '\"Perhaps you dislike something and it is good for you, and perhaps you love something and it is bad for you.\"', 'Qur\'an', 'Surah Al-Baqarah, 2:216', 'Still exploring', 'Toblerone', 'Syria and Algeria', 5);

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(10) UNSIGNED NOT NULL,
  `jobref` char(5) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `DOB` date NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `street` varchar(255) NOT NULL,
  `suburb` varchar(255) NOT NULL,
  `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` varchar(255) NOT NULL DEFAULT '',
  `otherskills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `jobref`, `firstname`, `lastname`, `DOB`, `gender`, `street`, `suburb`, `state`, `postcode`, `email`, `phone`, `skills`, `otherskills`, `status`) VALUES
(14, 'SF101', 'Sample', 'One', '1999-03-14', 'male', '1 Example Street', 'Melbourne', 'VIC', '3000', 'sample.one@example.com', '0412345678', 'Web Development, Web Accessibility (WCAG)', 'Sample data for testing', 'New'),
(15, 'SF101', 'Sample', 'Two', '2001-07-22', 'female', '22 Test Road', 'Sydney', 'NSW', '2000', 'sample.two@example.com', '0423456789', 'Figma/Design Tools', '', 'Current'),
(16, 'SF102', 'Sample', 'Three', '1995-11-05', 'female', '3 Demo Avenue', 'Brisbane', 'QLD', '4000', 'sample.three@example.com', '0434567890', 'Data Visualisation, Figma/Design Tools', 'Sample data for testing', 'Final');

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$72IX1MbtIywYqvVsVivslOABzES4kUPQU5R0sLM7UVZE.gw0E6v9W');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
