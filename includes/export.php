<?php
// ---------- Export handlers ----------
if ($export && !empty($start_number) && !empty($end_number)) {
    // Block size
    $pow = intval(pow(10, $block_digits));

    // Start offset for this page (use same formula as the displayed list)
    $start_var = ($page) * $pow;
    $end_var = $start_var + $pow - 1;

    // produce a list but cap at safe limit to avoid out-of-memory
    $safety_limit = min($safety_list_limit, $pow);
    $numbers = [];
    for ($i = 0; $i < $safety_limit; $i++) {
        $num = build_full_number($country_code, $base_national_prefix, $start_var + $i, $block_digits, true);
        $numbers[] = $num;
    }

    // CSV
    if ($export === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="phone-range-' . $slug  . "B" . $block_digits .  '-page' . $page . '-' . preg_replace('/\D/', '', $start_number) . '-' . preg_replace('/\D/', '', $end_number) . '.csv"');

        $out = fopen('php://output', 'w');
        // Use a single column (phone) or include name columns if you prefer
        fputcsv($out, ['phone']);
        foreach ($numbers as $n) {
            // ensure number is plain text and preserved
            fputcsv($out, [$n]);
        }
        fclose($out);
        exit;
    }

    // VCF (multiple vCards, one per number)
    if ($export === 'vcf' || $export === 'vcard') {
        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="phone-range-' . $slug . "B" . $block_digits . '-page' . $page . '-' . preg_replace('/\D/', '', $start_number) . '-' . preg_replace('/\D/', '', $end_number) . '.vcf"');
		$identifier = (strpos($raw_query_q, $country_code) === 0) ? substr($raw_query_q, strlen($country_code)) : "00000000";

        foreach ($numbers as $idx => $n) {
            $firstname = "P" . $page . "N" . ($idx + 1) . "B" . $block_digits . "Q" . $identifier;
            $lastname = $slug ?: 'contact';
            // Use CRLF line endings as recommended by vCard spec
            echo "BEGIN:VCARD\r\n";
            echo "VERSION:3.0\r\n";
            // N: Family;Given;Additional;Prefix;Suffix
            echo "N:" . addcslashes($lastname, "\r\n;,:") . ";" . addcslashes($firstname, "\r\n;,:") . ";;;\r\n";
            // FN: full name
            echo "FN:" . addcslashes($firstname . " " . $lastname, "\r\n;,:") . "\r\n";
            // TEL
            echo "TEL;TYPE=VOICE:" . $n . "\r\n";
            echo "END:VCARD\r\n";
        }
        exit;
    }

    // Excel (.xls) via simple HTML table
    if ($export === 'excel' || $export === 'xls') {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="phone-range-' . $slug . '-page' . $page . '.xls"');
        echo "<table><tr><th>phone</th></tr>";
        foreach ($numbers as $n) {
            echo "<tr><td>" . htmlspecialchars($n) . "</td></tr>";
        }
        echo "</table>";
        exit;
    }

    // Word (.doc) via HTML
    if ($export === 'word' || $export === 'doc') {
        header('Content-Type: application/msword; charset=utf-8');
        header('Content-Disposition: attachment; filename="phone-range-' . $slug . '-page' . $page . '.doc"');
        echo "<html><body><table border='1' cellpadding='4' cellspacing='0'><tr><th>phone</th></tr>";
        foreach ($numbers as $n) {
            echo "<tr><td>" . htmlspecialchars($n) . "</td></tr>";
        }
        echo "</table></body></html>";
        exit;
    }

    // Unknown export type
    header('Content-Type: text/plain; charset=utf-8');
    echo "Unknown export type: " . htmlspecialchars($export);
    exit;
}

