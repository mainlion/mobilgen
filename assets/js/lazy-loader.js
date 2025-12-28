function renderStars(rate = 0) {
  rate = Math.max(0, Math.min(5, Number(rate)));

  const fullStars = Math.floor(rate);
  const hasHalfStar = rate - fullStars >= 0.5;
  const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

  let stars = "";

  // Full stars
  for (let i = 0; i < fullStars; i++) {
    stars += `<i class="bi bi-star-fill text-warning"></i>`;
  }

  // Half star
  if (hasHalfStar) {
    stars += `<i class="bi bi-star-half text-warning"></i>`;
  }

  // Empty stars
  for (let i = 0; i < emptyStars; i++) {
    stars += `<i class="bi bi-star text-warning"></i>`;
  }

  return stars;
}


document.addEventListener("DOMContentLoaded", () => {
  const API_ROOT = window.APP_CONFIG.API_ROOT;
	const BASE_ROOT = window.APP_CONFIG.BASE_PATH;
  const cards = document.querySelectorAll(".number-card");

  window.observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const card = entry.target;
        obs.unobserve(card);

        const phone = card.dataset.phone;

        const img = card.querySelector("img.card-img");
        const loader = card.querySelector(".loader");
        loader.style.display = "block";

        fetch(`${API_ROOT}/get_business_card.php?phone=${encodeURIComponent(phone)}`)
          .then((res) => res.text())
          .then((txt) => {
            try {
              return JSON.parse(txt);
            } catch (e) {
              console.error("❌ INVALID JSON — Raw server output:\n", txt);
              throw e;
            }
          })
          .then((data) => {
            loader.style.display = "none";

            if (!data || !data.found) return;

            /* ============================
               ⭐ IMAGE VALIDATION
            ============================ */
            if (!data.url || !/\.(jpg|jpeg|png|gif|webp)$/i.test(data.url)) return;

            const temp = new Image();

            temp.onload = () => {
              /* ============================
                 ⭐ BUSINESS DATA
              ============================ */
              if (data.business) {
                // Network badge
                const badgeBox = card.querySelector(".network-badge");
                const logoImg = badgeBox.querySelector("img.logo-img");
                const bizName = badgeBox.querySelector(".biz-name");

                if (data.logo) logoImg.src = data.logo;
if (data.logo) {
    const badge = card.querySelector(".network-badge");
    const dropdown = card.querySelector(".network-dropdown");
    const infoBox = dropdown.querySelector(".nd-content");
    const closeBtn = dropdown.querySelector(".nd-close");

    // Fill dropdown content
// Sanitize and trim description
let desc = data.business.description ?? "";
desc = desc.replace(/<\/?[^>]+(>|$)/g, ""); // strip HTML
if (desc.length > 300) desc = desc.substring(0, 300) + "...";

infoBox.innerHTML = `
  <div class="business-card">

    <!-- Business Name -->
    <div class="fw-bold fs-6 text-dark mb-1">
      ${data.business.name}
    </div>

    <!-- Category & Location -->
    <div class="d-flex flex-wrap gap-2 small text-muted mb-2">
      <span class="badge bg-light text-dark border">
        ${data.business.category ?? "Unknown"}
      </span>

      ${data.business.location ? `
        <span class="d-flex align-items-center gap-1">
          <i class="bi bi-geo-alt"></i>
          ${data.business.location}
        </span>
      ` : ""}
    </div>

    <!-- Description -->
    <div class="small text-secondary mb-2">
      ${desc}
    </div>

    <!-- Contact -->
    ${data.business.email ? `
      <div class="small text-muted mb-2">
        <i class="bi bi-envelope"></i> ${data.business.email}
      </div>
    ` : ""}

    <!-- Action -->
    <a href="/${data.phone}"
       class="btn btn-sm btn-outline-primary w-100 fw-semibold">
      View Business
    </a>

  </div>
`;


    // Toggle on badge click
    badge.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.toggle("show");
    });

    // Close button
    closeBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.remove("show");
    });

    // Click outside: close dropdown
    document.addEventListener("click", (e) => {
        if (!dropdown.contains(e.target) && !badge.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    });
}

                bizName.textContent = data.business.name ?? "Unknown";

                // Replace main card image
                img.src = data.url;
                img.style.opacity = "1";

                /* ============================
                   ⭐ VERIFY BADGE LOGIC (FIXED)
                ============================ */
                const verify = card.querySelector(".verify-badge");

                let status = (data.business.status ?? "default").toLowerCase();

                verify.textContent = status === "verified" 
                  ? "Verified" 
                  : status.includes("un") 
                    ? "Unverified"
                    : "Unclaimed";

                verify.classList.remove("default", "un-verified", "verified");

                if (status === "verified") {
                  verify.classList.add("verified");
                } else if (status === "unverified" || status === "un-verified") {
                  verify.classList.add("un-verified");
                } else {
                  verify.classList.add("default");
                }

                /* ============================
                   ⭐ SHOW RATING + HIDE CLAIM BUTTON
                ============================ */
                const ratingBadge = card.querySelector(".rating-badge");
                const claimBtn = card.querySelector(".claim-btn");
				const rate = data.business.rate ?? 0;
				const reviews = data.business.review_count ?? 0;

				ratingBadge.innerHTML = `
									<div class="stars">
					${renderStars(rate)}
				  </div>
				  <span class="rating-text">
					${Number(rate).toFixed(1)} · ${reviews} review${reviews === 1 ? "" : "s"}
				  </span>
								`;
                /*ratingBadge.innerHTML = `<i class="bi bi-star-fill"></i> ${data.business.rate ?? "0.0"}`;*/
                ratingBadge.style.display = "flex";

                claimBtn.style.display = "none";

                /* ============================
                   ⭐ TAG LOGIC (NEW / UPDATED / SINCE)
                ============================ */
                const tag = card.querySelector(".tag-badge");
                const tagValue = (data.business.tag ?? "AWAITS").trim();

                tag.textContent = tagValue;
                tag.style.display = "block";

                tag.classList.remove("tag-new", "tag-updated", "tag-awaits", "tag-since");

                const upper = tagValue.toUpperCase();

                if (upper === "NEW") tag.classList.add("tag-new");
                else if (upper === "UPDATED") tag.classList.add("tag-updated");
                else if (upper.startsWith("SINCE")) tag.classList.add("tag-since");
                else tag.classList.add("tag-awaits");
				
				
				
ratingBadge.addEventListener("click", (e) => {
  e.stopPropagation();
  ratingBadge.classList.toggle("show-text");
});

// click outside → close
document.addEventListener("click", () => {
  ratingBadge.classList.remove("show-text");
});
              }

              card.classList.add("loaded");
            };

            temp.onerror = () =>
              console.warn("⚠️ Failed to load image:", data.url);

            temp.src = data.url;
          })
          .catch((err) => {
            loader.style.display = "none";
            console.warn("⚠️ Card Load Error:", err);
          });
      });
    },
    { rootMargin: "120px", threshold: 0.1 }
  );

  cards.forEach((c) => window.observer.observe(c));
});
