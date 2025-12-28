<?php
// pin_service.php

require_once __DIR__ . "/helpers.php";

function request_call_pin(PDO $pdo, string $registeringPhone): array {
    global $CALLING_NUMBERS;

    $callingPhone = $CALLING_NUMBERS[array_rand($CALLING_NUMBERS)];
    $pinData = generate_pin_from_phone($callingPhone);
	$pin = $pinData['pin'];

    $pinHash = password_hash($pin, PASSWORD_DEFAULT);
    $expiresAt = date('Y-m-d H:i:s', time() + 1800);

    $stmt = $pdo->prepare("
        INSERT INTO phone_verifications
        (registering_phone, calling_phone, pin, pin_hash, expires_at)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $registeringPhone,
        $callingPhone, 
		$pin, 
        $pinHash,
        $expiresAt
    ]);

    notify_company($callingPhone, $registeringPhone, $pinData['pin']);

    return [
        "verificationId" => $pdo->lastInsertId(),
        "instruction" => generate_pin_instruction($pinData['positions']),
		"expiresAt" => $expiresAt
    ];
}

function verify_call_pin(PDO $pdo, int $verificationId, string $enteredPin): bool {
    $stmt = $pdo->prepare("
        SELECT * FROM phone_verifications
        WHERE id = ? AND verified = 0
    ");
    $stmt->execute([$verificationId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) return false;
    if (strtotime($row['expires_at']) < time()) return false;
    if (!password_verify($enteredPin, $row['pin_hash'])) return false;

    $pdo->prepare("
        UPDATE phone_verifications SET verified = 1 WHERE id = ?
    ")->execute([$verificationId]);

    return true;
}
