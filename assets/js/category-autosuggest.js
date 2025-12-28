/* -------------------------
   CATEGORY AUTOSUGGEST (improved)
   - Debounce
   - Server fetch + local fallback
   - Keyboard nav (↑ ↓ Enter Esc)
   - Scroll active item into view
   - FIXED: clicking suggestion no longer reopens dropdown
---------------------------*/

const API_ROOT = window.APP_CONFIG.API_ROOT;

const localCategories = [
  "Restaurant","Fashion Store","Supermarket","Electronics",
  "Salon","Barbing Shop","Laundry","Pharmacy","POS / Agent",
  "Logistics","Auto Repair","Bakery","Mobile Accessories",
  "Boutique","Furniture","Computer Shop"
];

const categoryInput = document.getElementById("categoryInput");
const categoryList  = document.getElementById("categorySuggest");

let suggestions = [];
let activeIndex = -1;
let debounceTimer = null;
let suppressInput = false;   // ← prevents reopen after click
const DEBOUNCE_MS = 250;
const MAX_RESULTS = 12;

/* Render suggestions */
function renderSuggestions(items) {
  categoryList.innerHTML = "";
  activeIndex = -1;

  if (!items || items.length === 0) {
    const empty = document.createElement("div");
    empty.className = "suggestion-empty";
    empty.textContent = "No results found";
    categoryList.appendChild(empty);
    categoryList.style.display = "block";
    return;
  }

  items.forEach((cat, i) => {
    const item = document.createElement("div");
    item.className = "suggestion-item";
    item.setAttribute("data-index", i);
    item.textContent = cat;

    item.addEventListener("click", (e) => {
      e.stopPropagation();
      selectSuggestion(i);  // FIX: no reopen after click
    });

    categoryList.appendChild(item);
  });

  categoryList.style.display = "block";
}

/* Select suggestion */
function selectSuggestion(index) {
  if (index < 0 || index >= suggestions.length) return;

  suppressInput = true; // prevent dropdown reopening
  categoryInput.value = suggestions[index];

  closeSuggestions();

  // allow input events again after a short delay
  setTimeout(() => suppressInput = false, 80);
}

/* Close list */
function closeSuggestions() {
  categoryList.style.display = "none";
  categoryList.innerHTML = "";
  suggestions = [];
  activeIndex = -1;
}

/* Highlight active item */
function highlightActive(index) {
  const items = categoryList.querySelectorAll(".suggestion-item");
  items.forEach((el, i) => el.classList.toggle("active", i === index));

  const activeEl = items[index];
  if (activeEl) activeEl.scrollIntoView({ block: "nearest" });
}

/* Server fetch + fallback */
async function fetchSuggestionsServer(q) {
  try {
    const res = await fetch(`${API_ROOT}/categories.php?q=` + encodeURIComponent(q), {
      cache: "no-store"
    });
    if (!res.ok) throw new Error("Network");

    const json = await res.json();
    if (Array.isArray(json.suggestions)) {
      return json.suggestions.slice(0, MAX_RESULTS);
    }
  } catch (err) {
    // fallback to local
  }

  return localCategories
    .filter(c => c.toLowerCase().includes(q.toLowerCase()))
    .slice(0, MAX_RESULTS);
}

/* Input listener (debounced) */
categoryInput.addEventListener("input", () => {
  if (suppressInput) return; // FIX: do not reopen after selecting

  clearTimeout(debounceTimer);

  const q = categoryInput.value.trim();
  if (!q) {
    closeSuggestions();
    return;
  }

  debounceTimer = setTimeout(async () => {
    suggestions = await fetchSuggestionsServer(q);
    renderSuggestions(suggestions);
  }, DEBOUNCE_MS);
});

/* Keyboard control */
categoryInput.addEventListener("keydown", (e) => {
  const itemsCount = categoryList.querySelectorAll(".suggestion-item").length;

  if (e.key === "ArrowDown") {
    e.preventDefault();
    if (itemsCount === 0) return;
    activeIndex = (activeIndex + 1) % itemsCount;
    highlightActive(activeIndex);

  } else if (e.key === "ArrowUp") {
    e.preventDefault();
    if (itemsCount === 0) return;
    activeIndex = (activeIndex - 1 + itemsCount) % itemsCount;
    highlightActive(activeIndex);

  } else if (e.key === "Enter") {
    if (activeIndex >= 0 && activeIndex < suggestions.length) {
      e.preventDefault();
      selectSuggestion(activeIndex);
    }

  } else if (e.key === "Escape") {
    closeSuggestions();
    categoryInput.blur();
  }
});

/* Outside click closes */
document.addEventListener("click", (e) => {
  if (!e.target.closest("#categoryInput") &&
      !e.target.closest("#categorySuggest")) {
    closeSuggestions();
  }
});

/* Blur (with delay to allow click selection) */
categoryInput.addEventListener("blur", () => {
  setTimeout(() => {
    if (!document.activeElement.closest ||
        !document.activeElement.closest("#categorySuggest")) {
      closeSuggestions();
    }
  }, 150);
});
