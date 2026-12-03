// Entradas do processo inspiradas em textTitleAnimation__1 do Agenio.
(() => {
  const gsap = window.gsap;
  if (!gsap || !window.ScrollTrigger) return;

  gsap.registerPlugin(window.ScrollTrigger);
  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const process = document.getElementById('processo');
    const heading = process.querySelector('.quote');
    gsap.from(heading, {
      y: 14,
      opacity: .5,
      duration: .55,
      ease: 'power2.out',
      scrollTrigger: { trigger: heading, start: 'top 92%', once: true },
    });

    process.querySelectorAll('.working-process-wrapper').forEach((step) => {
      gsap.from(step.querySelector('.image-area'), {
        opacity: .65,
        y: 12,
        duration: .5,
        ease: 'power2.out',
        scrollTrigger: { trigger: step, start: 'top 92%', once: true },
      });
    });
  });
})();
