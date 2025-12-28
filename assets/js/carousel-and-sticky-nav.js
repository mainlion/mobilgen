  // ✅ Add swipe/drag support manually (for both mobile and desktop)
  const carousel = document.querySelector('#numberCarousel');
  let startX = 0;
  let endX = 0;

  carousel.addEventListener('touchstart', e => startX = e.touches[0].clientX);
  carousel.addEventListener('touchend', e => {
    endX = e.changedTouches[0].clientX;
    handleSwipe();
  });

  carousel.addEventListener('mousedown', e => startX = e.clientX);
  carousel.addEventListener('mouseup', e => {
    endX = e.clientX;
    handleSwipe();
  });

  function handleSwipe() {
    if (startX - endX > 75) {
      bootstrap.Carousel.getInstance(carousel).next();
    } else if (endX - startX > 75) {
      bootstrap.Carousel.getInstance(carousel).prev();
    }
  }


  const mainHeader = document.querySelector('.row.py-3.border-bottom.bg-white.mb-3');
  const stickyHeader = document.getElementById('stickyHeader');
  const stickyBatchTitle = document.getElementById('stickyBatchTitle');
  const numberCarousel = document.getElementById('numberCarousel');

  // Update batch title dynamically
  function updateStickyBatchTitle() {
    const activeBatch = numberCarousel.querySelector('.carousel-item.active .batch-title');
    if (activeBatch) stickyBatchTitle.textContent = activeBatch.textContent.trim();
  }

  // Update on carousel slide
  numberCarousel.addEventListener('slid.bs.carousel', updateStickyBatchTitle);
  updateStickyBatchTitle();

  // Toggle sticky header visibility
  window.addEventListener('scroll', () => {
    const triggerPoint = mainHeader.offsetTop + mainHeader.offsetHeight;
    if (window.scrollY > triggerPoint) {
      stickyHeader.classList.add('show', 'd-block');
      stickyHeader.classList.remove('d-none');
    } else {
      stickyHeader.classList.remove('show');
      stickyHeader.classList.add('d-none');
    }
  });


function positionFloatingButtons() {
  const mainArea = document.getElementById('mainArea');
  const leftBtn = document.querySelector('.carousel-floating-global.left');
  const rightBtn = document.querySelector('.carousel-floating-global.right');

  const rect = mainArea.getBoundingClientRect();

  leftBtn.style.left = rect.left + "px";
  rightBtn.style.left = (rect.right - rightBtn.offsetWidth) + "px";
}

// Update on load, scroll, resize, and sidebar toggle
window.addEventListener('scroll', positionFloatingButtons);
window.addEventListener('resize', positionFloatingButtons);
setInterval(positionFloatingButtons, 200); // smooth animation during sidebar open/close

positionFloatingButtons();