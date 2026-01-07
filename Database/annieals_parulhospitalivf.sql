-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 03:43 PM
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
-- Database: `annieals_parulhospitalivf`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_our_mission`
--

CREATE TABLE `about_our_mission` (
  `id` int(11) NOT NULL,
  `about_our_mission_title` varchar(255) NOT NULL,
  `about_our_mission_description` text NOT NULL,
  `about_our_mission_information` text NOT NULL,
  `about_our_mission_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_our_mission`
--

INSERT INTO `about_our_mission` (`id`, `about_our_mission_title`, `about_our_mission_description`, `about_our_mission_information`, `about_our_mission_image`) VALUES
(1, 'Getting good care before, during, and after your pregnancy is very important.', 'Our mission is to provide safe affordable and transparent maternity, gynec and fertility services to all women.', 'Provide world-class Gynaecological Services in Infertility, Endoscopy, Maternity and Sonography. Excel in super-specialized gynaecological care based on evidences. A wide database of knowledge for future use and dissemination. Target development of newer technology and the full range of protocols. Gain recognition to our centre for post graduate fellowships like DNB, DGO. Be instrumental in enhancing public healthcare through knowledge dissemination & diagnostic camps.', 'pregnancy-tests.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `about_our_vision`
--

CREATE TABLE `about_our_vision` (
  `id` int(11) NOT NULL,
  `about_our_vision_title` varchar(255) NOT NULL,
  `about_our_vision_description` text NOT NULL,
  `about_our_vision_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_our_vision`
--

INSERT INTO `about_our_vision` (`id`, `about_our_vision_title`, `about_our_vision_description`, `about_our_vision_image`) VALUES
(1, 'Getting good care before, during, and after your pregnancy is very important.', 'Parul women’s hospital envisions a hospital where all women have access to quality medical care and cutting edge technology at affordable price.To become a world-class tertiary medical centre in Gynaecology, providing quality healthcare at affordable rates with maximum patient satisfaction while collaborating with leaders in the field and disseminating knowledge. ', 'pregnancy-maternity.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `about_us_title` varchar(255) NOT NULL,
  `about_us_description` text DEFAULT NULL,
  `icon_1` varchar(255) DEFAULT NULL,
  `icon_2` varchar(255) DEFAULT NULL,
  `icon_3` varchar(255) DEFAULT NULL,
  `icon_4` varchar(255) DEFAULT NULL,
  `icon_5` varchar(255) DEFAULT NULL,
  `icon_6` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `about_us_title`, `about_us_description`, `icon_1`, `icon_2`, `icon_3`, `icon_4`, `icon_5`, `icon_6`) VALUES
(1, 'Parul Women’s Hospital & IVF Center is best healthy pregnancy fertility & IVF center.', 'In Parul Hospital each and every patient get personal attention from Dr. Parul Sharda and Dr. Pratish Sharda. From beginning till the end patient are in constant contact with them. This makes the treatment more transport and effective with less anywish to the patient. This also makes the doctors answerable to the patient.', 'icon_1.png', 'icon_2.png', 'icon_3.png', 'icon_4.png', 'icon_5.png', 'icon_6.png');

-- --------------------------------------------------------

--
-- Table structure for table `about_video_gallery`
--

CREATE TABLE `about_video_gallery` (
  `id` int(11) NOT NULL,
  `about_video_gallery_title` varchar(255) DEFAULT NULL,
  `about_video_gallery_video_link` varchar(255) DEFAULT NULL,
  `about_video_gallery_thumbnail` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`, `name`, `img`) VALUES
(1, 'admin@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Parul Hospital Ivf', '6103a48ca5702.png');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `message` text DEFAULT NULL,
  `added_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int(11) NOT NULL,
  `bg_title` text NOT NULL,
  `bg_content` text NOT NULL,
  `bg_create_date` text NOT NULL,
  `image` text NOT NULL,
  `bg_excerpt` text NOT NULL,
  `title` text NOT NULL,
  `keyworld` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `bg_title`, `bg_content`, `bg_create_date`, `image`, `bg_excerpt`, `title`, `keyworld`, `description`) VALUES
(1, 'Hospital', 'this is Hospital  ', '2025-11-20', 'Reception-1.jpg', 'Hospital', 'Hospital', 'Hospital', 'Hospital');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `cname` varchar(200) NOT NULL,
  `sortname` varchar(200) NOT NULL,
  `des` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `address` text DEFAULT NULL,
  `phone1` varchar(50) DEFAULT NULL,
  `phone2` varchar(50) DEFAULT NULL,
  `phone3` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`id`, `address`, `phone1`, `phone2`, `phone3`, `email`) VALUES
(1, '4th Floor, Shilp Complex, Opp.Oxford Tower, Gurukul Road, Memnagar, Ahmedabad-380052', '7490051234', '079-27470001', '079-40394650', ' parulhospital@yahoo.in');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `designation`, `description`, `image`) VALUES
(1, 'Dr. Pratish Sharda', 'Gynec Specialist', 'Dr.Pratish Sharda has done his M.B.B.S from NHL MEDICAL COLLEGE , Ahmedabad. He then went on to do his masters in obs and gynec from the same institute and attached hospitals.After gaining huge experience in open and vaginal surgeries he left for Germany to do his training in laparoscopic and hysteroscopic surgeries .There he gained vast experience in laproscopic and infertility surgeries.He has undergone extensive training in Uro gynaecology from Madras Medical college, Chennai.He is polite , humble , soft spoken and believes in patient oriented approach.', 'dr_prarish.png'),
(2, 'Dr. Parul Sharda', 'MD Gynec Infertility Specialist', 'Dr.Parul Sharda has done her MBBS from prestigious Maulana Azad medical college in Delhi . She went on to do her masters in pbs and gynec from NHL medical college in Ahmedabad. During her masters she was intrigued by infertility and problems suffered by infertile women and hence decided to persue this . She has done various training programs from recognised institutes in Ahmedabad and Mumbai. She is a trained embryologist and believes that where there is a will there is a way.', 'dr_parulsharda.png');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_degrees`
--

CREATE TABLE `doctor_degrees` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `degree` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_degrees`
--

INSERT INTO `doctor_degrees` (`id`, `doctor_id`, `degree`) VALUES
(1, 1, 'MS (Gynec)'),
(2, 1, 'Diploma in Advance Endoscopy (Germany)'),
(3, 2, 'MD (Gynec) Obstetrician & Gynecologist'),
(4, 2, 'Infertillity Specialist'),
(5, 2, 'PGDH & HM (AMA,CSUSB-USA)');

-- --------------------------------------------------------

--
-- Table structure for table `fertility_center`
--

CREATE TABLE `fertility_center` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fertility_center`
--

INSERT INTO `fertility_center` (`id`, `heading`, `description`, `image`) VALUES
(1, 'HOW TO CHOOSE A FERTILITY CENTER?', 'Fertility treatment can be mentally, physically, emotionally and financially challenging.That’s why, its important to choose a fertility centre that presents you with a timely, accurate diagnosis and a well thought out treatment plan. Here is a checklist which can help you decide which center to choose.', 'human-egg-cell-anatomy-fertilisation.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `fertility_center_services`
--

CREATE TABLE `fertility_center_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_information` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fertility_center_services`
--

INSERT INTO `fertility_center_services` (`id`, `service_name`, `service_information`) VALUES
(1, 'Check for Specialised Doctors', 'Fertility treatment requires requires an expert doctor who can make an accurate diagnosis and then device a treatment plan which can help the patient meet their family goals. Your choice of clinic should hinge on the credentials and experience of the doctors that practise there. Gain a keyhole into the speciality and expertise of each doctor through online ratings, reviews and recommendations, or referrals from friends or relatives.'),
(2, 'Examine Infrastructure', 'Infrastructure directly affects fertility success rates, which is why you should keep a basic facilities checklist while evaluating options. Check for a dedicated laboratory, an air quality-optimised operating theatre dedicated to fertility, a separate andrology lab and environmental control features. Even little setbacks can hinder conception, so it\'s essential to pay attention to the little details.'),
(3, 'Evaluate Technology & Equipment', 'with limited capabilities tend to force-fit couples into treatment programmes that are extremely unlikely to work. This is often because they . A modern technology suite can significantly influence success rates and offer you a tailor-made treatment plan. Check whether your preferred clinic provides the latest technologies, such as time lapse embryo monitoring, preimplantation genetic screening (PGS), DNA fragmentation index (DFI), laser assisted hatching (LAH) and micro testicular sperm extraction (micro TESE). Even if you don\'t need these treatments, the fact that your clinic has them speaks volumes.'),
(4, 'Assess the fee and the charges', 'Fertility treatment can be expensive and challenging to pocket.Ask about charges and packages and about hidden costs.Also enquire if facility for financial assistance is available'),
(6, 'Assess Confidentiality & Transparency', 'Insist upon a clinic which offers you complete transparency and maintains your privacy.A fertility center which also carries out maternity work ensures you get best treatment throughout your pregnancy while safeguarding your privacy.');

-- --------------------------------------------------------

--
-- Table structure for table `for_patient`
--

CREATE TABLE `for_patient` (
  `id` int(11) NOT NULL,
  `section_type` enum('stages','timeline','eat_not_eat') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `left_side_title` varchar(255) DEFAULT NULL,
  `left_side_content` text DEFAULT NULL,
  `right_side_title` varchar(255) DEFAULT NULL,
  `right_side_content` text DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `for_patient`
--

INSERT INTO `for_patient` (`id`, `section_type`, `title`, `subtitle`, `content`, `left_side_title`, `left_side_content`, `right_side_title`, `right_side_content`, `image1`, `image2`, `image3`) VALUES
(1, 'stages', 'Stages of pregnancy', 'Pregnancy', '<p>Pregnancy lasts about 40 weeks, counting from the first day of your last normal period. The weeks are grouped into three trimesters. Find out what\'s happening with you and your baby in these three stages.</p>', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'timeline', 'Taking Care Of You And Your Baby Pregnancy Timeline', 'Pregnancy Timeline', 'Pregnancy timeline shows the development and recommended care across trimesters. Use the timeline image below to explain weight and growth benchmarks and trimester milestones.\r\n Trimester summary (example):\r\n \r\n   1st Trimester — weeks 1–12: major organ formation begins, early development.\r\n   2nd Trimester — weeks 13–28: growth, movement, many symptoms ease.\r\n   3rd Trimester — weeks 29–40: final growth, preparation for birth.\r\n \r\n Use the timeline graphic to show weekly progression, average weight gain, and key checks.', '', '', '', '', '01.png', '02.png', '03.png'),
(3, 'eat_not_eat', 'What You Eat And To Not Eat During Pregnancy:', '', 'Having a healthy diet is vital during pregnancy. Optimal nutrition can help a person meet the increased physical demands of pregnancy and help the fetus develop.', 'Healthy Food', 'Approved Tatty Fish,\r\nLeafy Greens,\r\nBeans & Lentils,\r\nBeans & Lents', 'Food To Avoid', 'Excessive Amonuts of Caffeine,\r\nDetox From Alcohol,\r\nStop Birth Control, Quit Smoking', 'What_You_Eat_And_To_Not_Eat_During_Pregnancy.jpg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `home_about`
--

CREATE TABLE `home_about` (
  `id` int(11) NOT NULL,
  `home_about_title` varchar(255) NOT NULL,
  `home_about_description` text NOT NULL,
  `home_about_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_about`
--

INSERT INTO `home_about` (`id`, `home_about_title`, `home_about_description`, `home_about_image`) VALUES
(1, 'Parul Womens’ Hospital fertility & IVF center.', 'Parul Womens’ Hospital is state of art Center which was established in 2015 to help women seek best medical care.We offer complete basket of Obstetric , Gynaec and Fertility treatment to fulfill the needs of women and couples of all age groups.In our hospital each and every patient gets personal attention from Dr.Parul Sharda and Dr.Pratish Sharda.From beginning till end patients are in constant touch with them.This makes treatment more transparent and effective and creates trust between the doctor and the patient. Parul Womens’ Hospital envisions an environment where all women have access to affordable, quality medical care.', 'ferti2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `home_banner`
--

CREATE TABLE `home_banner` (
  `id` int(11) NOT NULL,
  `home_banner_title` varchar(255) NOT NULL,
  `home_banner_description` text NOT NULL,
  `home_banner_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_banner`
--

INSERT INTO `home_banner` (`id`, `home_banner_title`, `home_banner_description`, `home_banner_image`) VALUES
(1, 'Finding difficulty in conceiving a baby ?', 'There are multiple factors which can cause fertility issues in both males and females.We have customised treatment options for both the partners to help them achieve their dream of parenthood.Get in touch with our team to start your journey today.', 'sad-couple-with-negative-pregnancy-test.png');

-- --------------------------------------------------------

--
-- Table structure for table `home_info_section_one`
--

CREATE TABLE `home_info_section_one` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_info_section_one`
--

INSERT INTO `home_info_section_one` (`id`, `image`) VALUES
(1, 'book-image.png');

-- --------------------------------------------------------

--
-- Table structure for table `home_info_section_three`
--

CREATE TABLE `home_info_section_three` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `subheading` varchar(255) DEFAULT NULL,
  `image_left` varchar(255) DEFAULT NULL,
  `image_right` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_info_section_three`
--

INSERT INTO `home_info_section_three` (`id`, `heading`, `subheading`, `image_left`, `image_right`) VALUES
(1, 'Are you looking for fertility & IVF center? ', 'Talk with us for support.', 'contact-banner-img-2.png', 'contact-banner-img-1.png');

-- --------------------------------------------------------

--
-- Table structure for table `home_info_section_two`
--

CREATE TABLE `home_info_section_two` (
  `id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `image_left` varchar(255) DEFAULT NULL,
  `image_right` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_info_section_two`
--

INSERT INTO `home_info_section_two` (`id`, `content`, `image_left`, `image_right`) VALUES
(1, 'Ethical and transparent work.Mental satisfaction.Result oriented work.Support throughout the journey.Provide world-class Gynaecological Services in Infertility, Endoscopy, Maternity and Sonography.Excel in super-specialized gynaecological care based on evidences.a wide database of knowledge for future use and dissemination.Target development of newer technology and the full range of protocols.Disseminate knowledge among doctors, colleagues and post graduate student.&nbsp;', 'promo-video-img-1.png', 'promo-video-img-2.png');

-- --------------------------------------------------------

--
-- Table structure for table `home_patient_guide`
--

CREATE TABLE `home_patient_guide` (
  `id` int(11) NOT NULL,
  `home_patient_guide_title` varchar(255) NOT NULL,
  `home_patient_guide_description` text NOT NULL,
  `home_patient_guide_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_patient_guide`
--

INSERT INTO `home_patient_guide` (`id`, `home_patient_guide_title`, `home_patient_guide_description`, `home_patient_guide_image`) VALUES
(1, 'FIRST CONSULTATION', 'As soon as you make up your mind to meet a fertility specialist book a Consultation.Make sure to carry all your reports and documents when you go to meet your doctor.A questionnaire with a list of questions you want to ask helps you to get all your doubts and queries solved.Our team will review your medical history and counsell you in detail regarding the treatment option including the overall cost of the treatment.The team might also advice a few investigations and medicines to get you started on this journey.', 'ivf_visit_process.png'),
(2, 'STARTING IVF', 'The actual treatment starts from 2nd day of cycle. Depending upon your medical history, BMI etc doctor puts you on certain injections which are to be taken till your follicles grow and obtain an optimum size after which trigger is given and 34-35 hours after the trigger , under anaesthesia follicles are extracted outside the females body where they are then processed and mixed with male partners sperms.The female is discharged with few medicines and asked to revisit the hospital for embryo transfer .', NULL),
(3, 'Embryo Transfer', 'Either fresh or frozen embryos are transferred inside the females uterus after preparing the endometrium. For this the patient might need to visit the hospital a couple of times.After 15 days of embryo transfer beta HCG is done to check whether the patient has conceived or not.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `infrastructure`
--

CREATE TABLE `infrastructure` (
  `id` int(11) NOT NULL,
  `infra_image1` varchar(255) DEFAULT NULL,
  `infra_image2` varchar(255) DEFAULT NULL,
  `infra_image3` varchar(255) DEFAULT NULL,
  `infra_image4` varchar(255) DEFAULT NULL,
  `infra_image5` varchar(255) DEFAULT NULL,
  `infra_image6` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `infrastructure`
--

INSERT INTO `infrastructure` (`id`, `infra_image1`, `infra_image2`, `infra_image3`, `infra_image4`, `infra_image5`, `infra_image6`) VALUES
(1, 'Reception-1.jpg', 'waiting_area-2.jpg', 'rooms-3.jpg', 'consultingroom-4.jpg', 'IVF-lab-5.jpg', 'operation_theatre-6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ivf_treatment`
--

CREATE TABLE `ivf_treatment` (
  `id` int(11) NOT NULL,
  `ivf_title` varchar(255) NOT NULL,
  `ivf_description` longtext NOT NULL,
  `ivf_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `metatag`
--

CREATE TABLE `metatag` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `title` text NOT NULL,
  `keyworld` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opening_hours`
--

CREATE TABLE `opening_hours` (
  `id` int(11) NOT NULL,
  `mon_morning` varchar(50) DEFAULT NULL,
  `mon_evening` varchar(50) DEFAULT NULL,
  `tue_morning` varchar(50) DEFAULT NULL,
  `tue_evening` varchar(50) DEFAULT NULL,
  `wed_morning` varchar(50) DEFAULT NULL,
  `wed_evening` varchar(50) DEFAULT NULL,
  `thu_morning` varchar(50) DEFAULT NULL,
  `thu_evening` varchar(50) DEFAULT NULL,
  `fri_morning` varchar(50) DEFAULT NULL,
  `fri_evening` varchar(50) DEFAULT NULL,
  `sat_morning` varchar(50) DEFAULT NULL,
  `sat_evening` varchar(50) DEFAULT NULL,
  `sun_morning` varchar(50) DEFAULT NULL,
  `sun_evening` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `opening_hours`
--

INSERT INTO `opening_hours` (`id`, `mon_morning`, `mon_evening`, `tue_morning`, `tue_evening`, `wed_morning`, `wed_evening`, `thu_morning`, `thu_evening`, `fri_morning`, `fri_evening`, `sat_morning`, `sat_evening`, `sun_morning`, `sun_evening`) VALUES
(1, '10:00 am - 1:00 pm', '6:00 pm to 8:00 pm', '10:00 am - 1:00 pm', '6:00 pm to 8:00 pm', '10:00 am - 1:00 pm', '6:00 pm to 8:00 pm', '10:00 am - 1:00 pm', '6:00 pm to 8:00 pm', '10:00 am - 1:00 pm', '', '10:00 am - 1:00 pm', '', 'Emergency only', '');

-- --------------------------------------------------------

--
-- Table structure for table `our_services`
--

CREATE TABLE `our_services` (
  `id` int(11) NOT NULL,
  `service_icon` varchar(255) DEFAULT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_heading` varchar(255) DEFAULT NULL,
  `service_information` text DEFAULT NULL,
  `service_points` text DEFAULT NULL,
  `service_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_services`
--

INSERT INTO `our_services` (`id`, `service_icon`, `service_name`, `service_heading`, `service_information`, `service_points`, `service_image`) VALUES
(1, '1763532950_icon.png', 'Fertility services', 'Fertility Services', 'Fertility clinic - detailed assessment with counselling', 'Fertility Ultrasound,Ovulation induction and monitoring,IUI,IVF/ICSI,BLASTOCYST CULTURE,EMBRYO FREEZING / OVA FREEZING / SEMEN FREEZING,PESA / TESA', '1763532950_service.jpg'),
(2, '1763533041_icon.png', 'Latest Embroyology Procedure', 'Latest Embroyology Procedure', 'An embryologist is nothing short of a scientist, who helps to create viable embryos to either be used in IVF treatment or while embryo freezing. The responsibilities of embryologist involve prudently managing and maintaining the genetic fabric used in creating embryos. They also take care of the development of the embryos closely.', 'Blastocyst culture,Embryo freezing,Laser hatching,Embryo biopsy', '1763533041_service.jpg'),
(3, '1763533644_icon.png', 'Obstetric services', 'Male Infertility Solution', '', 'Painless delivery,Normal delivery,Caesarean section,high risk pregnancy,Prenatal counselling and vaccination', '1763533644_service.jpg'),
(4, '1763533725_icon.png', 'Gynec Services', 'Gynec Services', 'At Parul Womens’ Hospital, we offer you the entire spectrum of gynaecological services that a woman might need in her lifetime. We practice the latest treatments and medical procedures, and pride ourselves on our expertise in the field.', 'ALL LAPROSCOPIC AND HYSTEROSCOPIC SURGERIES,Hysterectomy,All gynec surgeries,Family planning services,cancer surgeries', '1763533725_service.jpg'),
(5, '1763533891_icon.png', 'Urogynec Services', 'Urogynec Services', 'At Parul Womens’ Hospital,We are Specifically trained to treat pelvic floor disorders, including urinary or fecal incontinence, constipation or pelvic organ prolapse (displacement of the uterus and/or vagina).', 'TOT,TVT,VAULT SUSPENSION,SACROSPINOUS FIXATION,CYSTOSCOPY,URINARY INCONTINENCE MANAGEMENT', '1763533891_service.jpg'),
(6, '1763533980_icon.png', 'Other Services', 'Other Services', 'Maternity care is all care in relation to pregnancy, childbirth and the postpartum period. In the Netherlands maternity care is provided by midwives and general practitioners (GPs) in primary care and midwives and gynecologists in secondary care. To be able to interpret women\'s experience with the quality of maternity care, it is necessary to take into account their \'care path\', that is: their route through the care system.', 'Cancer screening and counselling,Adolescent clinic,Menopause clinic,MTP services', '1763533980_service.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `our_service_title`
--

CREATE TABLE `our_service_title` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_service_title`
--

INSERT INTO `our_service_title` (`id`, `title`) VALUES
(1, 'What Medical Services Do We Offer?');

-- --------------------------------------------------------

--
-- Table structure for table `patient_stages`
--

CREATE TABLE `patient_stages` (
  `id` int(11) NOT NULL,
  `stage_title` varchar(255) NOT NULL,
  `content1` longtext DEFAULT NULL,
  `content2` longtext DEFAULT NULL,
  `content3` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_stages`
--

INSERT INTO `patient_stages` (`id`, `stage_title`, `content1`, `content2`, `content3`) VALUES
(1, 'First trimester (week 1–week 12)', 'During the first trimester your body undergoes many changes. Hormonal changes affect almost every organ system in your body. These changes can trigger symptoms even in the very first weeks of pregnancy. Your period stopping is a clear sign that you are pregnant. Other changes may include:', 'Extreme tiredness.Tender, swollen breasts. Your nipples might also stick out.Upset stomach with or without throwing up (morning sickness).Cravings or distaste for certain foods.Mood swings.Constipation (trouble having bowel movements).Need to pass urine more often.Headache.Heartburn.Weight gain or loss.', 'As your body changes, you might need to make changes to your daily routine, such as going to bed earlier or eating frequent, small meals. Fortunately, most of these discomforts will go away as your pregnancy progresses. And some women might not feel any discomfort at all! If you have been pregnant before, you might feel differently this time around. Just as each woman is different, so is each pregnancy.'),
(2, 'Second trimester (week 13–week 28)', 'Most women find the second trimester of pregnancy easier than the first. But it is just as important to stay informed about your pregnancy during these months.You might notice that symptoms like nausea and fatigue are going away. But other new, more noticeable changes to your body are now happening. Your abdomen will expand as the baby continues to grow. And before this trimester is over, you will feel your baby beginning to move!As your body changes to make room for your growing baby, you may have:', 'Body aches, such as back, abdomen, groin, or thigh pain.Stretch marks on your abdomen, breasts, thighs, or buttocks.Darkening of the skin around your nipples.A line on the skin running from belly button to pubic hairline.Patches of darker skin, usually over the cheeks, forehead, nose, or upper lip, Patches often match on both sides of the face, This is sometimes called the mask of pregnancy.Numb or tingling hands, called carpal tunnel syndrome.Itching on the abdomen, palms, and soles of the feet, (Call your doctor if you have nausea, loss of appetite, vomiting, jaundice or fatigue combined with itching, These can be signs of a serious liver problem).Swelling of the ankles, fingers, and face, (If you notice any sudden or extreme swelling or if you gain a lot of weight really quickly, call your doctor right away, This could be a sign of preeclampsia)', ''),
(3, 'Third trimester (week 29–week 40)', 'You\'re in the home stretch! Some of the same discomforts you had in your second trimester will continue. Plus, many women find breathing difficult and notice they have to go to the bathroom even more often. This is because the baby is getting bigger and it is putting more pressure on your organs. Don\'t worry, your baby is fine and these problems will lessen once you give birth.Some new body changes you might notice in the third trimester include: ', '&nbsp;Shortness of breath.&nbsp;Heartburn.&nbsp;Swelling of the ankles, fingers, and face, (If you notice any sudden or extreme swelling or if you gain a lot of weight really quickly, call your doctor right away, This could be a sign of preeclampsia)&nbsp;Hemorrhoids.&nbsp;Tender breasts, which may leak a watery pre-milk called colostrum (kuh-LOSS-struhm).&nbsp;Your belly button may stick out.&nbsp;Trouble sleeping.&nbsp;The baby \"dropping\", or moving lower in your abdomen.&nbsp;Contractions, which can be a sign of real or false labor', 'As you near your due date, your cervix becomes thinner and softer (called effacing). This is a normal, natural process that helps the birth canal (vagina) to open during the birthing process. Your doctor will check your progress with a vaginal exam as you near your due date. Get excited — the final countdown has begun!'),
(4, 'Your developing baby', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `patient_stage_images`
--

CREATE TABLE `patient_stage_images` (
  `id` int(11) NOT NULL,
  `stage_id` int(11) NOT NULL,
  `week_title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_stage_images`
--

INSERT INTO `patient_stage_images` (`id`, `stage_id`, `week_title`, `image`, `description`, `display_order`) VALUES
(1, 4, 'At four to five weeks:', '9f1ce60f6fdce1b489b1bed5b520100a.jpg', 'Your baby\'s brain and spinal cord have begun to form.The heart begins to form.Arm and leg buds appear.Your baby is now an embryo and one-twenty-fifth inch long.', 1),
(2, 4, 'At eight weeks:', '91cc8294d1b2674c9fe4ed92cee21a59.jpg', 'All major organs and external body structures have begun to form.Your baby\'s heart beats with a regular rhythm.The arms and legs grow longer, and fingers and toes have begun to form.The sex organs begin to form.The eyes have moved forward on the face and eyelids have formed.The umbilical cord is clearly visible.At the end of eight weeks, your baby is a fetus and looks more like a human, Your baby is nearly 1 inch long and weighs less than one-eighth ounce.', 2),
(3, 4, 'At 12 weeks:', 'f9dec5d3b95da59df827a5cfb5d4bafa.jpg', 'The nerves and muscles begin to work together, Your baby can make a fist.The external sex organs show if your baby is a boy or girl, A woman who has an ultrasound in the second trimester or later might be able to find out the baby\'s sex.Eyelids close to protect the developing eyes, They will not open again until the 28th week.Head growth has slowed, and your baby is much longer, Now, at about 3 inches long, your baby weighs almost an ounce.', 3),
(4, 4, 'At 16 weeks:', 'b5c5407f2b6de3e99d0351f438954389.jpg', 'Muscle tissue and bone continue to form, creating a more complete skeleton.Skin begins to form,You can nearly see through it.Meconium (mih-KOH-nee-uhm) develops in your baby\'s intestinal tract,This will be your baby\'s first bowel movement.Your baby makes sucking motions with the mouth (sucking reflex).Your baby reaches a length of about 4 to 5 inches and weighs almost 3 ounces.', 4),
(5, 4, 'At 20 weeks:', '309fce2a674998019e76db9ad814f10d.jpg', 'Your baby is more active,You might feel slight fluttering.Your baby is covered by fine, downy hair called lanugo (luh-NOO-goh) and a waxy coating called vernix,&nbsp;This protects the forming skin underneath.Eyebrows, eyelashes, fingernails, and toenails have formed,Your baby can even scratch itself.Your baby can hear and swallow.Now halfway through your pregnancy, your baby is about 6 inches long and weighs about 9 ounces.', 5),
(6, 4, 'At 24 weeks:', '2f5cc1271ec2504213f8649953aa1de7.jpg', 'Bone marrow begins to make blood cells.Taste buds form on your baby\'s tongue.Footprints and fingerprints have formed.Real hair begins to grow on your baby\'s head.The lungs are formed, but do not work.The hand and startle reflex develop.Your baby sleeps and wakes regularly.If your baby is a boy, his testicles begin to move from the abdomen into the scrotum,If your baby is a girl, her uterus and ovaries are in place, and a lifetime supply of eggs have formed in the ovaries.Your baby stores fat and has gained quite a bit of weight,Now at about 12 inches long, your baby weighs about 1½ pounds.', 6),
(7, 4, 'At 32 weeks:', 'e7910c74de53c9cd745cdbb95cf9ea58.jpg', 'Your baby\'s bones are fully formed, but still soft.Your baby\'s kicks and jabs are forceful.The eyes can open and close and sense changes in light.Lungs are not fully formed, but practice \"breathing\" movements occur.Your baby\'s body begins to store vital minerals, such as iron and calcium.Lanugo begins to fall off.Your baby is gaining weight quickly, about one-half pound a week Now, your baby is about 15 to 17 inches long and weighs about 4 to 4½ pounds.', 7),
(8, 4, 'At 36 weeks:', '2d64a90df161aa654c25baa1a1365f14.jpg', 'The protective waxy coating called vernix gets thicker.Body fat increases. Your baby is getting bigger and bigger and has less space to move around, Movements are less forceful, but you will feel stretches and wiggles.Your baby is about 16 to 19 inches long and weighs about 6 to 6½ pounds.', 8),
(9, 4, 'Weeks 37–40', '79cc59abdb16cc0294af488bbf352413.jpg', 'At 39 weeks, your baby is considered full-term, Your baby\'s organs are ready to function on their own.As you near your due date, your baby may turn into a head-down position for birth, Most babies \"present\" head down.At birth, your baby may weigh somewhere between 6 pounds 2 ounces and 9 pounds 2 ounces and be 19 to 21 inches long, Most full-term babies fall within these ranges, But healthy babies come in many different sizes.', 9);

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `cname` varchar(200) NOT NULL,
  `pname` varchar(200) NOT NULL,
  `pimage` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `pdf` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `slider_logo`
--

CREATE TABLE `slider_logo` (
  `id` int(11) NOT NULL,
  `logo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solution`
--

CREATE TABLE `solution` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `cname` text NOT NULL,
  `name_id` varchar(255) NOT NULL,
  `first_title` text NOT NULL,
  `first_paragraph` text NOT NULL,
  `first_image` text NOT NULL,
  `center_title` text NOT NULL,
  `center_paragraph` text NOT NULL,
  `second_title` text NOT NULL,
  `second_paragraph` text NOT NULL,
  `second_image` text NOT NULL,
  `third_title` text NOT NULL,
  `third_paragraph` text NOT NULL,
  `third_image` text NOT NULL,
  `four_title` text NOT NULL,
  `four_paragraph` text NOT NULL,
  `four_image` text NOT NULL,
  `title` varchar(225) NOT NULL,
  `keyworld` varchar(225) NOT NULL,
  `description` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `position` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_gallery`
--

CREATE TABLE `video_gallery` (
  `id` int(11) NOT NULL,
  `video_title` varchar(255) DEFAULT NULL,
  `video_url` text DEFAULT NULL,
  `side_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_gallery`
--

INSERT INTO `video_gallery` (`id`, `video_title`, `video_url`, `side_image`) VALUES
(1, '', 'https://youtu.be/qcaSqWZmuac?si=4dTxOIk-3jU8R_9q', 'cxz.jpg'),
(2, '', 'https://youtu.be/Q10gzEW9YTQ?si=8lKfwr_m7T5tJ9f4', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `why_parul_hospital`
--

CREATE TABLE `why_parul_hospital` (
  `id` int(11) NOT NULL,
  `section_title` varchar(255) DEFAULT NULL,
  `section_description` text DEFAULT NULL,
  `point_1` varchar(255) DEFAULT NULL,
  `point_2` varchar(255) DEFAULT NULL,
  `point_3` varchar(255) DEFAULT NULL,
  `point_4` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_parul_hospital`
--

INSERT INTO `why_parul_hospital` (`id`, `section_title`, `section_description`, `point_1`, `point_2`, `point_3`, `point_4`) VALUES
(1, 'Getting good care before, during, and after your pregnancy is very important.', 'In Parul Hospital each and every patient get personal attention from Dr. Parul Sharda and Dr. Pratish Sharda. From beginning till the end patient are in constant contact with them. This makes the treatment more transport and effective with less anywish to the patient. This also makes the doctors answerable to the patient.', 'Ethical and transparent work.', 'Mental satisfaction.', 'Result oriented work.', 'Support throughout the journey.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_our_mission`
--
ALTER TABLE `about_our_mission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_our_vision`
--
ALTER TABLE `about_our_vision`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_video_gallery`
--
ALTER TABLE `about_video_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_degrees`
--
ALTER TABLE `doctor_degrees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `fertility_center`
--
ALTER TABLE `fertility_center`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fertility_center_services`
--
ALTER TABLE `fertility_center_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `for_patient`
--
ALTER TABLE `for_patient`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_about`
--
ALTER TABLE `home_about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_banner`
--
ALTER TABLE `home_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_info_section_one`
--
ALTER TABLE `home_info_section_one`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_info_section_three`
--
ALTER TABLE `home_info_section_three`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_info_section_two`
--
ALTER TABLE `home_info_section_two`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_patient_guide`
--
ALTER TABLE `home_patient_guide`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `infrastructure`
--
ALTER TABLE `infrastructure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ivf_treatment`
--
ALTER TABLE `ivf_treatment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metatag`
--
ALTER TABLE `metatag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opening_hours`
--
ALTER TABLE `opening_hours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_services`
--
ALTER TABLE `our_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_service_title`
--
ALTER TABLE `our_service_title`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient_stages`
--
ALTER TABLE `patient_stages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient_stage_images`
--
ALTER TABLE `patient_stage_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider_logo`
--
ALTER TABLE `slider_logo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solution`
--
ALTER TABLE `solution`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_gallery`
--
ALTER TABLE `video_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `why_parul_hospital`
--
ALTER TABLE `why_parul_hospital`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_our_mission`
--
ALTER TABLE `about_our_mission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_our_vision`
--
ALTER TABLE `about_our_vision`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_video_gallery`
--
ALTER TABLE `about_video_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctor_degrees`
--
ALTER TABLE `doctor_degrees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `fertility_center`
--
ALTER TABLE `fertility_center`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fertility_center_services`
--
ALTER TABLE `fertility_center_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `for_patient`
--
ALTER TABLE `for_patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home_about`
--
ALTER TABLE `home_about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_banner`
--
ALTER TABLE `home_banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_info_section_one`
--
ALTER TABLE `home_info_section_one`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_info_section_three`
--
ALTER TABLE `home_info_section_three`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_info_section_two`
--
ALTER TABLE `home_info_section_two`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_patient_guide`
--
ALTER TABLE `home_patient_guide`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `infrastructure`
--
ALTER TABLE `infrastructure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ivf_treatment`
--
ALTER TABLE `ivf_treatment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `metatag`
--
ALTER TABLE `metatag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `opening_hours`
--
ALTER TABLE `opening_hours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `our_services`
--
ALTER TABLE `our_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `our_service_title`
--
ALTER TABLE `our_service_title`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patient_stages`
--
ALTER TABLE `patient_stages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patient_stage_images`
--
ALTER TABLE `patient_stage_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `slider_logo`
--
ALTER TABLE `slider_logo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solution`
--
ALTER TABLE `solution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_gallery`
--
ALTER TABLE `video_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `why_parul_hospital`
--
ALTER TABLE `why_parul_hospital`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctor_degrees`
--
ALTER TABLE `doctor_degrees`
  ADD CONSTRAINT `doctor_degrees_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
