  <!-- OVERVIEW -->

	
<?php if (empty($start_number) && empty($end_number)): ?>

<?php include 'components/form.php'; ?>

<?php
// ✅ Display full carrier data
if (!empty($GLOBALS['country_json_data'])) {
?>
<?php
$data_json = $GLOBALS['country_json_data'];
$country_code_json = $data_json['country_code'] ?? '';
$country_name_json = $data_json['country'] ?? '';

echo "<header class='mb-4'>
        <h1 class='fw-bold text-primary'>
            {$country_name_json} ({$country_code_json}) – Mobile Operator Prefix Directory
        </h1>
        <p class='text-muted'>
            Complete list of mobile carriers, prefixes, phone number formats and network types in 
            {$country_name_json}. Updated automatically.
        </p>
      </header>";

// ★ JSON-LD STRUCTURED DATA FOR THE COUNTRY
echo '<script type="application/ld+json">' . json_encode([
    "@context" => "https://schema.org",
    "@type" => "Country",
    "name" => $country_name_json,
    "telephoneCountryCode" => $country_code_json
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';


// LOOP FOR OPERATORS
foreach ($data_json['operators'] as $op):

    $carrier_name_json = $op['carrier_name'] ?? 'Unknown Carrier';
    $brand_json = $op['brand'] ?? '';
    $prefixes_json = $op['mobile_prefixes'] ?? [];
    $network_type_json = $op['network_type'] ?? [];
    $notes_json = $op['notes'] ?? '';
    $digits_json = intval($op['mobile_number_digits'] ?? 0);

    // ★ NORMALIZER
    $processed_prefixes = [];
    if (is_array($prefixes_json)):
        foreach ($prefixes_json as $pfx):
            $pfx = trim($pfx);

            if (preg_match('/^(\d+)-(\d+)$/', $pfx, $m)):
                for ($i = intval($m[1]); $i <= intval($m[2]); $i++):
                    $processed_prefixes[] = (string)$i;
                endfor;
                continue;
            endif;

            if (stripos($pfx, 'x') !== false):
                $processed_prefixes[] = preg_replace_callback('/[xX]/', fn() => rand(0, 9), $pfx);
                continue;
            endif;

            $processed_prefixes[] = $pfx;
        endforeach;
    endif;

    $network_list = is_array($network_type_json)
        ? implode(', ', array_filter($network_type_json))
        : ($network_type_json ?: '—');

    // ★ OPERATOR BLOCK BEGINS
?>
<section class="mb-5 pb-3 border-bottom" 
         itemscope itemtype="https://schema.org/Telecom">
    
    <header class="mb-2">
        <h2 class="h4 fw-bold" itemprop="name"><?= htmlspecialchars($carrier_name_json); ?></h2>

        <?php if (!empty($brand_json)): ?>
            <p class="text-muted small" itemprop="brand">
                Brand: <?= htmlspecialchars($brand_json); ?>
            </p>
        <?php endif; ?>
    </header>

    <article>

        <p>
            <strong>Mobile Digits Length:</strong> 
            <span itemprop="numberOfDigits"><?= $digits_json; ?></span>
            <small>(excluding <?= htmlspecialchars($country_code_json); ?>)</small>
        </p>

        <!-- Prefixes -->
        <div class="mb-2">
            <strong>Prefixes:</strong>
            <ul class="small text-secondary">
<?php foreach ($processed_prefixes as $i => $p): ?>
    <li class="d-inline-block" itemprop="telephonePrefix">
        <?= htmlspecialchars($p) . ($i < count($processed_prefixes) - 1 ? ',' : ''); ?>
    </li>
<?php endforeach; ?>

            </ul>
        </div>

        <!-- Networks -->
        <div class="mb-2">
            <strong>Network Type(s):</strong>
            <ul class="small text-secondary">
<?php 
$networks = (array)$network_type_json;
$count = count($networks);

foreach ($networks as $i => $nt): ?>
    <li class="d-inline-block" itemprop="networkCoverage">
        <?= htmlspecialchars($nt) . ($i < $count - 1 ? ', ' : ''); ?>
    </li>
<?php endforeach; ?>
            </ul>
        </div>

        <?php if (!empty($notes_json)): ?>
            <p class="small text-muted" itemprop="description"><?= htmlspecialchars($notes_json); ?></p>
        <?php endif; ?>

    </article>

    <!-- ★ JSON-LD TELECOM OPERATOR STRUCTURED DATA -->
    <script type="application/ld+json">
    <?= json_encode([
        "@context" => "https://schema.org",
        "@type" => "Organization",
        "name" => $carrier_name_json,
        "brand" => $brand_json,
        "areaServed" => $country_name_json,
        "telephonePrefix" => $processed_prefixes,
        "description" => $notes_json,
        "numberOfDigits" => $digits_json
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
    </script>

    <!-- ★ SAMPLE NUMBERS -->
    <?php if (!empty($processed_prefixes) && $digits_json > 0): ?>

        <h3 class="h6 fw-semibold mt-3">Sample Numbers (30)</h3>
        <div class="row g-3">

            <?php
            $samples_json = generate_sample_numbers(str_replace('-', '', $country_code_json), $processed_prefixes, $digits_json, 30);

            foreach ($samples_json as $num_json):
                $info_num = generate_number_range_info($num_json);

                $start_num_Query = $info_num['start'];
                $end_num_Query = $info_num['end'];
                $page_num_Query = $info_num['page'];
                $Noplus_num_Query = preg_replace('/\D/', '', $num_json);

                $detailUrl = "http://localhost/phone-generator/{$country_slug}/{$start_num_Query}_to_{$end_num_Query}/mobile-{$Noplus_num_Query}/block-{$default_block_digits}/page-{$page_num_Query}";
            ?>

                <div class="col-sm-6 col-md-4 col-xl-3">
                    <article class="card number-card h-100" itemscope itemtype="https://schema.org/PhoneNumber">
                        <meta itemprop="telephone" content="<?= htmlspecialchars($num_json); ?>">

                        <div class="loader"></div>

                        <img src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/assets/image/samples.jpg"
                             class="card-img mx-auto"
                             alt="Sample phone number format for <?= htmlspecialchars($carrier_name_json); ?>"
                             loading="lazy">

                        <div class="card-overlay p-2">
                            <h6 class="fw-bold mb-2">
                                <a href="<?= $detailUrl; ?>"
                                   class="stretched-link text-decoration-none"
                                   itemprop="url">
                                    <?= htmlspecialchars($num_json); ?>
                                </a>
                            </h6>

                            <div class="btn-group btn-group-sm mt-2">
                                <button class="btn btn-outline-secondary copy-btn"
                                        data-number="<?= htmlspecialchars($num_json); ?>"
                                        aria-label="Copy phone number">
                                    Copy
                                </button>
                                <button class="btn btn-outline-success claim-btn"
                                        aria-label="Claim this number">
                                    Claim
                                </button>
                            </div>
                        </div>

                    </article>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php endforeach; ?>
<?php
} else {
	
// ✅ If no operator data found, list all available countries from /countries directory
$dir = dirname(__DIR__) . '/countries'; // adjust path if needed

if (is_dir($dir)) {
    $files = glob($dir . '/*.json');

    if (!empty($files)) {

echo '
    <h1 class="mt-4 mb-2">Countries and Their Mobile Network Data</h1>
    <h2 class="h5 text-muted mb-3">
        Showing supported countries, their mobile network operators, brands, and available phone number prefixes
    </h2>

    <p class="mb-4">
        This page provides a complete list of all countries for which we have mobile network data available. 
        Each country entry includes its telecommunications operators, their popular mobile brands, and the 
        total number of valid phone number prefixes used in that region. You can browse any country below 
        to explore detailed information used for phone number generation, validation, and carrier identification.
    </p>
';
        echo '<ol class="list-group list-group-numbered">';

        foreach ($files as $file) {
            $basename = basename($file);
            $slug = pathinfo($basename, PATHINFO_FILENAME);

            // Skip unwanted files
            if (preg_match('/^(0|index)$/i', $slug)) continue;

            $json_content = file_get_contents($file);
            $data = json_decode($json_content, true);

            // Country name
            if (json_last_error() === JSON_ERROR_NONE && isset($data['country'])) {
                $country_name = htmlspecialchars($data['country']);
            } else {
                $country_name = ucfirst($slug);
            }
            if (json_last_error() === JSON_ERROR_NONE && isset($data['country_code'])) {
                $country_dialcode = htmlspecialchars($data['country_code']);
            } else {
                $country_dialcode = "+00";
            }

            // ----------------------------------------
            // Extract operator brand list + prefix count
            // ----------------------------------------
            $brands = [];
            $total_prefixes = 0;

            if (!empty($data['operators']) && is_array($data['operators'])) {
                foreach ($data['operators'] as $op) {

                    // Brand list
                    if (!empty($op['brand'])) {
                        $brands[] = htmlspecialchars($op['brand']);
                    }

                    // Prefix list
                    if (!empty($op['mobile_prefixes']) && is_array($op['mobile_prefixes'])) {
                        $total_prefixes += count($op['mobile_prefixes']);
                    }
                }
            }

            // Convert array to readable format
            $brand_list = (!empty($brands))
                ? implode(', ', $brands)
                : 'No known brands';

            echo '
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div class="ms-2 me-auto">
                    <div class="fw-bold">
                        <a href="/phone-generator/' . $slug . '">
                            ' . $country_name . ' '.$country_dialcode.'
                        </a>
                    </div>
                    ' . $brand_list . '
                </div>
                <span class="badge text-bg-primary rounded-pill">'
                    . $total_prefixes . 
                '</span>
            </li>';
        }

        echo "</ol>";

    } else {
        echo "<p>No country JSON files found in /countries directory.</p>";
    }
} else {
    echo "<p>Countries directory not found.</p>";
}


}
?>


<?php else: ?>

  <!-- Main Layout -->
  <div class="row print-area" id="printArea">
  <!-- Main Grid Area -->
  <div id="mainArea" class="col-lg-9 position-relative transition-all">


	<!-- Floating Options Button (left side) -->
<button id="toggleOptionsBtn" class="toggle-options-btn btn btn-secondary shadow-lg no-print"
        aria-label="Open number generator options"
        title="Open Options Panel">
  Options
</button>
<!-- Floating Options Panel (left side) -->
<?php
 require("components/option-panel.php");
?>



      <div id="numberCarousel" class="carousel slide" data-bs-ride="false" data-bs-touch="true">
	  
        <div class="carousel-inner">
          <?php
          $total = 1000;
          $per_group = 100;
          $groups = ceil($total / $per_group);

          for ($g = 1; $g <= $groups; $g++) {
            $active = $g === 1 ? 'active' : '';
            echo '<div class="carousel-item '.$active.'">';
            echo '<h5 class="batch-title small">Batch '.$g.' <span class="text-muted">-</span> <span class="text-dark">Page '.$currentPg_Nav.'</span></h5>';
            echo '<div class="number-grid row mx-auto">';

            $start = ($g - 1) * $per_group + 1;
            $end = min($start + $per_group - 1, $total);

            for ($i = $start; $i <= $end; $i++) {
			$varIndex = ($page) * $pow + $i;
              $number = build_full_number($country_code, $base_national_prefix, $varIndex, $block_digits, true);
			  $num_no_plus = preg_replace('/\D/', '', $number);
            $numberQueried = ($num_no_plus == $raw_query_q);
            $cardClass = $numberQueried ? "border border-success border-1" : "";
            $info_num = generate_number_range_info($number);
            $start_num_Query = $info_num['start'];
            $end_num_Query = $info_num['end'];
            $page_num_Query = $info_num['page'];
            $Noplus_num_Query = preg_replace('/\D/', '', $number);		
			$country_slug = normalize_country_name($country_name);
			
              echo '

<div class="number-card-wrapper col-12 col-md-6 col-lg-6">
  <div class="number-card h-100 card '.$cardClass.'" data-phone="'.$num_no_plus.'">
  
    <div class="loader"></div>

    <!-- Network badge -->
<div class="network-badge">
  <img src="'.rtrim(dirname($_SERVER['SCRIPT_NAME']), '/').'/assets/image/logos.jpg" class="logo-img rounded shadow"> <span class="biz-name">business name</span>
</div>
<!-- Dropdown (hidden by default) -->
<div class="network-dropdown shadow ">
<button class="nd-close btn bg-info-subtle btn-sm p-0 px-1"><i class="bi bi-x-lg text-danger"></i></button>

  <div class="nd-content"></div>
</div>
    <!-- New or Premium badge -->
    <div class="tag-badge tag-awaits">AWAITS</div>

    <img src="'.rtrim(dirname($_SERVER['SCRIPT_NAME']), '/').'/assets/image/samples.jpg" class="card-img" alt="Phone number sample display card" loading="lazy">



    <div class="card-overlay">
      <h6 class="copy-btn" style="cursor: pointer;" aria-label="phone number '.htmlspecialchars($number) .'" title="'.htmlspecialchars($number).'" data-number="'.htmlspecialchars($number).'">'.htmlspecialchars($number) .'</h6>
    </div>

    <!-- Pulse claim button -->
    <button onclick=openClaimModal('.htmlspecialchars($number).'); class="claim-btn" aria-label="Claim phone number '.htmlspecialchars($number).'" data-fullphone="'.htmlspecialchars($number).'"><i class="bi bi-plus"></i></button>
<div class="bg-dark text-white p-2 d-flex justify-content-between align-items-center">

    <!-- LEFT: Rating badge -->
    <div class="rating-badge d-flex align-items-center gap-1">
        <i class="bi bi-star"></i><i class="bi bi-star"></i>
		<i class="bi bi-star"></i><i class="bi bi-star"></i>
		<i class="bi bi-star"></i>
    </div>

    <!-- RIGHT: Verify badge -->
    <div class="verify-badge default small">
        Unclaimed
    </div>

</div>

  </div>
</div>

';
            }

            echo '</div>'; // .row
            echo '</div>'; // .carousel-item
          }
          ?>
        </div>

        <!-- Carousel Controls (floating top-right inside col-lg-9) -->
        <button class="carousel-control-prev d-none" type="button" data-bs-target="#numberCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next d-none" type="button" data-bs-target="#numberCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
		
<!-- Floating Window-Edge Controls -->
<button class="carousel-floating-global left" type="button" data-bs-target="#numberCarousel" data-bs-slide="prev">
  <i class="bi bi-chevron-left"></i>
</button>

<button class="carousel-floating-global right" type="button" data-bs-target="#numberCarousel" data-bs-slide="next">
  <i class="bi bi-chevron-right"></i>
</button>		
		
      </div>

    </div>

<!-- Sidebar -->
<?php require("components/side-bar.php"); ?>

  </div>
      <!-- Floating vertical toggle button -->
    <button id="toggleSidebarBtn" class="toggle-sidebar-btn btn btn-primary no-print">
      Close About This Numbers
    </button>




<?php endif; ?>