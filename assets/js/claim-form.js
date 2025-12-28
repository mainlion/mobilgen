

function formatPinStep(stepText) {
  if (
    !stepText.includes("Enter the") ||
    !stepText.includes("digits in that order as your PIN")
  ) {
    // ⛔ Not the PIN step → return as-is
    return stepText;
  }

  // Extract whatever {$list} became (e.g. "1ᵗʰ, 4ᵗʰ, 6ᵗʰ, 7ᵗʰ")
  const match = stepText.match(/Enter the (.+?) digits in that order as your PIN/i);
  if (!match) return stepText;

  const list = match[1];

  const badges = list
    .split(",")
    .map(item => item.trim())
    .map(item => `<span class="badge bg-primary me-1">${item}</span>`)
    .join("");

  return `Enter the ${badges} digits in that order as your PIN`;
}


function reloadNumberCard(phone) {
  const raw = phone.replace(/\D+/g, "");

  const card = document.querySelector(`.number-card[data-phone="${raw}"]`);
  if (!card) {
    console.warn("Card not found for:", raw);
    return;
  }

  // reset so IntersectionObserver can refetch
  card.classList.remove("loaded");

  const loader = card.querySelector(".loader");
  const img = card.querySelector("img.card-img");

  const name = card.querySelector(".biz-name");
  const tag = card.querySelector(".tag-badge");
  const priceRibbon = card.querySelector(".price-ribbon");

  if (loader) loader.style.display = "block";
  if (img) img.style.opacity = "0.3";

  if (name) name.textContent = "Loading...";
  if (tag) tag.textContent = "Loading...";
  if (priceRibbon) priceRibbon.textContent = "₦...";

  // re-trigger lazy loader
  if (window.observer) {
    window.observer.observe(card);
  }
}


let pinTimerInterval = null;

function startPinTimer(expiresAt) {
  const timerEl = document.getElementById("timer");
  if (!timerEl) return;

  // Clear previous timer if any
  if (pinTimerInterval) {
    clearInterval(pinTimerInterval);
    pinTimerInterval = null;
  }

  const expiryTime = new Date(expiresAt).getTime();

  function updateTimer() {
    const now = Date.now();
    const diff = expiryTime - now;

    if (diff <= 0) {
      clearInterval(pinTimerInterval);
      pinTimerInterval = null;

      timerEl.textContent = "Expired";
      timerEl.classList.add("text-danger");

      isVerifyingPin = false;
      verificationId = null;

      showToast("Verification PIN has expired. Please request again.", "error");

      document.getElementById("nextBtn").textContent = "Next";
      return;
    }

    const minutes = Math.floor(diff / 60000);
    const seconds = Math.floor((diff % 60000) / 1000);

    timerEl.textContent =
      `${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
  }

  updateTimer(); // run immediately
  pinTimerInterval = setInterval(updateTimer, 1000);
}

/* -------------------------------------------------------
   OPEN CLAIM MODAL WHEN A CLAIM BUTTON IS CLICKED
---------------------------------------------------------*/
document.addEventListener("click", function (e) {
  const btn = e.target.closest(".claim-btn");
  if (btn) {
    const phone = btn.dataset.fullphone;
    openClaimModal(phone);
  }
});

/* -------------------------------------------------------
   OPEN MODAL
---------------------------------------------------------*/
function openClaimModal(phoneNumber) {
  const overlay = document.getElementById("claimModalOverlay");
  const phoneField = document.getElementById("claimPhone");
  const title = document.getElementById("claimModalTitle");

  title.textContent = `Claim Business for ${phoneNumber}`;
  phoneField.value = phoneNumber;

  overlay.style.display = "flex";
  document.body.style.overflow = "hidden";
}

/* -------------------------------------------------------
   CLOSE MODAL
---------------------------------------------------------*/
function closeClaimModal() {
  document.getElementById("claimModalOverlay").style.display = "none";
  document.body.style.overflow = "";
}

// dedicated CLOSE button
document.getElementById("closeClaimBtn").addEventListener("click", closeClaimModal);

/* -------------------------------------------------------
   MULTI-STEP FORM LOGIC
---------------------------------------------------------*/
let step = 0;
const steps = document.querySelectorAll(".form-step");
const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");

const progressFill = document.getElementById("progressFill");
const progressText = document.getElementById("progressText");
const nextBtnOriginalHTML = nextBtn.innerHTML;

function setNextBtnLoading(isLoading, text = "Loading...") {
  if (!nextBtn) return;

  if (isLoading) {
    nextBtn.disabled = true;
    nextBtn.innerHTML = `
      <div class="d-flex align-items-center justify-content-center gap-2">
        <strong role="status">${text}</strong>
        <div class="spinner-border spinner-border-sm" aria-hidden="true"></div>
      </div>
    `;
  } else {
    nextBtn.disabled = false;
	if (step === 3){
		nextBtn.innerHTML = "Verify";
	} else {
		nextBtn.innerHTML = nextBtnOriginalHTML;
	}
  }
}

function updateRequiredFields() {
  steps.forEach((stepEl, i) => {
    const inputs = stepEl.querySelectorAll("input");

    inputs.forEach(input => {
      if (i === step) {
        input.setAttribute("required", "");
      } else {
        input.removeAttribute("required");
      }
    });
  });
}

function updateStep() {
  steps.forEach((s, i) => s.classList.toggle("active", i === step));

  const percent = ((step + 1) / steps.length) * 100;
  progressFill.style.width = percent + "%";
  progressText.textContent = `Step ${step + 1} of ${steps.length}`;

  prevBtn.style.display = step === 0 ? "none" : "inline-block";
  nextBtn.textContent = step === steps.length - 1 ? "Submit" : "Next";
  
  updateRequiredFields();
}

nextBtn.onclick = () => {
  if (nextBtn.disabled) return; // ⛔ prevent double click

  setNextBtnLoading(true);

  const currentStepInputs =
    steps[step].querySelectorAll("input[required], textarea[required]");

  for (const input of currentStepInputs) {
    if (!input.value.trim()) {
      input.focus();
      input.style.borderColor = "red";

      const label =
        input.closest("div")?.querySelector("label")?.innerText ||
        input.previousElementSibling?.innerText ||
        input.name ||
        "A required field";

      showToast(`${label} is required`, "error");
      setNextBtnLoading(false); // 🔄 restore button
      return;
    } else {
      input.style.borderColor = "";
    }
  }

  // 🔐 STEP 2 → Request PIN
  if (step === 2 && !isVerifyingPin) {
    document.getElementById("claimForm").requestSubmit();
    return;
  }

  // 🔐 STEP 3 → Verify PIN
  if (step === 3 && isVerifyingPin) {
    document.getElementById("claimForm").requestSubmit();
    return;
  }

  // Normal navigation
  if (step < steps.length - 1) {
    step++;
    updateStep();
  }

  setNextBtnLoading(false); // 🔄 restore button
};




prevBtn.onclick = () => {
  if (step > 0) {
    step--;
    updateStep();
  }
};

updateStep();

/* -------------------------------------------------------
   FILE UPLOADS + PREVIEWS
---------------------------------------------------------*/
document.querySelectorAll(".upload-card").forEach(card => {
  const input = document.getElementById(card.dataset.input);
  const img = card.querySelector("img");
  const view = card.querySelector(".view-btn");
  const icon = card.querySelector(".file-icon");

  card.addEventListener("click", () => input.click());

  input.onchange = () => handleFile(input.files[0]);

  function handleFile(file) {
    if (!file) return;

    icon && (icon.style.display = "none");
    view.hidden = false;

    if (file.type.startsWith("image/")) {
      img.src = URL.createObjectURL(file);
      img.hidden = false;
    } else if (file.type === "application/pdf") {
      img.hidden = true;
      icon.textContent = "📄 PDF";
      icon.style.display = "block";
    }
  }

  view.onclick = (e) => {
    e.stopPropagation();
    if (!input.files[0]) return;
    window.open(URL.createObjectURL(input.files[0]), "_blank");
  };
});

/* -------------------------------------------------------
   AJAX SUBMISSION
--------------------------------------------------------- */
let verificationId = null;
let isVerifyingPin = false;

document.getElementById("claimForm").addEventListener("submit", async function (e) {
  e.preventDefault();

  const API_ROOT = window.APP_CONFIG.API_ROOT;
  const submitBtn = document.getElementById("nextBtn");

  try {
    setNextBtnLoading(true);

    const webFile   = document.getElementById("webInput")?.files[0];
    const logoFile  = document.getElementById("logoInput")?.files[0];
    const printFile = document.getElementById("printInput")?.files[0];

    if (!isVerifyingPin && (!webFile || !logoFile || !printFile)) {
      showToast("Please select all required files", "error");
      setNextBtnLoading(false);
      return;
    }

    if (step === 3 && !isVerifyingPin) {
      showToast("Please wait for verification call first", "error");
      setNextBtnLoading(false);
      return;
    }

    const formData = new FormData(this);

    /* -----------------------------------------
       🔐 VERIFY PIN REQUEST
    ------------------------------------------ */
    if (isVerifyingPin) {
      formData.append("action", "VERIFY_PIN");
      formData.append("verificationId", verificationId);
    }

    const res = await fetch(`${API_ROOT}/claim-number.php`, {
      method: "POST",
      body: formData
    });

    const raw = await res.text();
    console.log("RAW RESPONSE:", raw);

    let data;
    try {
      data = JSON.parse(raw);
    } catch (err) {
      showToast("Server returned invalid response", "error");
      setNextBtnLoading(false);
      return;
    }

    if (!data.success) {
      showToast(data.message || _toggle("Request failed"), "error");
      setNextBtnLoading(false);
      return;
    }

    /* -----------------------------------------
       🔁 REQUEST PIN
    ------------------------------------------ */
    if (data.action === "REQUEST_PIN") {
      verificationId = data.verificationId;

      document.getElementById("verificationId").value = verificationId;

      isVerifyingPin = true;

      const container = document.getElementById("pinInstruction");
      const alertInstruction = document.getElementById("pinInstructionAlert");
      const containerExample = document.getElementById("pinInstructionExample");

      const { intro, steps, example } = data.instruction;

      const highlightDigits = (number, positions) =>
        number
          .split("")
          .map((d, i) =>
            positions.includes(i + 1)
              ? `<span class="digit badge bg-success">${d}</span>`
              : `<span class="digit">${d}</span>`
          )
          .join("");

      alertInstruction.innerHTML = `
        <div class="alert alert-info fw-semibold mb-2 shadow">${intro}</div>
      `;

      containerExample.innerHTML = `
        <div class="pin-visual mb-3">
          <div class="label">📞 Example incoming call</div>
          <div class="number raw">${example.raw}</div>
          <div class="arrow"><i class="bi bi-chevron-double-down text-success"></i></div>
          <div class="label">Excluding leading 0 / country code</div>
          <div class="numberExample normalized">
            ${highlightDigits(example.normalized, example.positions)}
          </div>
          <div class="hint">Highlighted digits are your PIN</div>
        </div>
      `;

      container.innerHTML = `
        <ol class="list-group list-group-numbered shadow">
          ${steps.map(s => `<li class="list-group-item">${formatPinStep(s)}</li>`).join("")}
        </ol>
      `;

      step = 3;
      updateStep();

      startPinTimer(data.expiresAt);

      submitBtn.innerHTML = "Verify";
      setNextBtnLoading(false);

      showToast("Verification call initiated", "success");
      return;
    }

    /* -----------------------------------------
       ✅ PIN VERIFIED → SUCCESS
    ------------------------------------------ */
    const claimedPhone = document.getElementById("claimPhone")?.value;
    if (claimedPhone) reloadNumberCard(claimedPhone);

    showToast("Claim submitted successfully!", "success");

    this.reset();
    verificationId = null;
    isVerifyingPin = false;

    submitBtn.innerHTML = "Next";
    step = 0;
    updateStep();
    closeClaimModal();

  } catch (err) {
    console.error(err);
    showToast("Network error", "error");
  } finally {
    setNextBtnLoading(false);
  }
});


/* -------------------------------------------------------
   TOAST (Correct + synced + reliable)
--------------------------------------------------------- */
function showToast(message, type = "success", duration = 3000) {
  duration = Number(duration) || 3000;

  const toast = document.createElement("div");
  toast.className = `toast ${type}`;
  toast.textContent = message;

  // Sync progress bar
  toast.style.setProperty("--toast-duration", duration + "ms");

  document.body.appendChild(toast);

  // 🔑 Force entrance animation
  requestAnimationFrame(() => {
    toast.classList.add("show");
  });

  // Start exit
  setTimeout(() => {
    toast.classList.remove("show");
    toast.classList.add("hide");
  }, duration);

  // Remove from DOM
  setTimeout(() => {
    toast.remove();
  }, duration + 300);
}


