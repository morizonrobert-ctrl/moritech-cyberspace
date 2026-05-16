<?php
// Moritech Cyberspace - Visitor Logging API
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$page = $input['page'] ?? 'unknown';
$firebase_uid = $input['firebase_uid'] ?? 'guest';
$referrer = $input['referrer'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

try {
    // Insert into visitor_logs
    $stmt = $pdo->prepare("
        INSERT INTO visitor_logs (page_visited, ip_address, user_agent, firebase_uid, referrer, visited_at) 
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$page, $ip, $user_agent, $firebase_uid, $referrer]);
    
    // Update daily stats
    $today = date('Y-m-d');
    $checkStmt = $pdo->prepare("SELECT id FROM daily_stats WHERE stat_date = ?");
    $checkStmt->execute([$today]);
    
    if ($checkStmt->fetch()) {
        // Update existing
        $pdo->prepare("
            UPDATE daily_stats 
            SET total_visitors = total_visitors + 1,
                unique_visitors = (SELECT COUNT(DISTINCT ip_address) FROM visitor_logs WHERE DATE(visited_at) = ?)
            WHERE stat_date = ?
        ")->execute([$today, $today]);
    } else {
        // Insert new
        $pdo->prepare("
            INSERT INTO daily_stats (stat_date, total_visitors, unique_visitors) 
            VALUES (?, 1, 1)
        ")->execute([$today]);
    }
    
    echo json_encode(['success' => true]);
    
} catch (PDOException $e) {
    error_log("Visitor log failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>