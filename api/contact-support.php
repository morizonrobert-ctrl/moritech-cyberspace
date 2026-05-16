<?php
// Moritech Cyberspace - Contact Form Submission API
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Name, email, and message are required']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO contact_inquiries (name, email, phone, message, submitted_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$name, $email, $phone, $message]);
    
    // Update daily stats
    $today = date('Y-m-d');
    $checkStmt = $pdo->prepare("SELECT id FROM daily_stats WHERE stat_date = ?");
    $checkStmt->execute([$today]);
    
    if ($checkStmt->fetch()) {
        $pdo->prepare("UPDATE daily_stats SET contact_inquiries = contact_inquiries + 1 WHERE stat_date = ?")->execute([$today]);
    } else {
        $pdo->prepare("INSERT INTO daily_stats (stat_date, contact_inquiries) VALUES (?, 1)")->execute([$today]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Thank you for your message! We will get back to you shortly.']);
    
} catch (PDOException $e) {
    error_log("Contact form submission failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Submission failed. Please try again.']);
}
?>