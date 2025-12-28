<?php
//verify_pin_call.php
require_once "db.php";

function send_json($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$verificationId = (int)($_POST['verificationId'] ?? 0);
$enteredPin = trim($_POST['enteredPin'] ?? '');

if (!$verificationId || !$enteredPin) {
    send_json(["success" => false, "message" => "Missing verification data"]);
}

$stmt = $pdo->prepare("
    SELECT * FROM phone_verifications
    WHERE id = ? AND verified = 0
");
$stmt->execute([$verificationId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    send_json(["success" => false, "message" => "Invalid verification"]);
}

if (strtotime($row['expires_at']) < time()) {
    send_json(["success" => false, "message" => "Verification expired"]);
}

if (!password_verify($enteredPin, $row['pin_hash'])) {
    send_json(["success" => false, "message" => "Incorrect PIN"]);
}

$pdo->prepare("
    UPDATE phone_verifications SET verified = 1 WHERE id = ?
")->execute([$verificationId]);

send_json(["success" => true]);

