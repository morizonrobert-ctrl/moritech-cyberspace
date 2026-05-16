<?php
// Moritech Cyberspace - Popular Services API
// Returns trending services based on WhatsApp clicks
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json');

try {
    // Get top services by WhatsApp clicks in the last 30 days
    $stmt = $pdo->query("
        SELECT 
            s.id,
            s.service_name,
            s.slug,
            s.category,
            s.price,
            s.description,
            COUNT(wc.id) as clicks
        FROM services s
        LEFT JOIN whatsapp_clicks wc ON s.id = wc.service_id 
            AND wc.clicked_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        WHERE s.status = 'active'
        GROUP BY s.id
        ORDER BY clicks DESC, s.is_featured DESC
        LIMIT 6
    ");
    
    $services = $stmt->fetchAll();
    
    // If no data, get featured services as fallback
    if (empty($services) || $services[0]['clicks'] == 0) {
        $stmt = $pdo->query("
            SELECT id, service_name, slug, category, price, description, 0 as clicks
            FROM services 
            WHERE status = 'active' AND is_featured = 1
            ORDER BY display_order ASC
            LIMIT 6
        ");
        $services = $stmt->fetchAll();
    }
    
    // If still empty, get any active services
    if (empty($services)) {
        $stmt = $pdo->query("
            SELECT id, service_name, slug, category, price, description, 0 as clicks
            FROM services 
            WHERE status = 'active'
            ORDER BY RAND()
            LIMIT 6
        ");
        $services = $stmt->fetchAll();
    }
    
    // Calculate trend percentage
    $totalClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks WHERE clicked_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'services' => $services,
        'total_clicks' => (int)$totalClicks,
        'generated_at' => date('Y-m-d H:i:s')
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch recommendations',
        'services' => []
    ]);
}
?>