<?php
// ---------- Helpers ----------
function normalize_input($raw) {
    $s = trim($raw ?? '');
    return preg_replace('/[^\d\+]/', '', $s);
}

function detect_country_code($digits, $cc_map) {
    for ($len = 1; $len <= 3; $len++) {
        $candidate = substr($digits, 0, $len);
        if ($candidate === false || $candidate === '') continue;
        if (isset($cc_map[$candidate])) {
            return [$candidate, substr($digits, $len), $cc_map[$candidate]];
        }
    }
    $first = substr($digits, 0, 1);
    return [$first, substr($digits, 1), $cc_map[$first] ?? 'Unknown'];
}

function build_full_number($country_code, $base_prefix, $var_int, $block_digits, $leading_plus = false) {
	
	//echo "<br>".$country_code."####<hr>".$base_prefix."<hr>".$var_int."<hr>".$block_digits."<hr>".$leading_plus;
    // Pad the variable part (e.g. 7 -> "007" if block_digits = 3)
    $var_str = str_pad((string)substr($var_int, 1), $block_digits, '0', STR_PAD_LEFT);

    // Ensure $base_prefix is purely numeric
    $base_prefix = preg_replace('/\D+/', '', $base_prefix);
	
	//echo $var_str;

    // Combine base prefix and varying block
    $full_national = $base_prefix . $var_str;

    // Rebuild full number with country code
    $full = $country_code . $full_national;

    return ($leading_plus ? '+' : '') . $full;
	
}



function slugify_country($name) {
    $s = strtolower($name);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    $s = trim($s, '-');
    return $s ?: 'country';
}

// Try a simple geolocation using ip-api.com (fast & no-key). If it fails, return null.
function geo_lookup_by_ip($ip) {
    $ip = $ip ?: '';
    if (!$ip) return null;

    // Respect private/local addresses: don't attempt lookups for loopback / local networks.
    if (preg_match('/^(127\.|10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $ip)) {
        return null;
    }

    $url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,query";
    $ctx = stream_context_create(['http'=>['timeout'=>2,'header'=>"User-Agent: phone-generator/1.0\r\n"]]);
    $json = @file_get_contents($url, false, $ctx);
    if (!$json) return null;
    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['status']) || $data['status'] !== 'success') return null;
    return $data; // includes country, countryCode, city, query
}

// Builds flag image URL (uses flagcdn.com). We'll use 64px PNG.
function flag_img_url($countryCode) {
    if (!$countryCode) return '';
    $cc = strtolower($countryCode);
    // flagcdn recommended sizes: 16x12, 24x18, 32x24, 64x48
    return "https://flagcdn.com/64x48/{$cc}.png";
}

// Helper: current client IP (best-effort)
function client_ip() {
    // trust common headers for local testing but be conservative
    $keys = ['HTTP_CLIENT_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'];
    foreach ($keys as $k) {
        if (!empty($_SERVER[$k])) {
            // X-Forwarded-For may contain a list
            $val = $_SERVER[$k];
            if (strpos($val, ',') !== false) {
                $parts = explode(',', $val);
                $val = trim($parts[0]);
            }
            return $val;
        }
    }
    return null;
}


function seo_friendly_range_slug($start_number, $end_number) {
    // Encode safely
    $slug = rawurlencode($start_number . '_to_' . $end_number);

    // Decode "+" so URLs remain readable like +234...
    $slug = str_replace('%2B', '+', $slug);

    // Optionally, decode %20 → "-" just in case (extra polish)
    $slug = str_replace('%20', '-', $slug);

    return $slug;
}

function updatePageNumber($url, $newPageNumber) {
    // Example variables (you already define these elsewhere)
    global $pow, $country_code, $base_national_prefix, $block_digits;

    // Calculate new start & end numbers
    $start_var = ($newPageNumber) * $pow;
    $end_var   = $start_var + $pow - 1;
	$base_national_prefix_i = substr($base_national_prefix, 0, -1) . $newPageNumber;
    // Generate full numbers
    $start_number_i = build_full_number($country_code, $base_national_prefix_i, $start_var, $block_digits, true);
    $end_number_i   = build_full_number($country_code, $base_national_prefix_i, $end_var, $block_digits, true);
	

    // ✅ Replace the range part: /+2348167960000_to_+2348167960999/
    $url = preg_replace(
        '/\/\+?\d+_to_\+?\d+\//',
        '/'.$start_number_i.'_to_'.$end_number_i.'/',
        $url
    );

    // ✅ Replace the page part: /page-9 or /page-[number]
    $url = preg_replace(
        '/page-\d+/',
        'page-' . intval($newPageNumber),
        $url
    );

    return $url;
}

if (!function_exists('normalize_country_name')) {
    /**
     * Normalize country name to a consistent file-safe key
     * Example: "Côte d'Ivoire" → "cote-divoire"
     *
     * @param string $country_name
     * @return string
     */
    function normalize_country_name(string $country_name): string
    {
        $file_key = strtolower($country_name);
        $file_key = str_replace(' ', '-', $file_key);
        $file_key = preg_replace('/[^a-z0-9\-]/', '', $file_key);

        return $file_key;
    }
}

/**
 * Get country data from JSON file by country name.
 *
 * @param string $country_name The country name (e.g. "Albania", "United Kingdom").
 * @return array|null Returns decoded JSON array if found and valid, or null if not.
 */
function get_country_data(string $country_name): ?array
{
    if (empty($country_name)) {
        return null;
    }

    // ✅ Use reusable normalization function
    $file_key = normalize_country_name($country_name);

    // ✅ Build file path
    $json_path = __DIR__ . "/../countries/{$file_key}.json";

    // ✅ Load JSON file
    if (!file_exists($json_path)) {
        return null;
    }

    $content = file_get_contents($json_path);
    $decoded = json_decode($content, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return null;
    }

    return $decoded;
}

/**
 * Generate random sample mobile numbers
 *
 * @param string $country_code e.g. "+234"
 * @param array $prefixes e.g. ["703", "704"]
 * @param int $digits number of digits excluding country code
 * @param int $count number of samples to generate
 * @return array list of generated numbers
 */
function generate_sample_numbers(string $country_code, array $prefixes, int $digits, int $count = 30): array
{
    $samples = [];
    foreach (range(1, $count) as $_) {
        // pick random prefix
        $prefix = $prefixes[array_rand($prefixes)];

        // remaining digits after prefix
        $remaining = $digits - strlen($prefix);
        if ($remaining < 0) $remaining = 0;

        // random filler digits
        $random_part = '';
        for ($i = 0; $i < $remaining; $i++) {
            $random_part .= mt_rand(0, 9);
        }

        // build number
        $samples[] = "{$country_code}{$prefix}{$random_part}";
    }

    return $samples;
}


function format_mobile_number(string $number): string
{
    // Clean up input: keep '+' and digits only
    $number = preg_replace('/(?!^\+)\D/', '', trim($number));

    // Must start with '+'
    if ($number[0] !== '+') {
        $number = '+' . $number;
    }

    // Remove '+' temporarily for splitting
    $digits = ltrim($number, '+');

    // Try to detect country code length (1–4 digits)
    // This handles most ITU country codes
    $cc_len = 1;
    if (preg_match('/^(1|2[07]|3[0-9]|4[0-9]|5[0-9]|6[0-9]|7[0-9]|8[0-9]|9[0-9])/', $digits, $m)) {
        $cc_len = strlen($m[1]);
    }

    $country_code = substr($digits, 0, $cc_len);
    $rest = substr($digits, $cc_len);

    // Group the rest dynamically (3–4 digits per segment)
    $groups = [];
    while (strlen($rest) > 0) {
        $len = (strlen($rest) > 7) ? 3 : (strlen($rest) > 4 ? 4 : strlen($rest));
        $groups[] = substr($rest, 0, $len);
        $rest = substr($rest, $len);
    }

    // Join groups with spaces
    $formatted_rest = implode(' ', array_filter($groups));

    // Build final formatted number
    return '+' . $country_code . ' ' . $formatted_rest;
}

/**
 * Generate start/end range and page number from a sample phone number.
 *
 * Example:
 *   +2347032312798 → 
 *     start: +2347032312000
 *     end:   +2347032312999
 *     page:  2
 *
 * @param string $try_number Full international phone number (e.g. +2347032312798)
 * @param int $default_block_digits Default vary length (e.g. 3)
 * @return array [ 'start' => '+...', 'end' => '+...', 'page' => int ]
 */
function generate_number_range_info(string $try_number, int $default_block_digits = 3): array
{
    $result = [
        'start' => null,
        'end'   => null,
        'page'  => null
    ];

    if (empty($try_number)) {
        return $result;
    }

    // Keep '+' for output but use digits for logic
    $digits_only = preg_replace('/\D/', '', $try_number);
    $len = strlen($digits_only);

    if ($len < 1) {
        return $result; // too short to calculate
    }

    // Rule: 3 vary if length ≥ 10, else 2
    $vary_len = ($len >= 2) ? $default_block_digits : 2;

    // Split base and variable parts
    $base = substr($digits_only, 0, -$vary_len);
    $vary_part = substr($digits_only, -($vary_len + 1)); // one extra for page extraction

    // Page number = first digit(s) of the vary_part
    $page = intval(substr($vary_part, 0, 1));

    // Build start and end (e.g. +2347032312000 → +2347032312999)
    $start = $base . str_pad(0, $vary_len, '0', STR_PAD_LEFT);
    $end   = $base . str_pad(str_repeat('9', $vary_len), $vary_len, '9', STR_PAD_LEFT);

    // Reattach '+' and assign
    $result['start'] = '+' . $start;
    $result['end']   = '+' . $end;
    $result['page']  = $page;

    return $result;
}


