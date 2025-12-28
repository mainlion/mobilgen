<?php
// helpers.php

$CALLING_NUMBERS = [
    '08167967092',
    '08034123456',
    '07044556677',
    '09091887766'
];


function normalize_phone(string $phone): string {
    $phone = preg_replace('/\D+/', '', $phone);

    if (str_starts_with($phone, '2340')) return substr($phone, 4);
    if (str_starts_with($phone, '234'))  return substr($phone, 3);
    if (str_starts_with($phone, '0'))    return substr($phone, 1);

    return $phone;
}

/**
 * Generate random PIN from phone number
 */
function generate_pin_from_phone(string $phone): array {
    $clean = normalize_phone($phone);
    $digits = str_split($clean);

    if (count($digits) < 9) {
        throw new Exception("Phone number too short");
    }

    $positions = [];
    while (count($positions) < 4) {
        $pos = rand(1, count($digits)); // 1-based
        $positions[$pos] = true;
    }

    $positions = array_keys($positions);
    sort($positions);

    $pin = '';
    foreach ($positions as $p) {
        $pin .= $digits[$p - 1];
    }

    return [
        'pin' => $pin,
        'positions' => $positions
    ];
}
/**
 * Generate a random Nigerian mobile number
 * raw  -> 0XXXXXXXXXX
 * normalized -> XXXXXXXXXX
 */
function generate_random_ng_mobile(): array {
    // Common Nigerian mobile prefixes (2nd–4th digits)
    $prefixes = [
        '803','806','813','816','703','706','813','816',
        '903','906','913','916','809','810','814','817'
    ];

    $prefix = $prefixes[array_rand($prefixes)];

    // Remaining 7 digits
    $suffix = str_pad((string) rand(0, 9999999), 7, '0', STR_PAD_LEFT);

    $normalized = $prefix . $suffix; // 10 digits
    $raw = '0' . $normalized;        // 11 digits

    return [
        'raw' => $raw,
        'normalized' => $normalized
    ];
}


/**
 * Generate instruction for UI
 */
function generate_pin_instruction(array $positions): array {
	$examplePhone = generate_random_ng_mobile();
    $list = implode(', ', array_map(fn($p) => "{$p}ᵗʰ", $positions));

    return [
        "intro" => "We are calling you now. Please do not pick the call; it will drop automatically.",
		"example" => [
            "raw" => $examplePhone['raw'],
            "normalized" => $examplePhone['normalized'],
            "positions" => $positions
        ],
        "steps" => [
            "Look at the number that just called you",
            "Remove +234, 234, +2340, 2340, or the leading 0",
            "From the remaining digits, count from the front",
            "Enter the {$list} digits in that order as your PIN"
        ]
    ];
}

function notify_company(string $calling, string $registering, string $pin): void {
    $to = "callverification@companyname.com";
    $subject = "New Call Verification";
    $message = "
Calling Number: {$calling}
Registering Number: {$registering}
Verification PIN: {$pin}
Expires in 30 minutes
";
    $headers = "From: noreply@companyname.com";
    mail($to, $subject, $message, $headers);
}
