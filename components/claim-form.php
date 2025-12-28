<div id="claimModalOverlay" class="claim-modal-overlay">
  <div id="claimModal" class="claim-modal">
        <button type="button" class="close-btn" id="closeClaimBtn">
		  <i class="bi bi-x-lg"></i>
		</button>
    <h2 id="claimModalTitle"></h2>

<form id="claimForm">
<input type="hidden" id="claimPhone" name="phone">
  <!-- STEP INDICATOR -->
<div class="progress-wrapper">
  <div class="progress-bar">
    <div class="progress-fill" id="progressFill"></div>
  </div>
  <span class="progress-text" id="progressText">Step 1 of 3</span>
</div>


  <!-- ================= STEP 1 ================= -->
  <div class="form-step active">
    <h3 class="text-primary">Business Nomenclature</h3>

    <label>Business Name</label>
    <input type="text" name="business_name" required>
	
    <label>Main  Category</label>
	<div class="input-with-suggest">
	  <input type="text" id="categoryInput" name="category" autocomplete="off" required>
	  <div id="categorySuggest" class="category-suggest"></div>
	</div>

    <label>Brief Description</label>
    <textarea placeholder="Briefly describe your business" name="business_description" required></textarea>

  </div>

  <!-- ================= STEP 2 ================= -->
  <div class="form-step">
    <h3>Other Contact Info</h3>

    <label>Location</label>
    <input type="text" name="location" required>

    <label>Email</label>
    <input type="email" name="email" required>
  </div>

  <!-- ================= STEP 3 ================= -->
  <div class="form-step">
    <h3>Visual Representation</h3>

    <div class="upload-grid">
      <div class="upload-card" data-input="webInput">
        <span>Main Web Image</span>
        <img id="webPreview" hidden>
        <small class="view-btn" hidden>View</small>
      </div>

      <div class="upload-card" data-input="logoInput">
        <span>Logo Image</span>
        <img id="logoPreview" hidden>
        <small class="view-btn" hidden>View</small>
      </div>

	<div class="upload-card" data-input="printInput">
	  <div class="file-icon">📄</div>
	  <span>Print File</span>
	  <img id="printPreview" hidden>
	  <small class="view-btn" hidden>View</small>
	</div>

    </div>

    <!-- actual inputs -->
<!-- actual inputs -->
<input type="file" id="webInput" name="web_image" accept="image/*" hidden>
<input type="file" id="logoInput" name="logo_image" accept="image/*" hidden>
<input type="file" id="printInput" name="print_file" accept="image/*,.pdf" hidden>

  </div>


<!-- ================= STEP 4 ================= -->
<div class="form-step">
  <h3>Phone Verification</h3>
  
<div id="pinInstructionAlert" class="pinInstructionAlert"></div>
<ul class="nav nav-tabs border-0" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active small" id="instruction-tab" data-bs-toggle="tab" data-bs-target="#instruction-tab-pane" type="button" role="tab" aria-controls="instruction-tab-pane" aria-selected="true">Instructions</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link small" id="example-tab" data-bs-toggle="tab" data-bs-target="#example-tab-pane" type="button" role="tab" aria-controls="example-tab-pane" aria-selected="false">Example: <small>Illustrations</small></button>
  </li>

</ul>
<div class="tab-content" id="myTabContent">
  <div class="tab-pane fade show active" id="instruction-tab-pane" role="tabpanel" aria-labelledby="instruction-tab" tabindex="0">
	<div id="pinInstruction" class="pinInstruction"></div>
  </div>
  <div class="tab-pane fade" id="example-tab-pane" role="tabpanel" aria-labelledby="example-tab" tabindex="0">
	<div id="pinInstructionExample" class="text-muted pin-instruction-example"> </div>
  </div>
</div>

<input type="hidden" name="verificationId" id="verificationId">
<div class="my-3 shadow rounded p-2">
  <label class="text-success">Verification PIN</label>
  <input type="text" name="enteredPin" id="enteredPin" placeholder="Enter pin here" maxlength="4" inputmode="numeric">
	  <div class="text-danger fw-semibold mt-2">
	  ⏳ Expires in <span id="timer">--:--</span>
	  </div>

</div>
</div>

  <!-- ================= ACTIONS ================= -->
  <div class="modal-actions border-top border-primary border-0 rounded">
    <button type="button" class="modal-btn cancel mt-2 shadow" id="prevBtn">Back</button>
    <button type="button" class="modal-btn submit mt-2 shadow" id="nextBtn">Next</button>
  </div>
</form>


  </div>
</div>
