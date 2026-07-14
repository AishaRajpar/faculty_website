-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 14, 2026 at 08:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `faculty_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Leave') NOT NULL DEFAULT 'Present',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `student_id`, `teacher_id`, `program_id`, `attendance_date`, `status`, `created_at`) VALUES
(1, 1, NULL, 1, '2026-07-13', 'Present', '2026-07-13 04:28:12'),
(6, 9, NULL, 2, '2026-07-13', 'Present', '2026-07-13 04:57:26'),
(7, 19, NULL, 2, '2026-07-13', 'Absent', '2026-07-13 04:57:26'),
(8, 20, NULL, 2, '2026-07-13', 'Leave', '2026-07-13 04:57:26'),
(9, 5, NULL, 3, '2026-07-13', 'Absent', '2026-07-13 04:57:43'),
(10, 21, NULL, 3, '2026-07-13', 'Absent', '2026-07-13 04:57:43'),
(11, 22, NULL, 3, '2026-07-13', 'Present', '2026-07-13 04:57:43'),
(12, 23, NULL, 3, '2026-07-13', 'Present', '2026-07-13 04:57:43'),
(13, 24, NULL, 4, '2026-07-13', 'Present', '2026-07-13 04:57:54'),
(14, 25, NULL, 4, '2026-07-13', 'Absent', '2026-07-13 04:57:54'),
(15, 26, NULL, 4, '2026-07-13', 'Present', '2026-07-13 04:57:54');

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE `awards` (
  `award_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `award_name` varchar(255) DEFAULT NULL,
  `award_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `awards`
--

INSERT INTO `awards` (`award_id`, `teacher_id`, `award_name`, `award_date`) VALUES
(1, 1, 'Best Research Contribution in AI & Machine Learning', '2022-06-15'),
(2, 1, 'Excellence in Teaching Award - University of Sindh', '2021-03-10'),
(3, 1, 'Outstanding Publication Award (IEEE Research)', '2020-09-25'),
(4, 1, 'Research Excellence in Computer Science', '2019-11-05'),
(5, 2, 'Excellence in Research Award', '2023-04-12'),
(6, 2, 'Outstanding Teaching Award', '2021-09-18'),
(7, 2, 'Women in Technology Recognition', '2020-11-05'),
(8, 3, 'Best Faculty Performance Award', '2022-05-15'),
(9, 3, 'Outstanding Contribution in Web Technologies', '2021-11-10'),
(10, 9, 'good publisher', NULL),
(11, 10, 'Academic Excellence Recognition', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `book_name` varchar(100) NOT NULL,
  `author_name` varchar(50) NOT NULL,
  `book_description` text NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `book_name`, `author_name`, `book_description`, `quantity`) VALUES
(1, 'Database Systems', 'Korth', 'Learn DBMS concepts', 10),
(2, 'Operating System', 'Silberschatz', 'OS fundamentals', 8),
(3, 'Computer Networks', 'Tanenbaum', 'Networking basics', 12),
(4, 'Data Structures', 'Mark Allen Weiss', 'DS in depth', 15),
(5, 'Algorithms', 'CLRS', 'Algorithm design', 9),
(6, 'Software Engineering', 'Pressman', 'SE principles', 11),
(7, 'Artificial Intelligence', 'Russell', 'AI basics', 7),
(8, 'Machine Learning', 'Tom Mitchell', 'ML techniques', 6),
(9, 'Python Programming', 'Guido', 'Learn Python', 14),
(10, 'Java Programming', 'Herbert Schildt', 'Java basics', 13),
(11, 'C Programming', 'Dennis Ritchie', 'C language', 10),
(12, 'C++ Programming', 'Bjarne Stroustrup', 'OOP with C++', 9),
(13, 'Web Development', 'Jon Duckett', 'HTML CSS JS', 16),
(14, 'Database Design', 'Elmasri', 'Advanced DB design', 8),
(15, 'Cyber Security', 'William Stallings', 'Security basics', 7),
(16, 'Cloud Computing', 'Rajkumar Buyya', 'Cloud concepts', 6),
(17, 'Big Data', 'Viktor Mayer', 'Data analytics', 5),
(18, 'Digital Logic', 'Morris Mano', 'Logic design', 12),
(19, 'Microprocessors', 'Douglas Hall', 'Processor basics', 11),
(20, 'Compiler Design', 'Aho', 'Compiler concepts', 9),
(21, 'Discrete Mathematics', 'Rosen', 'Math for CS', 10),
(22, 'Linear Algebra', 'Strang', 'Matrices and vectors', 8),
(23, 'Probability', 'Sheldon Ross', 'Probability theory', 7),
(24, 'Statistics', 'Walpole', 'Statistical methods', 6),
(25, 'Networking Lab', 'Tanenbaum', 'Practical networking', 9),
(26, 'DBMS Lab', 'Korth', 'Database practice', 10),
(27, 'AI Lab', 'Russell', 'AI practical', 5),
(28, 'ML Lab', 'Tom Mitchell', 'ML experiments', 6),
(29, 'Software Testing', 'Myers', 'Testing techniques', 7),
(30, 'Project Management', 'Kerzner', 'Managing projects', 8),
(31, 'Human Computer Interaction', 'Alan Dix', 'HCI basics', 6),
(32, 'Computer Graphics', 'Hearn', 'Graphics design', 7),
(33, 'Game Development', 'Unity', 'Game programming', 5),
(34, 'Mobile App Dev', 'Google', 'Android iOS', 9),
(35, 'IoT', 'Samuel Greengard', 'Internet of Things', 6),
(36, 'Blockchain', 'Satoshi', 'Blockchain basics', 4),
(37, 'Data Mining', 'Han', 'Mining data', 7),
(38, 'Deep Learning', 'Goodfellow', 'Neural networks', 5),
(39, 'Natural Language Processing', 'Jurafsky', 'NLP basics', 6),
(40, 'Computer Vision', 'Szeliski', 'Image processing', 5),
(41, 'Ethical Hacking', 'CEH', 'Hacking basics', 4),
(42, 'Linux Administration', 'Nemeth', 'Linux OS', 6),
(43, 'Windows Server', 'Microsoft', 'Server admin', 5),
(44, 'Networking Security', 'Stallings', 'Secure networks', 7),
(45, 'Parallel Computing', 'Quinn', 'Multi-core systems', 4),
(46, 'Distributed Systems', 'Tanenbaum', 'Distributed computing', 6),
(47, 'Quantum Computing', 'Nielsen', 'Quantum basics', 3),
(48, 'Augmented Reality', 'Azuma', 'AR concepts', 4),
(49, 'Virtual Reality', 'Sherman', 'VR systems', 4),
(50, 'Embedded Systems', 'Mazidi', 'Embedded design', 5);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `contact_id` int(11) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`contact_id`, `phone`, `teacher_id`) VALUES
(1, '+923333774422', 1),
(2, '03011234567', 2),
(3, '03001234567', 3),
(4, '033137547326', 10);

-- --------------------------------------------------------

--
-- Table structure for table `dean`
--

CREATE TABLE `dean` (
  `dean_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dean`
--

INSERT INTO `dean` (`dean_id`, `user_id`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(255) NOT NULL,
  `dept_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_id`, `dept_name`, `dept_image`) VALUES
(1, 'Department of Software Engineering', 'swe.png'),
(2, 'Department of Information Technology', 'IT.png'),
(3, 'Department of Telecommunication Engineering ', 'TE.png'),
(4, 'Department of Electronic Engineering', 'EE.png');

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `education_id` int(11) NOT NULL,
  `degree_name` varchar(100) NOT NULL,
  `institute_name` varchar(255) DEFAULT NULL,
  `passing_year` date NOT NULL,
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`education_id`, `degree_name`, `institute_name`, `passing_year`, `teacher_id`) VALUES
(1, 'PhD in Computer Science', 'University Sains Malasiya', '0000-00-00', 1),
(2, 'MPhil Computer Science', 'University of Sindh', '0000-00-00', 1),
(3, 'MSc Information Technology', 'James cook University', '0000-00-00', 1),
(4, 'BSc Computer Science', 'University of Sindh', '0000-00-00', 1),
(5, 'PhD in Information Technology', 'University of Sindh', '0000-00-00', 2),
(6, 'MS Computer Science', 'Mehran University', '0000-00-00', 2),
(7, 'BS Information Technology', 'University of Sindh', '0000-00-00', 2),
(8, 'MS Software Engineering', 'University of Sindh', '0000-00-00', 3),
(9, 'BS Information Technology', 'University of Sindh', '0000-00-00', 3),
(10, 'PhD ', 'University of Sindh', '0000-00-00', 10);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `facility_id` int(11) NOT NULL,
  `facility_name` varchar(250) NOT NULL,
  `facility_description` text NOT NULL,
  `facility_img` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`facility_id`, `facility_name`, `facility_description`, `facility_img`) VALUES
(1, 'Computer Lab I', 'A fully equipped lab with modern computers for programming and software development.', 'computer_lab1.jpg'),
(2, 'Computer Lab II', 'Advanced computing lab used for practical sessions and project work.', 'computer_lab2.jpg'),
(3, 'Telecommunication Lab', 'Lab dedicated to communication systems, networking, and signal processing.', 'telecommunication_lab.jpg'),
(4, 'Electronics Lab', 'Facility for electronics experiments including circuits, microcontrollers, and hardware design.', 'electronics_lab.jpg'),
(5, 'Seminar Library', 'A quiet space with academic resources, research materials, and reference books.', 'seminar_library.jpg'),
(6, 'Common Room', 'A relaxation and social area for students with basic amenities.', 'common_room.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `posted_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`news_id`, `title`, `content`, `image`, `posted_by`, `created_at`) VALUES
(1, '1st National Conference on Emerging', '1st National Conference on Emerging Trends in Information and Engineering Technologies (NCETIET), organized by Institute of Information and Communication Technology (IICT), to be held on 4th – 5th March 2020, at IICT University of Sindh, Jamshoro. Last Date of submission of Article is 15th January 2020. For more Information visit http://iict.usindh.edu.pk/ncetiet2020/\r\nDate 2019-12-15', '1784009937_national.png', 'Aisha', '2026-07-12 12:23:29');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `portfolio_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `portfolio_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`portfolio_id`, `teacher_id`, `portfolio_description`) VALUES
(1, 1, 'Professor and researcher in Artificial Intelligence, Machine Learning, Database Systems, and Software Engineering with experience in academic research and teaching.'),
(2, 2, 'Prof. Dr. Arifa Bhutto is the Chairperson of the Department of Software Engineering at the University of Sindh. She is actively involved in academic leadership, research supervision, curriculum development, and promoting innovation in software engineering and emerging technologies.'),
(3, 3, 'Assistant Professor with expertise in Web Development, Database Systems, and Software Engineering. Focused on modern educational technologies and academic research.'),
(4, 9, 'Dr. Mumtaz Qabulio is a distinguished academic professional in the field of engineering and technology education. She has made valuable contributions to teaching, research, and academic development in higher education.\r\n\r\nShe is dedicated to providing quality education and actively focuses on student learning, innovation, and modern teaching methodologies. Her work emphasizes practical knowledge, research guidance, and skill development for future professionals.'),
(5, 10, 'Arjumand Bano is an academic professional with strong expertise in teaching, research, and academic development. She is passionate about delivering quality education, mentoring students, and contributing to innovative learning environments in higher education.'),
(6, 10, 'Arjumand Bano is an academic professional with strong expertise in teaching, research, and academic development. She is passionate about delivering quality education, mentoring students, and contributing to innovative learning environments in higher education.');

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `program_id` int(11) NOT NULL,
  `program_name` varchar(100) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`program_id`, `program_name`, `dept_id`) VALUES
(1, 'BS Software Engineering', 1),
(2, 'BS Information Technology', 2),
(3, 'BS Telecommunication Engineering ', 3),
(4, 'BS Electronic Engineering', 4);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `project_title` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL,
  `project_year` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `teacher_id`, `project_title`, `project_description`, `project_year`) VALUES
(1, 1, 'AI Based Smart Education System', 'A system that uses AI to improve student learning and performance analysis.', '2022'),
(2, 1, 'Online Examination Portal', 'Secure online exam system with auto grading and result generation.', '2021'),
(3, 1, 'University Management System', 'A complete system for managing students, teachers, and departments.', '2020'),
(4, 1, 'Research Data Analysis Tool', 'Tool for analyzing academic research data using Python and ML.', '2019'),
(5, 2, 'AI Based Learning Platform', 'Research project for smart education and adaptive learning systems.', '2023'),
(6, 2, 'Women in Tech Development Program', 'Academic initiative to support women in computing and technology.', '2022'),
(7, 3, 'Faculty Management System', 'Web-based system for managing faculty profiles, departments, and academic records.', '2023'),
(8, 3, 'Student Attendance Portal', 'Online attendance and reporting system for university students.', '2022'),
(9, 9, 'sjgf', 'dfvb', NULL),
(10, 10, 'Final Year Project Supervision', 'Research Paper Development\r\nCurriculum Improvement Projects', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `publications`
--

CREATE TABLE `publications` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `journal_name` varchar(150) DEFAULT NULL,
  `pub_type` enum('journal','conference','book','article') DEFAULT NULL,
  `pub_year` year(4) DEFAULT NULL,
  `doi_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publications`
--

INSERT INTO `publications` (`id`, `teacher_id`, `title`, `journal_name`, `pub_type`, `pub_year`, `doi_url`) VALUES
(1, 1, 'Probabilistic Modeling and Pattern Discovery-Based Sindhi Information Retrieval System', 'Information (MDPI)', 'journal', '2026', 'https://doi.org/10.3390/info17010082'),
(2, 1, 'A Blockchain-Enabled Smart Contract Architecture for Enhancing Transparency, Traceability, and Trust in Global Supply Chain Management', 'Computers (MDPI)', 'journal', '2026', 'https://doi.org/10.3390/computers15030198'),
(3, 1, 'From Cybersecurity to Digital Health: an AI-Based eGuide Framework for Oman Healthcare Centers', 'Sustainable Futures', 'journal', '2026', NULL),
(4, 1, 'The Feasibility and Acceptability of AI-Based eGuide for Healthcare Centers in Oman', 'Information (MDPI)', 'journal', '2025', NULL),
(5, 1, 'Sentiment Analysis of Romanized Sindhi Text', 'Journal of Intelligent & Fuzzy Systems', 'journal', '2020', NULL),
(6, 1, 'An Improved Positioning Accuracy Method of a Robot Based on Particle Filter', 'arXiv (CoRR)', 'journal', '2021', NULL),
(7, 1, 'I-Fintech Adoption Readiness', 'ICEB 2022 Conference Proceedings', 'conference', '2022', NULL),
(8, 1, 'Printed Text Image Database for Sindhi OCR', 'ACM Transactions on Asian and Low-Resource Language Information Processing', 'journal', '2016', NULL),
(9, 1, 'Phonetic-Based Sindhi Spellchecker System Using a Hybrid Model', 'Digital Scholarship in the Humanities', 'journal', '2016', NULL),
(10, 1, 'A Study of Sindhi Related and Arabic Script Adapted Languages Recognition', 'arXiv (CoRR)', 'journal', '2014', NULL),
(11, 1, 'Phonetic Based SoundEx & ShapeEx Algorithm for Sindhi Spell Checker System', 'arXiv (CoRR)', 'journal', '2014', NULL),
(12, 2, 'Machine Learning Applications in Smart Education', 'IEEE Access', 'journal', '2022', 'https://doi.org/10.xxxx/ml2022'),
(13, 2, 'AI Techniques for Educational Data Mining', 'Springer AI Journal', 'journal', '2021', 'https://doi.org/10.xxxx/ai2021'),
(14, 3, 'Modern Web Technologies in Education Systems', 'International Journal of Computer Science', 'journal', '2022', 'https://doi.org/10.xxxx/web2022'),
(15, 10, 'Research Paper', 'International Journal', NULL, NULL, NULL),
(16, 10, 'Research Paper', 'International Journal', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `result_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_name` varchar(150) NOT NULL,
  `exam_type` varchar(50) DEFAULT NULL,
  `marks_obtained` decimal(6,2) NOT NULL,
  `total_marks` decimal(6,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`result_id`, `student_id`, `teacher_id`, `subject_name`, `exam_type`, `marks_obtained`, `total_marks`, `created_at`) VALUES
(1, 1, NULL, 'Database Sysem', 'Midterm', 25.00, 30.00, '2026-07-13 04:58:47');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Teacher'),
(3, 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL,
  `skill_name` varchar(250) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`skill_id`, `skill_name`, `teacher_id`) VALUES
(1, 'Research Methodology', 1),
(2, 'Machine Learning', 1),
(3, 'Artificial Intelligence', 1),
(4, 'Data Analysis', 1),
(5, 'Academic Writing', 1),
(6, 'Python Programming', 1),
(7, 'Database Systems', 1),
(8, 'Software Engineering', 2),
(9, 'Academic Leadership', 2),
(10, 'Research Supervision', 2),
(11, 'Artificial Intelligence', 2),
(12, 'Curriculum Development', 2),
(13, 'Project Management', 2),
(14, 'Web Development', 3),
(15, 'PHP & MySQL', 3),
(16, 'Software Engineering', 3),
(17, 'Database Systems', 3),
(18, 'Frontend Development', 3),
(19, 'Research Supervision', 3),
(20, 'Web developer', 9),
(21, 'React developer', 9),
(22, 'Teaching Research Academic Writing Communication Skills Curriculum Development Student Mentoring', 10),
(23, 'Teaching', 10),
(24, ' Writing Communication ', 10);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `std_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `std_img` varchar(100) DEFAULT NULL,
  `std_batch` varchar(10) DEFAULT NULL,
  `std_rollno` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`std_id`, `user_id`, `program_id`, `std_img`, `std_batch`, `std_rollno`) VALUES
(1, 1, 1, 'std1.jpeg', '2K24', '20'),
(5, 8, 3, NULL, '2k25', '138'),
(8, 8, 1, NULL, '2024', '1'),
(9, 2, 2, NULL, '2026', '55'),
(19, 17, 2, NULL, '2026', '33'),
(20, 18, 2, NULL, '2026', '51'),
(21, 20, 3, NULL, '2025', '1'),
(22, 21, 3, NULL, '2025', '19'),
(23, 22, 3, NULL, '2025', '12'),
(24, 23, 4, NULL, '2023', '34'),
(25, 24, 4, NULL, '2023', '23'),
(26, 25, 4, NULL, '2023', '16');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `url` varchar(250) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `teacher_name` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `user_id`, `url`, `designation`, `dept_id`, `teacher_name`, `email`, `linkedin_url`, `gender`) VALUES
(1, NULL, 'dilnawaz.JPG', ' Professor', 2, 'Dr Dil Nawaz Hakro', 'dilnawaz@usindh.edu.pk', 'https://www.linkedin.com/in/prof-dr-dil-nawaz-hakro-921705206/?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BnRGI4B%2BzQSiW6Q3lzndUHg%3D%3D', 'Male'),
(2, NULL, 'arifa_bhutto.jpg', 'Professor', 2, 'Prof. Dr. Arifa Bhut', 'arifa.bhutto@usindh.edu.pk', 'https://www.linkedin.com/in/prof-dr-arifa-bhutto/', 'Female'),
(3, NULL, 'kamran.jpg', 'Assistant Professor', 2, 'Dr Kamran Dahri', 'kamran.dahri@usindh.edu.pk', 'https://www.linkedin.com/in/kamrandahri/', 'Male'),
(9, NULL, '', 'Assistant', 1, 'Dr Mumtaz', 'mumtazaqabulio@gmail.com', 'woeirteuitpqwyrewo.com', 'Female'),
(10, NULL, '1780396320_arjumand.jpg', 'Associate Professor', 1, 'Dr Arjumand Bano', 'arjumand@usindh.edu.pk', 'https://www.linkedin.com/in/arjumandbano/?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BcoHxgWWNQBugondi%2FL8mXQ%3D%3D', 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `timetable_id` int(11) NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_name` varchar(150) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verify_token` varchar(64) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role_id`, `is_verified`, `verify_token`, `last_login`) VALUES
(1, 'Aisha', 'aisharajpar09@gmail.com', '$2y$10$ngCSra9IZ1F9LlR8YzkknO/U4v4CsmvR8WR409TdlyWDZCgmHGLzS', 1, 1, NULL, NULL),
(2, 'Faiza', 'faiza89@gmail.com', '$2y$10$i3l4Jz5SmvCUN4nv.Nzu0.o3B.T4gWCfMVYsAAqgDrwHsXx1I3jQ2', 3, 1, NULL, NULL),
(5, 'Lachman', 'lachmandas@gmail.com', '$2y$10$I708LWxbvTB4jQld3/j00uYXJAglDBq8rBq4/nFXP9Fl29/UcHJay', 1, 1, NULL, NULL),
(6, 'Prof. Dr. Lachman Das Dhomeja', 'lachmandas123@gmail.com', '$2y$10$ANJWNiwPt/thZNeRpun/IedkACP1gLcm5ufQpmziwTEZ7mTV.xZQi', 1, 1, NULL, NULL),
(7, 'Aisha', 'aisha@gmail.com', '$2y$10$pvumfltLOXezp3BvsiKwa.pa3w2JsrW4S4RRnlfAuy7sGbq/Gg552', 3, 1, NULL, NULL),
(8, 'Saiqa', 'saiqa@gmail.com', '$2y$10$924Bhs.3279AaxV6f2RP4.ZIgd/BzF01vzECLTNtojVE8RqYfZ/AG', 3, 1, NULL, NULL),
(9, 'Aisha', '2k24-swe-20@usindh.edu.pk', '$2y$10$P.H9o5EHSyRgcg.EgOlNIeaZYAOCbNfHdNqg0YgnCoqw7B8wcaFGy', 3, 1, NULL, NULL),
(10, 'Dr Lachmandas', 'lashmandas@gmail.com', '$2y$10$WSCzz8fHVOBRu4CXQigNX.RxuTM2.DhJRsmtUSgzWMun99c4stlf2', 1, 1, NULL, NULL),
(11, 'Aisha', 'aisharajpar09900@gmail.com', '$2y$10$uvAgJs.2grRTFKNs7eGmv.ah4IhD5PtGCWtp4sKimGwnt25UNPol.', 1, 1, NULL, NULL),
(12, 'Dr Lachmandas', 'lashmandas1122@gmail.com', '$2y$10$l/PkJP/yDESQniIWA.KRwOfu98Ms5kWBAo5mI.nJkfRThDECh1yDK', 1, 1, NULL, NULL),
(14, 'Aisha', 'aisharajpargr18@example.com', '$2y$10$qJQKFrozLp2XVllB8TjIEuicl3w9iQG2NJ0mwa243ifJIaVCfEvk.', 1, 1, NULL, '2026-07-14 06:18:33'),
(15, 'Faiza', 'faiza@gmail.com', '$2y$10$V5k6XO5HHKHNJxutbAhXXOAjCfckW1cdQWTy6lykmNo6mvFt3zv7K', 3, 0, 'f6a47af86577edbf99910834a526c6b7489b7aeb766ff32abccb0fc0d4ca1bdc', NULL),
(16, 'Faiza', 'aisharajparsanghar20@gmail.com', '$2y$10$ZXsb7Ylb9//CekqrW8f7nOYdS/7l3Xs.cITeJpGYNTktaKhU9g3aK', 3, 0, 'bc1e4faeed940da81f3c8a4a44f6dc11d51c0bed1b55899e752b51425ae65114', NULL),
(17, 'Aqsa', 'aqsa@mial.com', '$2y$10$nEYVBm5QkcpqGDUQyPkKLeZRivXne3D6PrRUy3zK4CHNA1l2PHZFK', 3, 0, '3eca79b81f9f1ce4c0a5881e75d990c87b92f142d2cce3713c124748878637d9', NULL),
(18, 'Eman', 'eman@gmail.com', '$2y$10$0/6qUC9hVA0olK2LIyuAouwOVxVo0bMl./Njr774I5nKa0iOCzvlK', 3, 0, '3fed47854fb268bf5ab750c63409b148a4232619ab2e259375084216a456617e', NULL),
(19, 'Nayab', 'nayab@gmail.com', '$2y$10$.bCXC6D.hjihE3Wm6rRDyuTct0SmcwugjOwf1gR9QkOOOfYGjjpyG', 3, 0, '5aa5e1cf088d99184bf8693a30b8d1b0e717d895db65a4934126a737597b7715', NULL),
(20, 'Ali', 'ali@gmail.com', '$2y$10$38LBgO1JknbjswslEE209uFWxO5An4IEjwxo.2Bz4/4ZV1NaaRcUO', 3, 0, '64a2e28f7a77a40711165e53b4f6c5a12899fd3f44c53e367ebdd4fd6ecbb1e7', NULL),
(21, 'Ahmed', 'ahmed@gmail.com', '$2y$10$ev.a3h2DJbCXWtYgkxPCxOC34iBGTpXb43UMLDI7EBsiRVjosPdOC', 3, 0, 'e2bf8bf77c3cd813633acb77c39ad32cd568042d0b43282355ed982a2a3a3c89', NULL),
(22, 'Sanam', 'sanam@gmail.com', '$2y$10$MbyjFFcGPYFx0wRwmxhYsuacrtw9SqhwUOv/KG6xpdhc6p3Yw5HtW', 3, 0, '7b0077408144530df45f4a5db8dae3025434e538fd2498c27023494c47125f46', NULL),
(23, 'Muhammad Hussain', 'hussain@gmail.com', '$2y$10$tgwyhLGoQsNzftFqKcBsbuzCxQqnrjW1TqcfnFp79U4iqptheQGTi', 3, 0, '38987a34bb385f73cc31dfc74a32229cd7bce2449164b3d2e5560c5db19833b9', NULL),
(24, 'Abdullah', 'abdullah@gmail.com', '$2y$10$1YCZa8x61iMHRz1gf/gLpOg0kr6TVYKt9N7qOdIWCT7PeVCvPo6Nu', 3, 0, '425e2d9405bee19044eae6238d328b693fc49841b45f3a0cb71c023e5339cf6f', NULL),
(25, 'Muhammad Hadi', 'hadi@gmail.com', '$2y$10$BVXeye1TMpWfEcYduA2QkexorOJP7XZtU34gcKS7FsfZAY3SKK5w2', 3, 0, '80fcf9224301bf8ac17736292d9cf4af841de5b058ac90628f510b71eec36c99', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `student_date` (`student_id`,`attendance_date`);

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`award_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `dean`
--
ALTER TABLE `dean`
  ADD PRIMARY KEY (`dean_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`education_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`facility_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`portfolio_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`program_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `publications`
--
ALTER TABLE `publications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`result_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`std_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`timetable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dean`
--
ALTER TABLE `dean`
  MODIFY `dean_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `education_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `facility_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `portfolio_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `program_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `publications`
--
ALTER TABLE `publications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `result_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `std_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `timetable_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `awards_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `dean`
--
ALTER TABLE `dean`
  ADD CONSTRAINT `dean_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD CONSTRAINT `portfolio_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `program_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`dept_id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `publications`
--
ALTER TABLE `publications`
  ADD CONSTRAINT `publications_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `program` (`program_id`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`dept_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
