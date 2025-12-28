<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

// 🔌 CONNECT TO MYSQL
require_once "db.php"; // use your own connection file

// -----------------------------
// 1️⃣ Base paths
// -----------------------------
$baseDir = realpath(__DIR__ . '/../business-card');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
    ? "https://" : "http://";

$host = $_SERVER['HTTP_HOST'];
$projectRoot = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$baseUrl = $protocol . $host . $projectRoot . '/business-card';

// -----------------------------
// 2️⃣ Sanitize phone
// -----------------------------
$phone = isset($_GET['phone']) ? preg_replace('/[^0-9]/', '', $_GET['phone']) : '';

if (!$phone) {
    echo json_encode(['found' => false]);
    exit;
}

// -----------------------------
// 3️⃣ Load business details from MySQL
// -----------------------------
$stmt = $pdo->prepare("
    SELECT business_name, status, rate, category, business_description, balance, location, updated, created, phone, email 
    FROM business_detail
    WHERE phone = ?
    LIMIT 1
");

$stmt->execute([$phone]);
$biz = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$biz) {
    echo json_encode(['found' => false]);
    exit;
}

// -----------------------------
// 4️⃣ Detect image/logo from folder
// -----------------------------
$cardDir = $baseDir . '/' . $phone;

if (!is_dir($cardDir)) {
    echo json_encode(['found' => false]);
    exit;
}

// Find main card image: phone-*.(jpg|png)
$webImage = glob($cardDir . "/$phone-*-web.*");

// Find logo: phone-*logo.*
$logoImage = glob($cardDir . "/$phone-*-logo.*");

// Find print: phone-*print.*
$printFile = glob($cardDir . "/$phone-*-print.*");

$mainUrl = null;
$logoUrl = null;
$printUrl = null;

if (!empty($webImage)) {
    $file = basename($webImage[0]);
    $mainUrl = "$baseUrl/$phone/" . rawurlencode($file);
}

if (!empty($logoImage)) {
    $file = basename($logoImage[0]);
    $logoUrl = "$baseUrl/$phone/" . rawurlencode($file);
}

if (!empty($printFile)) {
    $file = basename($printFile[0]);
    $printUrl = "$baseUrl/$phone/" . rawurlencode($file);
}
// -----------------------------
// 5️⃣ Determine NEW / UPDATED flags
// -----------------------------
// -----------------------------
// 5️⃣ Determine NEW / UPDATED / SINCE flags
// -----------------------------
$created = strtotime($biz["created"]);
$updated = strtotime($biz["updated"]);
$now = time();

$daysSinceCreated = floor(($now - $created) / 86400);
$daysSinceUpdated = floor(($now - $updated) / 86400);

$oneWeekAgo = strtotime("-7 days");

$tag = null;

// 1️⃣ UPDATED: updated within last 7 days AND daysSinceUpdated < 14
if ($updated != $created && $updated >= $oneWeekAgo && $daysSinceUpdated < 14) {
    $tag = "UPDATED";
}
// 2️⃣ NEW: created == updated AND created less than 30 days ago
elseif ($created == $updated && $daysSinceCreated < 30) {
    $tag = "NEW";
}
// 3️⃣ SINCE (created == updated)
elseif ($created == $updated && $daysSinceCreated > 30) {
    $tag = ($daysSinceCreated > 999) ? "SINCE +999" : "SINCE ($daysSinceCreated)";
}
// 4️⃣ SINCE (created != updated)
elseif ($created != $updated && $daysSinceUpdated > 30) {
    $tag = ($daysSinceUpdated > 999) ? "SINCE +999" : "SINCE ($daysSinceUpdated)";
}
// 5️⃣ fallback
else {
    if ($created == $updated) {
        $tag = "NEW";
    } else {
        $tag = "UPDATED";
    }
}


// -----------------------------
// 6️⃣ Final JSON response
// -----------------------------
$response = [
    'found' => true,
    'phone' => $phone,
    'url' => $mainUrl,
    'logo' => $logoUrl,
    'print_url' => $printUrl,
    'business' => [
        'name' => $biz['business_name'],
        'category' => $biz['category'],
        'description' => $biz['business_description'],
        'balance' => $biz['balance'],
        'location' => $biz['location'],
        'email' => $biz['email'],
        'status' => $biz['status'],
        'rate' => $biz['rate'],
        'created' => $biz['created'],
        'updated' => $biz['updated'],
        'tag' => $tag  
    ]
];

echo json_encode($response, JSON_UNESCAPED_SLASHES);

?>
