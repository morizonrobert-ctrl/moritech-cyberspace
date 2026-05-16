<?php
// Moritech Cyberspace - Service Search API
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$query = trim($query);

if (strlen($query) < 2) {
    echo json_encode(['results' => [], 'count' => 0]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, service_name, slug, category, price, description 
        FROM services 
        WHERE status = 'active' 
        AND (service_name LIKE ? OR category LIKE ? OR description LIKE ?)
        ORDER BY service_name ASC 
        LIMIT 10
    ");
    
    $searchTerm = "%{$query}%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $results = $stmt->fetchAll();
    
    echo json_encode([
        'results' => $results,
        'count' => count($results),
        'query' => $query
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Search failed', 'results' => [], 'count' => 0]);
}
?>