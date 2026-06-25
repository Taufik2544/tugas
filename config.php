<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'romance_db');

try {
    // Connect to MySQL (without DB name first, to allow auto-creation check if we want, or connect directly to DB_NAME)
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    // Create database if not exists and select it
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    // Initialize tables if they don't exist
    // users
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `username` VARCHAR(50) NOT NULL UNIQUE,
      `password` VARCHAR(255) NOT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // gallery
    $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `image_path` VARCHAR(255) NOT NULL,
      `caption` VARCHAR(255) NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // guestbook
    $pdo->exec("CREATE TABLE IF NOT EXISTS `guestbook` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(100) NOT NULL,
      `message` TEXT NOT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // love_messages
    $pdo->exec("CREATE TABLE IF NOT EXISTS `love_messages` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `msg_key` VARCHAR(50) NOT NULL UNIQUE,
      `msg_value` TEXT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Seed defaults in love_messages if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `love_messages`");
    if ($stmt->fetchColumn() == 0) {
        $defaults = [
            'target_name' => 'Dia ❤️',
            'target_photo' => 'assets/images/default-avatar.svg',
            'countdown_date' => '2025-01-01 00:00:00',
            'love_letter' => 'Aku sudah lama menyimpan perasaan ini. Kehadiranmu membuat hariku lebih berwarna. Aku tidak tahu bagaimana jawabanmu nanti, tetapi aku ingin jujur bahwa aku menyukaimu dan ingin mengenalmu lebih dekat. Kehadiranmu membawa kehangatan yang tak pernah kurasakan sebelumnya. Setiap kali bersamamu, waktu rasanya berjalan begitu cepat. Semoga surat kecil ini bisa mewakili sebagian kecil dari rasa sayangku kepadamu... ❤️',
            'bg_music' => 'assets/music/default-romance.mp3',
            'proposal_response' => 'PENDING',
            'proposal_response_time' => null
        ];
        $insert = $pdo->prepare("INSERT INTO `love_messages` (`msg_key`, `msg_value`) VALUES (?, ?)");
        foreach ($defaults as $key => $val) {
            $insert->execute([$key, $val]);
        }
    }

    // Seed default admin in users if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `users`");
    if ($stmt->fetchColumn() == 0) {
        // default username: admin, password: admin123
        $defaultPasswordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $insertUser = $pdo->prepare("INSERT INTO `users` (`username`, `password`) VALUES (?, ?)");
        $insertUser->execute(['admin', $defaultPasswordHash]);
    }

} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}

/**
 * Sanitize output to prevent XSS.
 */
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Retrieve setting value by key.
 */
function get_setting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT `msg_value` FROM `love_messages` WHERE `msg_key` = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['msg_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

/**
 * Save/Update setting value by key.
 */
function set_setting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO `love_messages` (`msg_key`, `msg_value`) VALUES (?, ?) 
                               ON DUPLICATE KEY UPDATE `msg_value` = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (PDOException $e) {
        return false;
    }
}
?>
