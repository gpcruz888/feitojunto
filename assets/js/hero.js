// Hero: profundidade ao sair da dobra e vídeo pausado fora da tela.
(() => {
  const hero = document.getElementById('hero');
  if (!hero) return;

  const video = hero.querySelector('.hero__video-element');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let frame = 0;
  let visible = true;

  // --hero-exit vai de 0 (topo) a 1 (hero fora da tela). O CSS usa o valor
  // para aproximar o planeta e deslocar o texto num ritmo diferente do fundo.
  const update = () => {
    frame = 0;
    if (motion.matches) {
      hero.style.removeProperty('--hero-exit');
      return;
    }
    const height = hero.offsetHeight || 1;
    const progress = Math.min(Math.max(window.scrollY / height, 0), 1);
    hero.style.setProperty('--hero-exit', progress.toFixed(4));
  };

  const request = () => {
    if (!visible || frame) return;
    frame = requestAnimationFrame(update);
  };

  window.addEventListener('scroll', request, { passive: true });
  window.addEventListener('resize', request, { passive: true });
  motion.addEventListener('change', update);
  update();

  if (!('IntersectionObserver' in window)) return;

  // Um vídeo em loop fora da tela só gasta bateria.
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (!video || motion.matches) return;
    if (visible) video.play().catch(() => {});
    else video.pause();
  }).observe(hero);

  // Enquanto a maior parte da hero está à vista, o WhatsApp dela basta;
  // o botão fixo volta quando a pessoa começa a rolar.
  new IntersectionObserver(([entry]) => {
    document.documentElement.classList.toggle('is-hero-view', entry.intersectionRatio > .6);
  }, { threshold: [0, .6, 1] }).observe(hero);
})();
