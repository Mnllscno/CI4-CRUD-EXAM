-- ============================================================
--  MNL Portal — Complete Database Export
--  Same structure as adminpanel, clean data only (4 accounts)
--
--  HOW TO IMPORT:
--  1. Open phpMyAdmin
--  2. Click "New" in left sidebar
--  3. Database name: mnl_portal
--  4. Collation: utf8mb4_general_ci → click Create
--  5. Click mnl_portal in sidebar
--  6. Click Import tab → Choose File → select this file
--  7. Click Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `mnl_portal` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mnl_portal`;

DROP DATABASE IF EXISTS `adminpanel`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";

-- ------------------------------------------------------------
--  Table: migrations
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id`        BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `version`   VARCHAR(255)        NOT NULL,
  `class`     VARCHAR(255)        NOT NULL,
  `group`     VARCHAR(255)        NOT NULL,
  `namespace` VARCHAR(255)        NOT NULL,
  `time`      INT(11)             NOT NULL,
  `batch`     INT(11) UNSIGNED    NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `migrations` (`version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
('2024-01-01-000001', 'App\\Database\\Migrations\\CreateRolesTable',       'default', 'App', UNIX_TIMESTAMP(), 1),
('2025-06-15-113925', 'App\\Database\\Migrations\\Session',                'default', 'App', UNIX_TIMESTAMP(), 1),
('2025-06-15-114014', 'App\\Database\\Migrations\\UserManagement',         'default', 'App', UNIX_TIMESTAMP(), 1),
('2025-06-15-114015', 'App\\Database\\Migrations\\AddRoleIdToUsers',       'default', 'App', UNIX_TIMESTAMP(), 1),
('2026-02-24-000001', 'App\\Database\\Migrations\\CreateStudentsTable',    'default', 'App', UNIX_TIMESTAMP(), 1),
('2026-02-25-000001', 'App\\Database\\Migrations\\AddUpdatedAtToStudents', 'default', 'App', UNIX_TIMESTAMP(), 1);

-- ------------------------------------------------------------
--  Table: roles
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id`          INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(50)      NOT NULL,
  `label`       VARCHAR(100)     NOT NULL,
  `description` TEXT             NULL,
  `created_at`  DATETIME         NULL,
  `updated_at`  DATETIME         NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` (`id`, `name`, `label`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin',       'Administrator',          'Full access to all modules including role management and user assignment.', NOW(), NOW()),
(2, 'teacher',     'Teacher',                'Access to dashboard, student profiles, and items module.',                  NOW(), NOW()),
(3, 'student',     'Student',                'Restricted access to own student dashboard and personal profile only.',     NOW(), NOW()),
(4, 'coordinator', 'Department Coordinator', 'Access to everything Teacher can, plus coordinator reports.',               NOW(), NOW());

-- ------------------------------------------------------------
--  Table: sessions
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id`         VARCHAR(128) NOT NULL,
  `ip_address` VARCHAR(45)  NOT NULL,
  `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `data`       BLOB         NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
--  Table: user_menu_category
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_menu_category`;
CREATE TABLE `user_menu_category` (
  `id`            INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_category` VARCHAR(255)     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_menu_category` (`id`, `menu_category`) VALUES
(1, 'Common Page'),
(2, 'Settings');

-- ------------------------------------------------------------
--  Table: user_menu
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_menu`;
CREATE TABLE `user_menu` (
  `id`            INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_category` INT(11) UNSIGNED NOT NULL,
  `title`         VARCHAR(255)     NOT NULL,
  `url`           VARCHAR(255)     NOT NULL,
  `icon`          TEXT             NOT NULL,
  `parent`        TINYINT(1)       NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_menu` (`id`, `menu_category`, `title`, `url`, `icon`, `parent`) VALUES
(1, 1, 'Dashboard',       'dashboard',       'home',    0),
(2, 2, 'Users',           'users',           'user',    0),
(3, 2, 'Menu Management', 'menu-management', 'command', 0);

-- ------------------------------------------------------------
--  Table: user_submenu
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_submenu`;
CREATE TABLE `user_submenu` (
  `id`    INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu`  INT(11) UNSIGNED NOT NULL,
  `title` VARCHAR(255)     NOT NULL,
  `url`   VARCHAR(255)     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
--  Table: user_role
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_role`;
CREATE TABLE `user_role` (
  `id`        INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(255)     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_role` (`id`, `role_name`) VALUES (1, 'Developer');

-- ------------------------------------------------------------
--  Table: users
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`            INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname`      VARCHAR(255)     NOT NULL,
  `username`      VARCHAR(255)     NOT NULL,
  `password`      VARCHAR(255)     NOT NULL,
  `role`          INT(5)  UNSIGNED NOT NULL,
  `role_id`       INT(10) UNSIGNED NULL DEFAULT NULL,
  `student_id`    VARCHAR(50)      NULL DEFAULT NULL,
  `course`        VARCHAR(100)     NULL DEFAULT NULL,
  `year_level`    VARCHAR(20)      NULL DEFAULT NULL,
  `section`       VARCHAR(50)      NULL DEFAULT NULL,
  `profile_image` VARCHAR(255)     NULL DEFAULT NULL,
  `created_at`    DATETIME         NOT NULL,
  `updated_at`    DATETIME         NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- All passwords: Password1
INSERT INTO `users` (`fullname`, `username`, `password`, `role`, `role_id`, `created_at`, `updated_at`) VALUES
('Admin User',           'admin@school.edu',       '$2y$10$ZMHtyGqtric/uL/39HQBB.qYZHtJDk68Lk7yH3hWuYU424iDhaqEe', 1, 1, NOW(), NOW()),
('Teacher Cruz',         'teacher@school.edu',     '$2y$10$ZMHtyGqtric/uL/39HQBB.qYZHtJDk68Lk7yH3hWuYU424iDhaqEe', 1, 2, NOW(), NOW()),
('Student Reyes',        'student@school.edu',     '$2y$10$ZMHtyGqtric/uL/39HQBB.qYZHtJDk68Lk7yH3hWuYU424iDhaqEe', 1, 3, NOW(), NOW()),
('Coordinator Bautista', 'coordinator@school.edu', '$2y$10$ZMHtyGqtric/uL/39HQBB.qYZHtJDk68Lk7yH3hWuYU424iDhaqEe', 1, 4, NOW(), NOW());

-- ------------------------------------------------------------
--  Table: user_access
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_access`;
CREATE TABLE `user_access` (
  `id`               INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id`          INT(11) UNSIGNED NOT NULL,
  `menu_category_id` INT(11) UNSIGNED NOT NULL,
  `menu_id`          INT(11) UNSIGNED NOT NULL,
  `submenu_id`       INT(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_access` (`role_id`, `menu_category_id`, `menu_id`, `submenu_id`) VALUES
(1, 1, 0, 0),
(1, 0, 1, 0),
(1, 2, 0, 0),
(1, 0, 2, 0),
(1, 0, 3, 0);

-- ------------------------------------------------------------
--  Table: students
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)     NOT NULL,
  `email`      VARCHAR(100)     NOT NULL,
  `course`     VARCHAR(50)      NOT NULL,
  `created_at` DATETIME         NULL,
  `updated_at` DATETIME         NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
