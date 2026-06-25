CREATE DATABASE IF NOT EXISTS `romance_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `romance_db`;

-- Users table for admin authentication
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Gallery table for memories slider
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Guestbook table for visitors' comments
CREATE TABLE IF NOT EXISTS `guestbook` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Love messages table for configurations and proposal responses
CREATE TABLE IF NOT EXISTS `love_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `msg_key` VARCHAR(50) NOT NULL UNIQUE,
  `msg_value` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default configurations
INSERT INTO `love_messages` (`msg_key`, `msg_value`) VALUES
('target_name', 'Dia ❤️'),
('target_photo', 'assets/images/default-avatar.svg'),
('countdown_date', '2025-01-01 00:00:00'),
('love_letter', 'Aku sudah lama menyimpan perasaan ini. Kehadiranmu membuat hariku lebih berwarna. Aku tidak tahu bagaimana jawabanmu nanti, tetapi aku ingin jujur bahwa aku menyukaimu dan ingin mengenalmu lebih dekat. Kehadiranmu membawa kehangatan yang tak pernah kurasakan sebelumnya. Setiap kali bersamamu, waktu rasanya berjalan begitu cepat. Semoga surat kecil ini bisa mewakili sebagian kecil dari rasa sayangku kepadamu... ❤️'),
('bg_music', 'assets/music/default-romance.mp3'),
('proposal_response', 'PENDING'),
('proposal_response_time', NULL)
ON DUPLICATE KEY UPDATE `msg_key`=`msg_key`;

-- Insert default admin user: username=admin, password=admin123
-- Hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `users` (`username`, `password`) VALUES
('admin', '$2y$10$tZbe/M5mJ6Hn.oD.k0sV7O8f7V6rP8uY9s8w8uPj5Wk7D7g1tV/vG')
ON DUPLICATE KEY UPDATE `username`=`username`;
