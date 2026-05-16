<?php
// Moritech Cyberspace - WhatsApp Click Logging API
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$service_id = $input['service_id'] ?? null;
$service_name = $input['service_name'] ?? 'Unknown';
$user_message = $input['user_message'] ?? '';
$firebase_uid = $input['firebase_uid'] ?? 'guest';
$page = $input['page'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

try {
    // Insert into whatsapp_clicks
    $stmt = $pdo->prepare("
        INSERT INTO whatsapp_clicks (service_id, service_name, user_message, ip_address, user_agent, firebase_uid, page, clicked_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$service_id, $service_name, $user_message, $ip, $user_agent, $firebase_uid, $page]);
    
    // Update daily stats
    $today = date('Y-m-d');
    $checkStmt = $pdo->prepare("SELECT id FROM daily_stats WHERE stat_date = ?");
    $checkStmt->execute([$today]);
    
    if ($checkStmt->fetch()) {
        $pdo->prepare("UPDATE daily_stats SET whatsapp_clicks = whatsapp_clicks + 1 WHERE stat_date = ?")->execute([$today]);
    } else {
        $pdo->prepare("INSERT INTO daily_stats (stat_date, whatsapp_clicks) VALUES (?, 1)")->execute([$today]);
    }
    
    // Update top service for today
    $pdo->prepare("
        UPDATE daily_stats ds 
        SET top_service = (
            SELECT service_name FROM whatsapp_clicks 
            WHERE DATE(clicked_at) = ? AND service_name IS NOT NULL AND service_name != ''
            GROUP BY service_name ORDER BY COUNT(*) DESC LIMIT 1
        )
        WHERE ds.stat_date = ?
    ")->execute([$today, $today]);
    
    echo json_encode(['success' => true]);
    
} catch (PDOException $e) {
    error_log("WhatsApp log failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>