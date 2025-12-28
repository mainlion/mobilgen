/** ============================
 *  OPTIONS PANEL (Modal Style)
 * ============================ **/

const optionsBtn = document.getElementById('toggleOptionsBtn');
const optionsPanel = document.getElementById('optionsPanel');
const closeOptions = document.getElementById("closeOptions");
const optionsOverlay = document.getElementById("optionsOverlay");

let optionsOpen = false;

// Prevent closing when clicking inside the panel
optionsPanel.addEventListener("click", (e) => {
  e.stopPropagation();
});

function openOptionsPanel() {
  optionsOpen = true;

  optionsPanel.classList.add('show');
  optionsOverlay.classList.add('show');
  document.body.style.overflow = "hidden"; // prevent background scroll

  optionsBtn.textContent = "Close Options";
}

function closeOptionsPanel() {
  optionsOpen = false;

  optionsPanel.classList.remove('show');
  optionsOverlay.classList.remove('show');
  document.body.style.overflow = ""; // restore scroll

  optionsBtn.textContent = "Options";
}

// Toggle button
optionsBtn.addEventListener('click', () => {
  if (optionsOpen) closeOptionsPanel();
  else openOptionsPanel();
});

// Close inside button
closeOptions.addEventListener('click', closeOptionsPanel);

// Click outside (overlay)
optionsOverlay.addEventListener('click', closeOptionsPanel);

// ESC key to close
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && optionsOpen) {
    closeOptionsPanel();
  }
});
