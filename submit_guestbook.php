<?php
header('Content-Type: application/json');
require_once 'config.php';

// Only allow POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation
if (empty($name) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'Nama dan pesan wajib diisi.']);
    exit;
}

if (mb_strlen($name) > 50) {
    echo json_encode(['status' => 'error', 'message' => 'Nama terlalu panjang (maksimal 50 karakter).']);
    exit;
}

if (mb_strlen($message) > 500) {
    echo json_encode(['status' => 'error', 'message' => 'Pesan terlalu panjang (maksimal 500 karakter).']);
    exit;
}

// Security: Sanitizing tag inputs just in case, but primary XSS protection is on display.
// We keep it raw but safe for SQL using PDO prepared statements.
try {
    $timeNow = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("INSERT INTO `guestbook` (`name`, `message`, `created_at`) VALUES (?, ?, ?)");
    $stmt->execute([$name, $message, $timeNow]);
    
    // Format timestamp nicely for JS response
    $formatted_date = date('d M Y, H:i', strtotime($timeNow));
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Pesan berhasil ditambahkan!',
        'data' => [
            'name' => $name,
            'message' => $message,
            'created_at' => $formatted_date
        ]
    ]);
    exit;

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan pesan ke database.']);
    exit;
}
?>
