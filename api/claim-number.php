<?php

// ==========================
// Error handling: always return JSON
// ==========================
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

function send_json($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// ==========================
// Headers
// ==========================
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

// ==========================
// Universal sanitizer
// ==========================
function sanitizeInput(string $value, string $type = 'text', bool $replaceSpaces = false): string
{
    $value = trim($value);

    switch ($type) {

        case 'phone':
            // Keep only digits
            return preg_replace('/\D+/', '', $value);

        case 'email':
            // Remove illegal characters
            $value = filter_var($value, FILTER_SANITIZE_EMAIL);
            return strtolower($value);

        case 'text':
        default:
            // Letters, numbers, spaces, hyphens, underscores
            $value = preg_replace('/[^A-Za-z0-9 _-]/', '', $value);

            // Reduce multi-spaces
            $value = preg_replace('/\s+/', ' ', $value);

            $value = trim($value);

            if ($replaceSpaces) {
                $value = str_replace(' ', '-', $value);
                $value = preg_replace('/-+/', '-', $value); // collapse --
            }
            return $value;
    }
}

// ==========================
// Database
// ==========================
try {
    require_once "db.php";
	
} catch (Exception $e) {
    send_json(["success" => false, "message" => "Database connection failed"]);
}
// ==========================
// Contact pin verification service
// ==========================
require_once __DIR__ . "/pin_service.php";


// ==========================
// Normalize phone
// ==========================
$phone = sanitizeInput($_POST['phone'] ?? '', 'phone');

if (!$phone) {
    send_json(["success" => false, "message" => "Invalid phone"]);
}

// ==========================
// Required Fields
// ==========================
$businessName        = sanitizeInput($_POST['business_name'] ?? '');
$businessDescription = sanitizeInput($_POST['business_description'] ?? '');
$category            = sanitizeInput($_POST['category'] ?? '', 'text');
$location            = sanitizeInput($_POST['location'] ?? '', 'text');
$email               = sanitizeInput($_POST['email'] ?? '', 'email');
$verificationId		 = $_POST['verificationId'] ?? '';
$enteredPin			 = $_POST['enteredPin'] ?? '';

if (!$businessName || !$category || !$location || !$email || !$businessDescription) {
    send_json(["success" => false, "message" => "All fields required"]);
}

// ==========================
// Create folders
// ==========================
$cardDir = __DIR__ . '/../business-card';
if (!is_dir($cardDir)) mkdir($cardDir, 0775, true);

$targetDir = $cardDir . '/' . $phone;
if (!is_dir($targetDir)) mkdir($targetDir, 0775, true);

// ==========================
// File validation
// ==========================
$allowedWeb   = ['jpg','jpeg','png','webp'];
$allowedLogo  = ['jpg','jpeg','png','webp'];
$allowedPrint = ['jpg','jpeg','png','webp','pdf'];

function validateFile($file, $allowed) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return false;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    return in_array($ext, $allowed);
}

if (!validateFile($_FILES['web_image'] ?? null, $allowedWeb)) {
    send_json(["success" => false, "message" => "Invalid web image"]);
}
if (!validateFile($_FILES['logo_image'] ?? null, $allowedLogo)) {
    send_json(["success" => false, "message" => "Invalid logo image"]);
}
if (!validateFile($_FILES['print_file'] ?? null, $allowedPrint)) {
    send_json(["success" => false, "message" => "Invalid print file"]);
}

// --------------------
// STEP 1: REQUEST PIN
// --------------------
if (!$verificationId || !$enteredPin) {
    $pin = request_call_pin($pdo, $phone);

    send_json([
        "success" => true,
        "action" => "REQUEST_PIN",
        "verificationId" => $pin['verificationId'],
        "instruction" => $pin['instruction'],
		"expiresAt" => $pin['expiresAt']
    ]);
}

// --------------------
// STEP 2: VERIFY PIN
// --------------------
if (!verify_call_pin($pdo, $verificationId, $enteredPin)) {
    send_json(["success" => false, "message" => "Invalid or expired PIN"]);
}


// If verification fails → script exits
// If success → continue saving business


// ==========================
// Save files
// ==========================
$CleanedbusinessName = sanitizeInput($_POST['business_name'] ?? '', 'text', true);
$webExt   = pathinfo($_FILES['web_image']['name'], PATHINFO_EXTENSION);
$logoExt  = pathinfo($_FILES['logo_image']['name'], PATHINFO_EXTENSION);
$printExt = pathinfo($_FILES['print_file']['name'], PATHINFO_EXTENSION);

$webName   = "{$phone}-{$CleanedbusinessName}-web.$webExt";
$logoName  = "{$phone}-{$CleanedbusinessName}-logo.$logoExt";
$printName = "{$phone}-{$CleanedbusinessName}-print.$printExt";

move_uploaded_file($_FILES['web_image']['tmp_name'], "$targetDir/$webName");
move_uploaded_file($_FILES['logo_image']['tmp_name'], "$targetDir/$logoName");
move_uploaded_file($_FILES['print_file']['tmp_name'], "$targetDir/$printName");

// ==========================
// Insert into database
// ==========================
try {
    $stmt = $pdo->prepare("
        INSERT INTO business_detail (business_name, business_description, category, balance, location, updated, created, phone, email)
        VALUES (?, ?, ?, 0, ?, NOW(), NOW(), ?, ?)
    ");
    $stmt->execute([
        $businessName,
        $businessDescription,
        $category,
        $location,
        $phone,
        $email
    ]);
} catch (Exception $e) {
    send_json(["success" => false, "message" => "Database insert failed"]);
}

// ==========================
// Success response
// ==========================
send_json([
    "success" => true,
    "message" => "Claim created successfully",
    "files" => [
        "web"   => $webName,
        "logo"  => $logoName,
        "print" => $printName
    ]
]);
?>
