<?php
// ---------- Routing ----------


// ✅ If 'page' not explicitly given, derive it from the raw_query number
if ($page_param === null && !empty($raw_query_q)) {
    $digits_only = preg_replace('/\D+/', '', $raw_query_q);

    if (strlen($digits_only) > $block_digits) {
        // Get the digit just before the last $block_digits digits
        $pos_before_block = strlen($digits_only) - $block_digits - 1;
        if ($pos_before_block >= 0) {
            $page_digit = intval(substr($digits_only, $pos_before_block, 1));
            $page_param = $page_digit;
        } else {
            $page_param = 0;
        }
    } else {
        $page_param = 0;
    }

    // ✅ Build new URL with &page=
    $base_url = strtok($_SERVER['REQUEST_URI'], '?');
    $query = $_GET;
    $query['page'] = $page_param;

    $redirect_url = $base_url . '?' . http_build_query($query);

    // ✅ Redirect to normalized URL
    header("Location: $redirect_url");
    exit;
}

// Validate page_param immediately
if ($page_param !== null) {
    // Check: numeric, integer, and between 0–9
    if (!ctype_digit((string)$page_param) || intval($page_param) < 0 || intval($page_param) > 9) {
        header("HTTP/1.1 404 Not Found");
        header("Location: /404");
        exit;
    }
}


// Split raw_query_q into prefix (unchanged) and suffix (to replace)
$digits_block = max(1, intval($block_digits)); // safety

// ✅ Get the prefix (everything except last 3 digits)
$prefix_new = substr($raw_query_q, 0, -($digits_block + 1));

// ✅ Get the last 3 digits (the tail)
$suffix_new = substr($raw_query_q, -$digits_block);

$raw_query = $prefix_new.''.$page_param.''.$suffix_new;
//$new_raw_query = $prefix . $page_str;

//echo '<hr>'.$new_raw_query.'==qyert';



// ---------- Determine whether request is pretty-range visit or a q= query ----------
// We'll set $has_range and $start_str/$end_str appropriately. Important:
// - If pretty & range present -> treat as pretty visit (canonical pretty URL).
// - Else if start & end explicitly provided -> use them.
// - Else if q present -> compute start/end from q and render in-place (no redirect).
$has_range = false;
$start_str = null;
$end_str = null;
$visited_pretty = false;

if ($pretty) {
if($range){
    $range_raw = rawurldecode($range);
    $parts = explode('_to_', $range_raw, 2);
    if (count($parts) === 2) {
		
        $start_str = $parts[0];
        $end_str   = $parts[1];
        $has_range = true;
        $visited_pretty = true; // mark that we were visited via pretty URL
    }

}

	if($country_slug !== null){
    // ✅ Get country JSON data
    $country_data = get_country_data($country_slug);

    if ($country_data) {
        $GLOBALS['country_json_data'] = $country_data;
    } else {
        header("HTTP/1.1 404 Not Found");
        header("Location: /404");
        exit;
    }	
	}
}

// Fallback: if start & end provided separately (some rewrite configs)
if (!$has_range && $start_param && $end_param) {
    $start_str = $start_param;
    $end_str = $end_param;
    $has_range = true;
    // treat as pretty-like visit if you want; but we'll leave $visited_pretty=false because it's explicit params

}


// If no pretty-range provided, but raw q exists -> use raw q to derive numbers (no redirect)
if (!empty($raw_query)) {
	//echo $raw_query;
    // We'll compute the range *for rendering in-place* but we will NOT redirect.
    $normalized = normalize_input($raw_query);
    $leading_plus = (strlen($normalized) && $normalized[0] === '+');
    $digits_only = ltrim($normalized, '+');
    list($country_code, $national_remainder, $country_name_from_q) = detect_country_code($digits_only, $cc_map);
	
	$the_CountryName = $country_name_from_q;
    // ✅ Get country JSON data
    $country_data = get_country_data($the_CountryName);

    if ($country_data) {
        $GLOBALS['country_json_data'] = $country_data;
    } else {
        $GLOBALS['country_json_data'] = null;
    }
	
    // ✅ Ensure national remainder is long enough and safe
    if (strlen($national_remainder) < $block_digits) {
		echo "kkkkk";
        $national_remainder = str_pad($national_remainder, $block_digits, '0', STR_PAD_LEFT);
    }

    // ✅ Compute base prefix safely
    $base_national_prefix_q = substr($national_remainder, 0, max(0, strlen($national_remainder) - $block_digits));
    if ($base_national_prefix_q === '') {
        $base_national_prefix_q = '0';
    }
	//echo $base_national_prefix_q.'uuu';

    // ✅ Calculate range using base prefix (vary digits)
    $pow_q = intval(pow(10, $block_digits));

    // Convert base prefix to number (for arithmetic navigation)
    $base_prefix_num_q = intval(preg_replace('/\D/', '', $base_national_prefix_q));

    // Handle optional prefix increment if page parameter provided
    $page = ($page_param !== null) ? max(1, $page_param) : 1;

    //$base_prefix_num_q += ($page - 1); // page 1 = same prefix, page 2 = next prefix, etc.
    // ✅ Build full start and end numbers
    $start_number_q = build_full_number($country_code, $base_prefix_num_q, 0, $block_digits, true);
    $end_number_q   = build_full_number($country_code, $base_prefix_num_q, $pow_q - 1, $block_digits, true);

    // ✅ Assign into shared variables
    $start_str = $start_number_q;
    $end_str = $end_number_q;
    $base_national_prefix = (string)$base_prefix_num_q;
    $has_range = true;
    $country_name = $country_name_from_q ?? '';
    $derived_from_q = true;
}



// ---------- Build data for display (either from pretty range, or from IP default if blank) ----------
$country_name = $country_name ?? '';
$country_code = '';
$start_number = '';
$end_number = '';
$slug = '';
$page = ($page_param !== null && $page_param > 0) ? $page_param : 1;
$base_national_prefix = '';
$pow = intval(pow(10, $block_digits));
$error = null;

if ($has_range && $start_str !== null && $end_str !== null) {
    // Use the provided start & end strings (either from pretty URL or q-based derivation)
    $start_normalized = normalize_input($start_str);
    $end_normalized   = normalize_input($end_str);

    $digits_only_start = ltrim($start_normalized, '+');
    list($country_code, $national_remainder, $country_name_detected) = detect_country_code($digits_only_start, $cc_map);

    // prefer any country name found earlier (e.g. from q) but fall back to detected
    if (empty($country_name)) $country_name = $country_name_detected ?? '';

    // Derive block digits by comparing common prefix between start & end (best-effort)
    $s = str_pad($digits_only_start, max(strlen($digits_only_start), strlen(ltrim($end_normalized,'+'))), '0', STR_PAD_LEFT);
    $e = str_pad(ltrim($end_normalized,'+'), max(strlen($digits_only_start), strlen(ltrim($end_normalized,'+'))), '0', STR_PAD_LEFT);
    $common_prefix_len = 0;
    $total_len = max(strlen($s), strlen($e));
    for ($i = 0; $i < $total_len; $i++) {
        if (!isset($s[$i]) || !isset($e[$i])) break;
        if ($s[$i] === $e[$i]) $common_prefix_len++;
        else break;
    }
    //$block_digits = max(1, $total_len - $common_prefix_len);
    if ($block_digits > $max_block_digits) $block_digits = $max_block_digits;

    // base national prefix (digits after country code excluding variable tail)
    $national = $national_remainder;
    if (strlen($national) < $block_digits) $national = str_pad($national, $block_digits, '0', STR_PAD_LEFT);
    $base_national_prefix = substr($national, 0, max(0, strlen($national) - ($block_digits)));
//echo $base_national_prefix.'A<hr>';
    $pow = intval(pow(10, $block_digits));
    $start_var = ($page) * $pow;
    $end_var = $start_var + $pow - 1;
    // Use build_full_number but also preserve the exact start/end provided (for pretty visits we keep exact)
    // If start_str looks like a full number (starts with + or digits), keep our generated values for page display.
    $start_number = build_full_number($country_code, $base_national_prefix, $start_var, $block_digits, true);
    $end_number = build_full_number($country_code, $base_national_prefix, $end_var, $block_digits, true);
//echo $start_number.'B<hr>';
    // If we were visited via pretty URL, set slug accordingly to preserve canonical pretty path.
    if ($visited_pretty) {
        $slug = $pretty;
    } else {
        // Build slug from country name if available
        $slug = slugify_country($country_name ?: ($cc_map[$country_code] ?? 'country'));
    }
} else {
    // No range provided → try IP geolocation to show a local example
    $ip = client_ip();
    $geo = geo_lookup_by_ip($ip);
    if ($geo && isset($geo['countryCode'])) {
        $country_code = strtoupper($geo['countryCode']);
        $country_name = $geo['country'];
        // try to find matching dialing code in cc_map by matching country name or code
        $cc_found = null;
        foreach ($cc_map as $cc => $name) {
            if (stripos($name, $geo['country']) !== false) { $cc_found = $cc; break; }
        }
        if (!$cc_found) {
            $quick = ['US'=>'1','GB'=>'44','NG'=>'234','AU'=>'61','IN'=>'91','CA'=>'1'];
            $cc_upper = strtoupper($geo['countryCode']);
            if (isset($quick[$cc_upper])) $cc_found = $quick[$cc_upper];
        }
        if ($cc_found) {
            $country_code = $cc_found;
            $country_name = $cc_map[$cc_found] ?? $country_name;
            // build a basic example using default block_digits on national remainder '0'
            $national = '0'; // fallback minimal national number to build example
            if (strlen($national) < $block_digits) $national = str_pad($national, $block_digits, '0', STR_PAD_LEFT);
            $base_national_prefix = substr($national, 0, max(0, strlen($national) - $block_digits));
            $start_number = build_full_number($country_code, $base_national_prefix, 0, $block_digits, true);
            $end_number = build_full_number($country_code, $base_national_prefix, pow(10,$block_digits)-1, $block_digits, true);
            $slug = slugify_country($country_name);
        }
    }
}


$theUrlSlug = $slug . '/' . seo_friendly_range_slug($start_number, $end_number) . '/mobile-' . $raw_query_q . '/block-' . $block_digits . '/page-' . $page_param;
$seoUrl = "http://".htmlspecialchars($_SERVER['HTTP_HOST'] . ($slug ? '/phone-generator/' . $theUrlSlug  : ''  ));
		/*echo '<br>'.$start_str . '<hr>';
		echo $start_number .'<br>';
		echo $end_str .'<hr>';
		echo $end_number;*/
		
		
if ($pretty && $range) {
       if( preg_replace('/\D/', '', $start_str) !== preg_replace('/\D/', '', $start_number) && preg_replace('/\D/', '', $end_str)  !== preg_replace('/\D/', '', $end_number)){
	    //header("HTTP/1.1 404 Not Found");
        //header("Location: /404");
        //exit;	  


	   }		   
}

if ($raw_query_q){
	if(strtolower($country_name) === "unknown"){
	    //header("HTTP/1.1 404 Not Found");
        //header("Location: /404");
        //exit;	
	}
}


$try_number_dq = null;

// ✅ Pick one sample number from the JSON data (for the "Try:" link)
if (!empty($GLOBALS['country_json_data'])) {
    $data_json_a = $GLOBALS['country_json_data'];
    $country_code_json_a = $data_json_a['country_code'] ?? '';

    // pick first valid carrier that has prefixes and digit length
    foreach ($data_json_a['operators'] as $op) {
        $prefixes_json_a = $op['mobile_prefixes'] ?? [];
        $digits_json_a = intval($op['mobile_number_digits'] ?? 0);

        if (is_array($prefixes_json_a) && !empty($prefixes_json_a) && $digits_json_a > 0) {
            $samples_json_a = generate_sample_numbers($country_code_json_a, $prefixes_json_a, $digits_json_a, 1);
            if (!empty($samples_json_a)) {
                $try_number_dq = $samples_json_a[0];
                break;
            }
        }
    }
}

$try_number_dq = $try_number_dq ?? "+5016714000";

$try_start_dq = null;
$try_end_dq = null;
$page_dq = null;


if (!empty($try_number_dq)) {
    $info_dq = generate_number_range_info($try_number_dq);
    $try_start_dq = $info_dq['start'];
    $try_end_dq = $info_dq['end'];
    $page_dq = $info_dq['page'];
} else {
    // Fallback defaults if no valid number found
    $try_start_dq = '+5016714000';
    $try_end_dq = '+5016714999';
    $page_dq = 0;
}


// Example: http://localhost/.../page-2
// Remove any existing page-XXX from the URL
$baseUrl_PerPage = preg_replace('/page-\d+/', '', $seoUrl);

// Trim trailing slash (important)
$baseUrl_PerPage = rtrim($baseUrl_PerPage, '/');

// Detect current page number from URL
preg_match('/page-(\d+)/', $seoUrl, $match);
$currentPager = isset($match[1]) ? intval($match[1]) : 1;
$currentPg_Nav = ($page_param === 0) ? 10 : $currentPager;
