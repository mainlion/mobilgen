<?php
//get_pin_call.php

require_once "db.php";
require_once "helpers.php";

function send_json($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$registeringPhone = preg_replace('/\D+/', '', $_POST['phone'] ?? '');

if (!$registeringPhone) {
    send_json(["success" => false, "message" => "Invalid phone"]);
}

global $CALLING_NUMBERS;

$callingPhone = $CALLING_NUMBERS[array_rand($CALLING_NUMBERS)];

try {
    $pinData = generate_pin_from_phone($callingPhone);
} catch (Exception $e) {
    send_json(["success" => false, "message" => "Verification failed"]);
}

$pin = $pinData['pin'];
$positions = $pinData['positions'];

$pinHash = password_hash($pin, PASSWORD_DEFAULT);
$expiresAt = date('Y-m-d H:i:s', time() + 1800);

$stmt = $pdo->prepare("
    INSERT INTO phone_verifications
    (registering_phone, calling_phone, pin_hash, expires_at)
    VALUES (?, ?, ?, ?)
");
$stmt->execute([$registeringPhone, $callingPhone, $pinHash, $expiresAt]);

$verificationId = $pdo->lastInsertId();

notify_company($callingPhone, $registeringPhone, $pin);

send_json([
    "success" => true,
    "action" => "REQUEST_PIN",
    "verificationId" => $verificationId,
    "instruction" => generate_pin_instruction($positions),
    "expires_in" => 1800
]);

