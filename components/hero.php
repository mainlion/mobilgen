<!-- ============================
     MAIN PAGE HEADER
=============================== -->
<div class="row py-3 border-bottom bg-white mb-3 align-items-center">
  
  <!-- Left: Page Title & Subtitle -->
  <div class="col">
      <h1 class="mb-0 display-5">
          <a href="/phone-generator" class="text-decoration-none text-dark">
              Number Board
          </a>
      </h1>
      <p class="text-muted mb-0">
          <small>Your mobile contact generator & validator</small>
      </p>
  </div>

  <?php if ($raw_query_q): ?>

  <?php
      // page logic already defined by you:
      $prev_page   = $currentPg_Nav - 1;
      $next_page   = $currentPg_Nav + 1;
      $next_pg     = ($next_page === 10) ? 0 : $next_page;
      $next_pageTxt = $next_page;

      if (!empty($_GET['q'])) {
          $raw_q = urlencode($_GET['q']);
          $prev_url = '?q=' . $raw_q . '&block_digits=' . intval($block_digits) . '&page=' . $prev_page;
          $next_url = '?q=' . $raw_q . '&block_digits=' . intval($block_digits) . '&page=' . $next_pg;
      } else {
          $prev_url = updatePageNumber($seoUrl, $prev_page);
          $next_url = updatePageNumber($seoUrl, $next_pg);
      }
  ?>

  <!-- Right: Pagination Controls -->
  <div class="col-auto pager no-print">
      <div class="d-flex align-items-center gap-2">

      <!-- Previous Page -->
      <?php if ($currentPg_Nav > 1): ?>
          <a href="<?= htmlspecialchars($prev_url); ?>"
             class="btn btn-sm btn-outline-secondary shadow-sm d-flex align-items-center"
             rel="prev"
             aria-label="Go to previous page (Page <?= $prev_page; ?>)"
             title="Previous Page: <?= $prev_page; ?>">
              <i class="bi bi-chevron-left me-1"></i>
              Pg <?= $prev_page; ?>
          </a>
      <?php endif; ?>

      <!-- Next Page -->
      <?php if ($currentPg_Nav < 10): ?>
          <a href="<?= htmlspecialchars($next_url); ?>"
             class="btn btn-sm btn-outline-primary shadow-sm d-flex align-items-center"
             rel="next"
             aria-label="Go to next page (Page <?= $next_pageTxt; ?>)"
             title="Next Page: <?= $next_pageTxt; ?>">
              Pg <?= $next_pageTxt; ?>
              <i class="bi bi-chevron-right ms-1"></i>
          </a>
      <?php endif; ?>

      </div>
  </div>

  <?php endif; ?>
</div>


<?php if ($raw_query_q): ?>
<div id="stickyHeader" 
     class="sticky-top bg-white border rounded-bottom shadow-sm py-2 d-none m-0 mx-auto">

    <div class="container-fluid d-flex justify-content-between align-items-center">

        <h6 id="stickyBatchTitle" 
            class="mb-0 fw-semibold text-primary small text-start flex-grow-1">
        </h6>

        <div class="d-flex align-items-center gap-2">

            <?php if ($currentPg_Nav > 1): ?>
                <a href="<?= htmlspecialchars($prev_url); ?>"
                   class="btn btn-sm btn-outline-secondary shadow-sm d-flex align-items-center"
                   rel="prev"
                   aria-label="Go to previous page (Page <?= $prev_page; ?>)"
                   title="Previous page: <?= $prev_page; ?>">
                    <i class="bi bi-chevron-left me-1"></i>
                    Pg <?= $prev_page; ?>
                </a>
            <?php endif; ?>

            <?php if ($currentPg_Nav < 10): ?>
                <a href="<?= htmlspecialchars($next_url); ?>"
                   class="btn btn-sm btn-outline-primary shadow-sm d-flex align-items-center"
                   rel="next"
                   aria-label="Go to next page (Page <?= $next_pageTxt; ?>)"
                   title="Next page: <?= $next_pageTxt; ?>">
                    Pg <?= $next_pageTxt; ?>
                    <i class="bi bi-chevron-right ms-1"></i>
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php endif; ?>
