document.addEventListener('DOMContentLoaded', () => {
  const hero = document.querySelector('.hero-swiper');
  if (hero) {
    new Swiper('.hero-swiper', {
      loop: true,
      autoplay: { delay: 4500 },
      pagination: { el: '.swiper-pagination', clickable: true }
    });
  }

  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
});
