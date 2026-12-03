(() => {
  const visual = document.querySelector('[data-hero-interfaces]');
  if (!visual) return;

  const canMove = window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
  let frame = 0;

  function resetDepth() {
    cancelAnimationFrame(frame);
    frame = 0;
    visual.style.removeProperty('--hero-cursor-x');
    visual.style.removeProperty('--hero-cursor-y');
  }

  visual.addEventListener('pointermove', event => {
    if (!canMove.matches || event.pointerType === 'touch') return;

    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
      frame = 0;
      const bounds = visual.getBoundingClientRect();
      const horizontal = (event.clientX - bounds.left) / bounds.width - .5;
      const vertical = (event.clientY - bounds.top) / bounds.height - .5;
      visual.style.setProperty('--hero-cursor-x', horizontal);
      visual.style.setProperty('--hero-cursor-y', vertical);
    });
  }, { passive: true });

  visual.addEventListener('pointerleave', resetDepth);
  canMove.addEventListener('change', resetDepth);
})();
