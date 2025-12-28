  <!-- FORM -->
  

    <!-- Search -->
  <form class="card mb-4 shadow-sm p-2" method="get" action="/phone-generator/">


      <!-- Search Input -->
<div class="row mb-3">
      <div class="col-7">
        <label class="form-label fw-semibold small">Phone Number</label>
        <input
          class="form-control"
          name="q"
          type="text"
          placeholder="<?= format_mobile_number($try_number_dq) .' or '. format_mobile_number($try_end_dq); ?>"
          value="<?= htmlspecialchars($raw_query_q ?? '') ?>"
          required
        />
      </div>


      <!-- Block Digits -->

      <div class="col-3">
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
      <div class="col-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary">
          Search
        </button>
      </div>
</div>

  </form>

  <!-- When no range detected -->
  <div class="alert alert-secondary">
    <em>Try:
      <?php if ($try_number_dq): ?>
        <a href="/phone-generator/?q=<?= urlencode($try_number_dq) ?>" class="text-primary fw-bold">
          <?= htmlspecialchars($try_number_dq) ?>
        </a>
      <?php endif; ?>
      or type a similar one in the Phone Number input above.
    </em>
  </div>