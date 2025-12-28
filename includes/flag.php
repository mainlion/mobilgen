<?php
// ---------- Flag for each country ----------
// Flag URL for display (if country code resolved to ISO 3166-1 alpha-2 — we may have only dialing code, not alpha-2)
// Note: geo lookup returns countryCode (alpha-2) but cc_map keys are dialing codes. We'll prefer geo['countryCode'] when available.
$flag_url = '';
if (!empty($geo['countryCode'])) {
    $flag_url = flag_img_url($geo['countryCode']);
} elseif (!empty($country_code)) {
    // We don't have mapping from dialing code -> alpha-2 inside this file reliably.
    // We'll attempt common shortcuts (expand this table if needed).
    $quick = ['1'=>'us','44'=>'gb','234'=>'ng','61'=>'au','91'=>'in','49'=>'de','33'=>'fr','55'=>'br','52'=>'mx'];
    if (isset($quick[$country_code])) $flag_url = 'https://flagcdn.com/64x48/' . $quick[$country_code] . '.png';
}
