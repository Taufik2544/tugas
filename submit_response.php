<?php
header('Content-Type: application/json');
require_once 'config.php';

// Only allow POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

$response = isset($_POST['response']) ? trim($_POST['response']) : '';

if ($response === 'ACCEPTED') {
    // Save to database
    $timeNow = date('Y-m-d H:i:s');
    
    $success1 = set_setting('proposal_response', 'ACCEPTED');
    $success2 = set_setting('proposal_response_time', $timeNow);
    
    if ($success1 && $success2) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Response saved successfully!',
            'time' => $timeNow
        ]);
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save to database.']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid response value.']);
    exit;
}
?>
