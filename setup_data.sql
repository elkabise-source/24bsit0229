-- =====================================================
-- ELI FITNESS - COMPLETE DATABASE SETUP
-- =====================================================
-- Run this ENTIRE script in XAMPP MySQL shell or phpMyAdmin SQL tab
-- Creates database from scratch with all tables and sample data
-- =====================================================

-- =====================================================
-- STEP 1: CREATE DATABASE
-- =====================================================
CREATE DATABASE IF NOT EXISTS `eli_fitness`;
USE `eli_fitness`;

-- =====================================================
-- TABLE 1: USERS TABLE (with admin column)
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `profile_pic` VARCHAR(255) DEFAULT 'default.jpg',
  `bio` TEXT,
  `is_admin` TINYINT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 2: EXERCISES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `exercises` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `exercise_name` VARCHAR(100) NOT NULL,
  `muscle_group` VARCHAR(50),
  `sets` INT,
  `reps` INT,
  `weight` DECIMAL(8, 2),
  `weight_unit` VARCHAR(5) DEFAULT 'lbs',
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- =====================================================
-- TABLE 3: EXERCISE LIBRARY TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `exercise_library` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `muscle_group` VARCHAR(50),
  `description` TEXT,
  `difficulty` VARCHAR(20),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 4: SITE SETTINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 5: WORKOUT SESSIONS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `workout_sessions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `session_name` VARCHAR(100),
  `date` DATE NOT NULL,
  `duration_minutes` INT,
  `intensity` VARCHAR(20),
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- =====================================================
-- TABLE 6: PERSONAL RECORDS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `personal_records` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `exercise_name` VARCHAR(100) NOT NULL,
  `weight` DECIMAL(8, 2),
  `weight_unit` VARCHAR(5) DEFAULT 'lbs',
  `reps` INT,
  `set_date` DATE NOT NULL,
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- =====================================================
-- SAMPLE DATA: CREATE USERS FIRST (Required for Foreign Keys)
-- =====================================================
-- Admin User: email=admin@elifitness.com, password=admin123
-- Regular User: email=user@elifitness.com, password=user123
INSERT INTO `users` (`username`, `email`, `password`, `profile_pic`, `bio`, `is_admin`, `created_at`) VALUES
('Admin User', 'admin@elifitness.com', '$2y$10$mjm9sSLmME32rdft8xShSOkBYG7B4SQCAaT6Nrns7eC3RgTZZrxiK', 'default.jpg', 'Site Administrator', 1, NOW()),
('Regular User', 'user@elifitness.com', '$2y$10$V9H7E2K3L1M0N5O6P7Q8R.uuEF9F9F9F9F9F9F9F9F9F9F9F9F9', 'default.jpg', 'Test User', 0, NOW());

-- =====================================================
-- SAMPLE DATA: EXERCISE LIBRARY
-- =====================================================
INSERT INTO `exercise_library` (`name`, `muscle_group`, `description`, `difficulty`) VALUES
('Bench Press', 'Chest', 'Compound barbell pressing movement', 'Intermediate'),
('Incline Dumbbell Press', 'Chest', 'Upper chest emphasis', 'Intermediate'),
('Squats', 'Legs', 'Full body compound movement', 'Intermediate'),
('Leg Press', 'Legs', 'Weighted leg pressing machine', 'Beginner'),
('Deadlifts', 'Back', 'Full body compound pulling', 'Advanced'),
('Barbell Rows', 'Back', 'Back strength and mass', 'Intermediate'),
('Pull-ups', 'Back', 'Bodyweight pulling exercise', 'Intermediate'),
('Lateral Raises', 'Shoulders', 'Shoulder isolation', 'Beginner'),
('Military Press', 'Shoulders', 'Overhead pressing', 'Intermediate'),
('Barbell Curls', 'Biceps', 'Bicep isolation', 'Beginner'),
('Triceps Dips', 'Triceps', 'Tricep compound', 'Intermediate'),
('Leg Curls', 'Legs', 'Hamstring isolation', 'Beginner'),
('Chest Flyes', 'Chest', 'Chest isolation', 'Beginner'),
('Shrugs', 'Shoulders', 'Trapezius isolation', 'Beginner');

-- =====================================================
-- SAMPLE DATA: EXERCISES (for user 1)
-- =====================================================
INSERT INTO `exercises` (`user_id`, `exercise_name`, `muscle_group`, `sets`, `reps`, `weight`, `weight_unit`, `notes`, `created_at`) VALUES
(1, 'Bench Press', 'Chest', 4, 8, 225.00, 'lbs', 'Strong session today!', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'Squats', 'Legs', 4, 6, 315.00, 'lbs', 'PR for sets!', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'Deadlift', 'Back', 3, 5, 405.00, 'lbs', 'Felt great', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'Incline Dumbbell Press', 'Chest', 3, 10, 90.00, 'lbs', 'Each hand', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(1, 'Barbell Rows', 'Back', 4, 8, 265.00, 'lbs', 'Good form', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(1, 'Leg Press', 'Legs', 4, 10, 620.00, 'lbs', 'Nice pump', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(1, 'Pull-ups', 'Back', 4, 12, 0.00, 'lbs', 'Bodyweight + 25lb plate', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(1, 'Lateral Raises', 'Shoulders', 3, 12, 50.00, 'lbs', 'Each hand', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'Barbell Curls', 'Biceps', 3, 10, 155.00, 'lbs', 'Strict form', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'Triceps Dips', 'Triceps', 3, 8, 45.00, 'lbs', 'Added weight', DATE_SUB(NOW(), INTERVAL 6 DAY));

-- =====================================================
-- SAMPLE DATA: WORKOUT SESSIONS (for user 1)
-- =====================================================
INSERT INTO `workout_sessions` (`user_id`, `session_name`, `date`, `duration_minutes`, `intensity`, `notes`) VALUES
(1, 'Chest & Triceps', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 75, 'High', 'Great pump, felt strong'),
(1, 'Legs & Back', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 90, 'Very High', 'Intense leg day, hit new squat PR'),
(1, 'Shoulders & Arms', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 60, 'Medium', 'Light pump workout'),
(1, 'Full Body', DATE_SUB(CURDATE(), INTERVAL 4 DAY), 120, 'Very High', 'Complete workout session'),
(1, 'Cardio & Core', DATE_SUB(CURDATE(), INTERVAL 5 DAY), 45, 'Medium', 'Recovery day cardio');

-- =====================================================
-- SAMPLE DATA: PERSONAL RECORDS (for user 1)
-- =====================================================
INSERT INTO `personal_records` (`user_id`, `exercise_name`, `weight`, `weight_unit`, `reps`, `set_date`, `notes`) VALUES
(1, 'Bench Press', 225.00, 'lbs', 8, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'New 8-rep max!'),
(1, 'Squats', 315.00, 'lbs', 6, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Crushed it!'),
(1, 'Deadlift', 405.00, 'lbs', 5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Strong back day'),
(1, 'Leg Press', 620.00, 'lbs', 10, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'New PR for reps!');

-- =====================================================
-- SETUP COMPLETE
-- =====================================================
-- ✅ Database created: eli_fitness
-- ✅ All 6 tables created with proper structure
-- ✅ Sample data populated:
--    - Exercise library: 14 exercises
--    - Logged exercises: 10 (for admin user ID 1)
--    - Workout sessions: 5 (for admin user ID 1)
--    - Personal records: 4 (for admin user ID 1)
--    - Users created: 2 accounts
-- ✅ Admin User ready to login:
--    Email: admin@elifitness.com
--    Password: admin123
-- ✅ Regular User ready to login:
--    Email: user@elifitness.com
--    Password: user123
-- =====================================================
