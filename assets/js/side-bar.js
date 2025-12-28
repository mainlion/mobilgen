document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById('sidebar');
  const mainArea = document.getElementById('mainArea');
  const toggleBtn = document.getElementById('toggleSidebarBtn');
  const closeSidebarBtn = document.getElementById('closeSidebarBtn');

  let sidebarOpen = true;

  /** ========== SIDEBAR STATE HANDLING ========== **/
  function updateSidebarState() {
    if (sidebarOpen) {
      sidebar.classList.add('show');
      toggleBtn.textContent = 'Close About This Numbers';

      if (window.innerWidth > 768) {
        document.body.classList.remove('sidebar-collapsed');
        mainArea.classList.remove('col-lg-12');
        mainArea.classList.add('col-lg-9');
      } else {
        mainArea.classList.add('shifted');
      }
    } else {
      sidebar.classList.remove('show');
      toggleBtn.textContent = 'Open About This Numbers';

      if (window.innerWidth > 768) {
        document.body.classList.add('sidebar-collapsed');
        mainArea.classList.remove('col-lg-9');
        mainArea.classList.add('col-lg-12');
      } else {
        mainArea.classList.remove('shifted');
      }
    }
  }

  function setInitialSidebarState() {
    sidebarOpen = window.innerWidth > 768;
    updateSidebarState();
  }

  /** ========== CARD SCROLL LOGIC ========== **/
  function getLastVisibleCard() {
    const cards = document.querySelectorAll(".number-card");
    let lastVisible = null;

    cards.forEach(card => {
      const rect = card.getBoundingClientRect();
      const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
      if (isVisible) lastVisible = card;
    });

    return lastVisible;
  }

  function scrollToCard(card) {
    if (!card) return;

    setTimeout(() => {
      const y = window.scrollY + card.getBoundingClientRect().bottom - window.innerHeight + 5;
      window.scrollTo({ top: y, behavior: "smooth" });
    }, 300);
  }

  /** ========== BUTTON HANDLERS ========== **/
  toggleBtn.addEventListener('click', () => {
    const card = getLastVisibleCard();
    sidebarOpen = !sidebarOpen;
    updateSidebarState();
    if (card) scrollToCard(card);
  });

  closeSidebarBtn.addEventListener('click', () => {
    const card = getLastVisibleCard();
    sidebarOpen = false;
    updateSidebarState();
    if (card) scrollToCard(card);
  });

  // Click outside (for mobile only)
  document.addEventListener('click', (e) => {
    if (
      sidebarOpen &&
      !sidebar.contains(e.target) &&
      e.target !== toggleBtn &&
      window.innerWidth <= 768
    ) {
      sidebarOpen = false;
      updateSidebarState();
    }
  });

  // Adjust on window resize
  window.addEventListener('resize', setInitialSidebarState);

  // Initialize
  setInitialSidebarState();
});

function toggleSidebar() {
  const sidebar = document.getElementById('aboutSidebar');
  sidebar.classList.toggle('collapsed');
}