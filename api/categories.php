<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

// require your DB connection (PDO) - reuse same db.php as your other file
require_once __DIR__ . '/db.php'; // adjust path if needed

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$q = mb_substr($q, 0, 120); // cap length

if ($q === '') {
    echo json_encode(['suggestions' => []]);
    exit;
}

// Try to fetch from DB if you have categories table
try {
    // Example categories table: categories (id, name)
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE name LIKE :pattern ORDER BY name LIMIT 15");
    $pattern = '%' . $q . '%';
    $stmt->execute([':pattern' => $pattern]);
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $rows = [];
}

// fallback local list (if DB not available or no results)
if (empty($rows)) {
    $fallback = [
      "Restaurant","Fashion Store","Supermarket","Electronics",
      "Salon","Barbing Shop","Laundry","Pharmacy","POS / Agent",
      "Logistics","Auto Repair","Bakery","Mobile Accessories",
      "Boutique","Furniture","Computer Shop"
    ];
    $rows = array_values(array_filter($fallback, function($c) use ($q) {
        return stripos($c, $q) !== false;
    }));
    // limit
    $rows = array_slice($rows, 0, 15);
}

// Return clean JSON
echo json_encode(['suggestions' => array_values($rows)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
?>
