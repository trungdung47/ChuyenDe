/*Slider co so y te va doi ngu chuyen khoa*/
document.addEventListener('DOMContentLoaded', () => {
  const wrappers = document.querySelectorAll('.slider-wrapper');

  wrappers.forEach(wrapper => {
    const slider = wrapper.querySelector('.slider');
    const prevBtn = wrapper.querySelector('.slide-btn.prev');
    const nextBtn = wrapper.querySelector('.slide-btn.next');

    if (!slider || !prevBtn || !nextBtn) return;

    const cards = slider.querySelectorAll('.doctor-card');
    if (cards.length === 0) return;

    let currentIndex = 0;
    let cardWidth = cards[0].getBoundingClientRect().width;
    let gap = parseFloat(getComputedStyle(slider).gap) || 20;
    let step = cardWidth + gap;
    let maxScroll = Math.max(0, slider.scrollWidth - wrapper.clientWidth);

    function updateTransform() {
      const x = Math.min(currentIndex * step, maxScroll);
      slider.style.transform = `translateX(-${x}px)`;
    }

    nextBtn.addEventListener('click', () => {
      currentIndex++;
      if (currentIndex * step > maxScroll) {
        currentIndex = 0;
      }
      updateTransform();
    });

    prevBtn.addEventListener('click', () => {
      currentIndex--;
      if (currentIndex < 0) {
        currentIndex = Math.max(0, Math.floor(maxScroll / step));
      }
      updateTransform();
    });

    window.addEventListener('resize', () => {
      cardWidth = cards[0].getBoundingClientRect().width;
      gap = parseFloat(getComputedStyle(slider).gap) || gap;
      step = cardWidth + gap;
      maxScroll = Math.max(0, slider.scrollWidth - wrapper.clientWidth);
      const maxIndex = Math.max(0, Math.floor(maxScroll / step));
      if (currentIndex > maxIndex) currentIndex = maxIndex;
      updateTransform();
    });
  });
});

/*Xemthemchuyenkhoa*/
document.addEventListener("DOMContentLoaded", () => {
  const toggleButton = document.getElementById("toggleButton");
  const hiddenItems = document.querySelectorAll(".special-item.hidden");
  let isExpanded = false;

  toggleButton.addEventListener("click", () => {
    isExpanded = !isExpanded;

    hiddenItems.forEach(item => {
      item.style.display = isExpanded ? "block" : "none";
    });

    toggleButton.textContent = isExpanded ? "Thu gọn" : "Xem thêm";
  });
});
