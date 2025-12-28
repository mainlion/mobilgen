<?php
// ---------- Input ----------
// Export handling: if export param present, we will output file and exit before rendering HTML.
$export = isset($_GET['export']) ? strtolower(trim($_GET['export'])) : null;

// Input sources:
// - Pretty URL via rewrite (pretty=slug & range=... & page=...)
// - Old query style (?q=...) -> now supported in-place (no redirect)

// Accept both raw query and pretty URL. If both present, prefer explicit pretty/range (visited friendly URL).
// Capture the full path from the URL
$request_uri = $_SERVER['REQUEST_URI'];

// Example: /phone-generator/nigeria/+2348167960000_to_+2348167960999/mobile-2348167967092/block-3/page-0
$segments = explode('/', trim(parse_url($request_uri, PHP_URL_PATH), '/'));

// ✅ Initialize defaults
$range = $raw_query_q = null;
$page_param = null;
$block_digits = $default_block_digits;

// ✅ Extract values based on known segment patterns
foreach ($segments as $seg) {
	
    if (preg_match('/^\+?\d+_to_\+?\d+$/', $seg)) {
        // e.g. +2348167960000_to_+2348167960999
        $range = str_replace('_to_', '-to-', $seg);
    } elseif (strpos($seg, 'mobile-') === 0) {
        // e.g. mobile-2348167967092
        $raw_query_q = str_replace('mobile-', '', $seg);
    } elseif (strpos($seg, 'block-') === 0) {
        // e.g. block-3
        $block_digits = intval(str_replace('block-', '', $seg));
    } elseif (strpos($seg, 'page-') === 0) {
        // e.g. page-0
        $page_param = intval(str_replace('page-', '', $seg));
    }
}

// ✅ Extract country slug (e.g. 'nigeria') — it's the segment after 'phone-generator'
$country_slug = null;
if (count($segments) > 1 && $segments[0] === 'phone-generator') {
    $country_slug = $segments[1];
}


// ✅ Now fallback to query params if present (keeps both URL styles compatible)
$raw_query_q = isset($_GET['q']) ? $_GET['q'] : ($raw_query_q ?? '');
$raw_query_q = preg_replace('/\D/', '', $raw_query_q);
$pretty = isset($_GET['pretty']) ? $_GET['pretty'] : null;
$range  = isset($_GET['range']) ? $_GET['range'] : ($range ?? null);
$start_param = isset($_GET['start']) ? $_GET['start'] : null;
$end_param = isset($_GET['end']) ? $_GET['end'] : null;
$page_param = isset($_GET['page']) && $_GET['page'] !== '' ? intval($_GET['page']) : ($page_param ?? null);

$block_digits = isset($_GET['block_digits'])
    ? intval($_GET['block_digits'])
    : ($block_digits ?? $default_block_digits);

if ($block_digits < 1) $block_digits = $default_block_digits;
if ($block_digits > $max_block_digits) $block_digits = $max_block_digits;
