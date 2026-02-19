document.addEventListener('DOMContentLoaded', () => {
  if (typeof gsap === 'undefined') return;
  gsap.registerPlugin(ScrollTrigger);

  gsap.from('.hero-overlay h1, .hero-overlay p, .hero-overlay .btn', {
    opacity: 0,
    y: 28,
    duration: 1,
    stagger: 0.2,
    ease: 'power2.out'
  });

  gsap.utils.toArray('.reveal').forEach((el, index) => {
    gsap.to(el, {
      opacity: 1,
      y: 0,
      duration: 0.7,
      delay: index * 0.03,
      scrollTrigger: { trigger: el, start: 'top 88%' }
    });
  });
});
