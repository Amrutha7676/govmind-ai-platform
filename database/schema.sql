-- MySQL schema for GovMind AI - Autonomous Government Opportunity Intelligence Platform
-- Target: MySQL 8.x

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `applications`;
DROP TABLE IF EXISTS `recommendations`;
DROP TABLE IF EXISTS `government_schemes`;
DROP TABLE IF EXISTS `citizen_profiles`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users Table
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Citizen Profiles Table
CREATE TABLE `citizen_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `age` INT DEFAULT NULL,
    `state` VARCHAR(100) DEFAULT NULL,
    `category` VARCHAR(50) DEFAULT NULL, -- e.g., General, OBC, SC, ST
    `annual_income` DECIMAL(15,2) DEFAULT NULL,
    `occupation` VARCHAR(100) DEFAULT NULL, -- e.g., Student, Farmer, Entrepreneur, Unemployed, Senior Citizen
    `gender` VARCHAR(20) DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Government Schemes Table
CREATE TABLE `government_schemes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `category` VARCHAR(100) NOT NULL, -- Student, Farmer, Job Seeker, Women Entrepreneur, Senior Citizen, Business Owner
    `benefit_details` TEXT NOT NULL,
    `link` VARCHAR(500) NOT NULL,
    `min_age` INT DEFAULT NULL,
    `max_age` INT DEFAULT NULL,
    `max_income` DECIMAL(15,2) DEFAULT NULL,
    `eligible_occupations` VARCHAR(255) DEFAULT NULL, -- Comma-separated (e.g., "Student", "Farmer")
    `eligible_genders` VARCHAR(50) DEFAULT 'All', -- All, Female, Male
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Recommendations Table
CREATE TABLE `recommendations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `scheme_id` INT NOT NULL,
    `match_score` INT NOT NULL, -- Match percentage (0-100)
    `match_rationale` TEXT DEFAULT NULL,
    `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_recommendation_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_recommendation_scheme` FOREIGN KEY (`scheme_id`) REFERENCES `government_schemes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Applications Table
CREATE TABLE `applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `scheme_id` INT NOT NULL,
    `status` VARCHAR(50) DEFAULT 'Draft', -- Draft, Applied, In Progress, Approved, Rejected
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_application_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_application_scheme` FOREIGN KEY (`scheme_id`) REFERENCES `government_schemes` (`id`) ON DELETE CASCADE,
    UNIQUE KEY `user_scheme_unique` (`user_id`, `scheme_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes for performance optimization
CREATE INDEX `idx_schemes_category` ON `government_schemes` (`category`);
CREATE INDEX `idx_profiles_user` ON `citizen_profiles` (`user_id`);
CREATE INDEX `idx_recommendations_user` ON `recommendations` (`user_id`);
CREATE INDEX `idx_applications_user` ON `applications` (`user_id`);

-- Seed Data for Government Schemes (Hackathon Targets)
INSERT INTO `government_schemes` 
(`title`, `description`, `category`, `benefit_details`, `link`, `min_age`, `max_age`, `max_income`, `eligible_occupations`, `eligible_genders`)
VALUES
-- 1. Students
(
    'Prime Minister Scholarship Scheme (PMSS)',
    'Financial scholarship to support professional and technical degree education (BE, B.Tech, BDS, MBBS, B.Ed, BBA, BCA, etc.) for children of ex-servicemen.',
    'Student',
    'Scholarship of ₹3,000 per month for girls and ₹2,500 per month for boys.',
    'https://www.desw.gov.in/scholarship',
    17, 25, 600000.00,
    'Student',
    'All'
),
(
    'National Means Cum Merit Scholarship',
    'Financial assistance to meritorious students of economically weaker sections to arrest their drop-out at class VIII and encourage them to continue studies.',
    'Student',
    'Scholarship of ₹12,000 per annum (₹1,000 per month) from Class IX to XII.',
    'https://www.education.gov.in',
    12, 16, 350000.00,
    'Student',
    'All'
),

-- 2. Farmers
(
    'PM-KISAN (Pradhan Mantri Kisan Samman Nidhi)',
    'An initiative by the government of India that provides assured minimum income support of ₹6,000 per year to all landholding farmer families.',
    'Farmer',
    'Direct benefit transfer of ₹6,000 per year paid in three equal installments of ₹2,000.',
    'https://pmkisan.gov.in',
    18, 100, 9999999.00,
    'Farmer',
    'All'
),
(
    'PM Fasal Bima Yojana (PMFBY)',
    'Crop insurance scheme that provides financial support to farmers suffering crop loss/damage arising out of natural calamities.',
    'Farmer',
    'Complete insurance cover against crop failure with extremely low premium rates (1.5% to 2% for farmers).',
    'https://pmfby.gov.in',
    18, 100, 9999999.00,
    'Farmer',
    'All'
),

-- 3. Job Seekers
(
    'Pradhan Mantri Kaushal Vikas Yojana (PMKVY)',
    'Skill certification scheme aiming to enable a large number of Indian youth to take up industry-relevant skill training.',
    'Job Seeker',
    'Free skill training, assessment, and certification with placement assistance and a reward of ₹8,000.',
    'https://www.pmkvyofficial.org',
    15, 45, 9999999.00,
    'Unemployed,Job Seeker',
    'All'
),

-- 4. Women Entrepreneurs
(
    'Stand-Up India Scheme',
    'Promotes entrepreneurship among women and SC/ST communities by providing loans for starting greenfield enterprises.',
    'Women Entrepreneur',
    'Bank loans between ₹10 lakh and ₹1 crore covering up to 75% of the project cost.',
    'https://www.standupmitra.in',
    18, 70, 9999999.00,
    'Entrepreneur,Business Owner',
    'Female'
),
(
    'Mudra Loan Yojana for Women (Mahila Udyami Scheme)',
    'Financial backing for women entrepreneurs setting up small businesses, beauty parlors, tailoring units, or micro-enterprises.',
    'Women Entrepreneur',
    'Collateral-free business loans up to ₹10 Lakh with discounted interest rates.',
    'https://www.mudra.org.in',
    18, 65, 9999999.00,
    'Entrepreneur,Business Owner',
    'Female'
),

-- 5. Senior Citizens
(
    'Pradhan Mantri Vaya Vandana Yojana (PMVVY)',
    'Pension scheme for senior citizens offering an assured rate of return and monthly/quarterly/annual pension payout options.',
    'Senior Citizen',
    'Assured interest rate return of 7.4% per annum, acting as a social security net.',
    'https://www.licindia.in',
    60, 120, 9999999.00,
    'Senior Citizen',
    'All'
),

-- 6. Small Business Owners
(
    'PM Mudra Yojana (PMMY)',
    'Provides loans up to ₹10 Lakh to non-corporate, non-farm small/micro enterprises divided into Shishu, Kishor, and Tarun categories.',
    'Business Owner',
    'Loans up to ₹50,000 (Shishu), up to ₹5 Lakh (Kishor), and up to ₹10 Lakh (Tarun) without collateral.',
    'https://www.mudra.org.in',
    18, 65, 9999999.00,
    'Entrepreneur,Business Owner',
    'All'
);

-- Seed a default test user (password: test1234, pre-hashed using password_hash() in PHP)
-- Hash for 'test1234' = '$2y$10$wK1rS2t9k8F71Vz.B2U19e.X1h6dGvO.J3X8LhT2EreF7p1sWzQGu'
INSERT INTO `users` (`id`, `email`, `password`) VALUES
(1, 'citizen@govmind.ai', '$2y$10$wK1rS2t9k8F71Vz.B2U19e.X1h6dGvO.J3X8LhT2EreF7p1sWzQGu');

-- Seed a blank starting profile for the test user
INSERT INTO `citizen_profiles` (`user_id`, `age`, `state`, `category`, `annual_income`, `occupation`, `gender`) VALUES
(1, 21, 'Maharashtra', 'General', 180000.00, 'Student', 'Female');
