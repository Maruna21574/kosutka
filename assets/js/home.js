(function () {
  if (!window.Swiper) return;
  new Swiper('.work-swiper', {
    slidesPerView: 1.4, spaceBetween: 14, centeredSlides: false, grabCursor: true, loop: false,
    pagination: { el: '.work-swiper .swiper-pagination', clickable: true },
    breakpoints: { 560: { slidesPerView: 2.3 }, 820: { slidesPerView: 3.2 }, 1100: { slidesPerView: 4.2, spaceBetween: 18 } },
  });
})();
