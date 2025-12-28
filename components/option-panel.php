<!-- BACKDROP OVERLAY -->
<div id="optionsOverlay">
<!-- OPTIONS PANEL -->
<div id="optionsPanel" class="options-panel no-print">

  <!-- Header -->
  <div class="panel-header d-flex justify-content-between align-items-center p-2">
    <h5 class="mb-0 fw-bold">Options</h5>
    <button id="closeOptions" class="btn btn-sm btn-close"></button>
  </div>

  <!-- Scrollable Content -->
  <div class="options-body container-fluid">
    
    <!-- Search -->
  <form class="card mb-4 shadow-sm p-2" method="get" action="/phone-generator/">


      <!-- Search Input -->
<div class="row mb-3">
      <div class="col-12">
        <label class="form-label fw-semibold small">Phone Number</label>
        <input
          class="form-control"
          name="q"
          type="text"
          placeholder="<?= format_mobile_number($try_number_dq) .' or '. format_mobile_number($try_end_dq); ?>"
          value="<?= htmlspecialchars($raw_query_q ?? '') ?>"
  aria-label="Phone number to generate or validate"
  title="Enter a phone number to generate or search its valid range"
          required
        />
      </div>
</div>

      <!-- Block Digits -->
<div class="row">
      <div class="col-8">
        <label class="form-label fw-semibold small">Block Digits</label>
        <input
          class="form-control"
          name="block_digits"
          type="number"
          min="1"
          max="<?= $max_block_digits ?>"
          value="<?= intval($block_digits) ?>"
        />
      </div>

      <!-- Submit Button (Left Aligned Always) -->
      <div class="col-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary">
          Search
        </button>
      </div>
</div>

  </form>
  <!-- When no range detected -->
  <div class="alert alert-secondary small">
    <em>Try:
      <?php if ($try_number_dq): ?>
        <a href="/phone-generator/?q=<?= urlencode($try_number_dq) ?>" class="text-primary fw-bold">
          <?= htmlspecialchars($try_number_dq) ?>
        </a>
      <?php endif; ?>
      or type a similar one in the Phone Number input above.
    </em>
  </div>

    <!-- Pagination Buttons -->
    <div class="mb-3 pager no-print">
      <label class="form-label small text-muted">pages</label><br>
      <div class="horizontal-scroll">
        <div class="scroll-inner">
<?php for ($i = 1; $i <= 10; $i++): 

    // If it's page 10, rewrite the link to page-0
    $actualPage = ($i === 10) ? 0 : $i;

    // Build link
    $pageLinker = $baseUrl_PerPage . '/page-' . $actualPage;

    // Active class logic
    $btnClass = ($i === $currentPager)
        ? 'btn-primary'
        : 'btn-outline-primary';
?>
    <a href="<?= htmlspecialchars($pageLinker); ?>" 
       class="btn btn-sm <?= $btnClass ?> shadow-sm"
   title="View page <?= $i ?> of generated phone numbers"
   aria-label="Pagination link for page <?= $i ?>">
       <?= $i; ?>
    </a>

<?php endfor; ?>


        </div>
      </div>
	</div>
	
<!-- Share Section -->
<div class="mb-3">
  <label class="form-label small text-muted">Share</label>

  <div class="card p-3 shadow-sm">

    <!-- FLEX COLUMN ALWAYS ON SMALL SCREENS -->
    <div class="d-flex flex-column gap-2">

      <!-- URL FIELD (ALWAYS FULL WIDTH) -->
      <div class="input-group input-group-sm w-100">
        <span class="input-group-text bg-light">
          <i class="bi bi-link-45deg"></i>
        </span>

        <a id="shareUrl"
           href="<?= $seoUrl; ?>"
           target="_blank"
           class="form-control text-truncate small"
   aria-label="Shareable link for this phone number range"
   title="Open shareable URL in a new tab"
           >
           <?= $seoUrl; ?>
        </a>
      </div>

      <!-- BUTTON GROUP (WRAPS AUTOMATICALLY) -->
      <div class="d-flex flex-wrap gap-2">

        <!-- Copy -->
        <button onclick="copyShare()"
                class="btn btn-outline-primary btn-sm d-flex align-items-center" 
        aria-label="Copy share URL"
        title="Copy shareable link">
          <i class="bi bi-clipboard me-1"></i> Copy
        </button>

        <!-- Twitter -->
        <a class="btn btn-outline-info btn-sm d-flex align-items-center"
           target="_blank"
           rel="noopener"
   title="Share this phone range on Twitter"
   aria-label="Share on Twitter" 
           href="https://twitter.com/intent/tweet?text=Phone%20range:%20<?= $theUrlSlug; ?>">
          <i class="bi bi-twitter me-1"></i> Tweet
        </a>

        <!-- WhatsApp -->
        <a class="btn btn-outline-success btn-sm d-flex align-items-center"
           target="_blank"
           rel="noopener"
   aria-label="Share via WhatsApp"
   title="Share on WhatsApp"
           href="https://wa.me/?text=<?= urlencode($seoUrl); ?>">
          <i class="bi bi-whatsapp me-1"></i> WhatsApp
        </a>

        <!-- Facebook -->
        <a class="btn btn-outline-primary btn-sm d-flex align-items-center"
           target="_blank"
           rel="noopener" 
   aria-label="Share on Facebook"
   title="Share on Facebook"
           href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($seoUrl); ?>">
          <i class="bi bi-facebook me-1"></i> Facebook
        </a>

      </div>

    </div>

  </div>
</div>



    <!-- Export Buttons -->
    <div class="mb-5">
      <label class="form-label small text-muted">Export</label><br>

    <div class="export-actions">
      <a href="<?= htmlspecialchars($seoUrl . '?export=csv') ?>" 	  
   title="Download CSV export of this phone number range"
   aria-label="Export phone numbers to CSV"
	  ><button class="btn btn-outline-primary btn-sm" type="button">CSV</button></a>
      <a href="<?= htmlspecialchars($seoUrl . '?export=vcf') ?>" 
   title="Download VCF export of this phone number range"
   aria-label="Export phone numbers to VCF"><button class="btn btn-outline-success btn-sm" type="button">VCF</button></a>
      <a href="<?= htmlspecialchars($seoUrl . '?export=excel') ?>" 
   title="Download Excel export of this phone number range"
   aria-label="Export phone numbers to Excel"><button class="btn btn-outline-warning btn-sm" type="button">Excel</button></a>
      <a href="<?= htmlspecialchars($seoUrl . '?export=word') ?>" 
   title="Download Word export of this phone number range"
   aria-label="Export phone numbers to Word"><button class="btn btn-outline-secondary btn-sm" type="button">Word</button></a>
      <button onclick="window.print()" class="btn btn-outline-danger btn-sm" 
        title="Print this number range as PDF"
        aria-label="Print to PDF">PDF</button>
    </div>
    </div>


  </div>
</div>
</div>