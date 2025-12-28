<?php
// ---------- Page SEO + Titles ----------
if (!empty($start_number) && !empty($end_number)) {
    $page_title = "Phone Number Generator: {$start_number} – {$end_number}" . (!empty($country_name) ? " ({$country_name})"  : '') . " for mobile +{$raw_query_q} varying last {$block_digits} digit blocks on page {$page_param}";
    $meta_desc  = "Generate phone number block {$start_number}–{$end_number}. Detected country: " . ($country_name ?: 'Unknown') . " for mobile +{$raw_query_q} varying last {$block_digits} digit blocks on page {$page_param}" . ".";
    // canonical: we will prefer the pretty canonical URL (if slug known) so search engines see the friendly URL,
    // but we will NOT redirect raw q= queries to that URL.
    $canonical = $seoUrl;
} else {
    $page_title = "Phone Range Generator & Country Detector";
    $meta_desc  = "Paste any phone number to detect its country and generate sequences (SEO-friendly).";
    $canonical = '/phone-generator/';
}