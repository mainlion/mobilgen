<div id="sidebar" class="shadow-lg bg-white">

  <!-- Fixed Top Header -->
  <div class="sticky-top d-flex justify-content-between align-items-center border-bottom p-2">
    <h5 class="mb-0 small">About Number</h5>
    <button id="closeSidebarBtn" class="btn btn-close"></button>
  </div>

  <!-- Scrollable Content -->
  <div class="sidebar-body container-fluid">
<h2 class="h5 fw-bold" aria-label="About this country's phone number format">
  About <?= htmlspecialchars($country_name) ?>
  <?php if (!empty($flag_url)): ?>
    <img src="<?= htmlspecialchars($flag_url) ?>" 
         alt="<?= htmlspecialchars($country_name) ?> country flag" 
         width="30" 
         class="me-2">
  <?php endif; ?>
  (+<?= htmlspecialchars($country_code) ?>)
</h2>
<p><strong>Country dialcode:</strong> <a href="/phone-generator/<?= normalize_country_name($country_name); ?>"><?= htmlspecialchars($country_name . (!empty($country_code) ? " (+" . $country_code . ")" : '')) ?></a></p>
<p class="alert alert-info border-start border-3">
  <small>
    <strong>Showing:</strong>
    1,000 generated phone numbers — range 
    <?= htmlspecialchars($start_number) ?> 
    to 
    <?= htmlspecialchars($end_number) ?>
    <?= ($page_param === 0) ? "(home page)" : "(page " . intval($page) . ")" ?>
  </small>
</p>
<p><strong>Base national prefix (keeps):</strong> <?php echo htmlspecialchars($base_national_prefix ?: '—') ?> <small> (we vary last <?php echo $block_digits ?> digits)</small></p>

      <?php
      if (!empty($GLOBALS['country_json_data'])) {
          $data_json = $GLOBALS['country_json_data'];
          foreach ($data_json['operators'] as $op) {
              $carrier_name_json = $op['carrier_name'] ?? 'Unknown Carrier';
              $brand_json = $op['brand'] ?? '';
              $prefixes_json = implode(', ', $op['mobile_prefixes'] ?? []);
              $network_type_json = implode(', ', $op['network_type'] ?? []);
              $notes_json = $op['notes'] ?? '';

echo "<div class='mb-3'>
        <strong>{$carrier_name_json}</strong>
        " . (!empty($brand_json) ? " ({$brand_json})" : "") . "
        <br><small>Prefixes: {$prefixes_json}</small>
        <br><small>Network: {$network_type_json}</small>
        <br><em>{$notes_json}</em>
      </div>";
	  
          }
      }
      ?>
  </div>
</div>
