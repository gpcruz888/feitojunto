/* ============================================================
   feito. — Standalone & Modular Application Runtime (High-Performance)
   ============================================================ */

// Shared CTA used by the home, header and blog.
window.openProjectModal = function() {
  const formArea = document.getElementById('formulario-projeto');
  if (!formArea) {
    window.location.href = '/#contato';
    return;
  }
  const firstInput = document.getElementById('form-nome');
  if (firstInput && !firstInput.form.hidden) firstInput.focus({ preventScroll: true });
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  formArea.scrollIntoView({ behavior: reducedMotion ? 'instant' : 'smooth' });
};

document.addEventListener('DOMContentLoaded', () => {
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

  /* --- 0. Top Viewport Reading Progress Bar --- */
  let progressBar = document.getElementById('scroll-progress-bar');
  if (!progressBar) {
    progressBar = document.createElement('div');
    progressBar.id = 'scroll-progress-bar';
    progressBar.className = 'scroll-progress-bar';
    document.body.prepend(progressBar);
  }
  const updateScrollProgress = () => {
    const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (totalHeight > 0) {
      const progress = (window.scrollY / totalHeight) * 100;
      progressBar.style.width = `${progress}%`;
    }
  };
  window.addEventListener('scroll', updateScrollProgress, { passive: true });
  updateScrollProgress();

  /* --- 0.1 Background Video Autoplay Guarantee --- */
  const heroVideo = document.querySelector('.hero__video-element');
  if (heroVideo) {
    heroVideo.muted = true;
    const syncVideo = () => {
      if (motion.matches) heroVideo.pause();
      else heroVideo.play().catch(() => {});
    };
    syncVideo();
    motion.addEventListener('change', syncVideo);
  }

  /* --- 1. Header: estado de rolagem e tom da seção por baixo --- */
  const header = document.getElementById('header');
  if (header) {
    const isLight = (color) => {
      const match = color.match(/[\d.]+/g);
      if (!match) return null;
      const [r, g, b, a = 1] = match.map(Number);
      if (a < .5) return null;
      return (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255 > .6;
    };
    // O tom vem do fundo da seção logo abaixo do menu — não de imagens ou
    // blocos dentro dela, para o menu não piscar sobre fotos escuras.
    const toneUnderHeader = () => {
      const y = header.offsetHeight / 2;
      const under = document.elementsFromPoint(window.innerWidth / 2, y).find(el => !header.contains(el));
      let node = under?.closest('section, footer, [data-tone]') || under;
      while (node && node !== document.documentElement) {
        const light = isLight(getComputedStyle(node).backgroundColor);
        if (light !== null) return light;
        node = node.parentElement;
      }
      return isLight(getComputedStyle(document.body).backgroundColor) ?? false;
    };
    let headerFrame = 0;
    const onScrollHeader = () => {
      headerFrame = 0;
      header.classList.toggle('scrolled', window.scrollY > 30);
      header.classList.toggle('header--light', toneUnderHeader());
    };
    const requestHeader = () => { if (!headerFrame) headerFrame = requestAnimationFrame(onScrollHeader); };
    window.addEventListener('scroll', requestHeader, { passive: true });
    window.addEventListener('resize', requestHeader, { passive: true });
    onScrollHeader();
  }

  /* --- 2. Mobile navigation menu --- */
  const toggle = document.getElementById('mobile-toggle');
  const menu = document.getElementById('mobile-menu');
  if (toggle && menu) {
    const setMenu = (isOpen) => {
      toggle.classList.toggle('active', isOpen);
      toggle.setAttribute('aria-expanded', String(isOpen));
      menu.classList.toggle('active', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    };
    toggle.addEventListener('click', () => setMenu(!menu.classList.contains('active')));
    menu.querySelectorAll('[data-mob]').forEach(link => {
      link.addEventListener('click', () => setMenu(false));
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && menu.classList.contains('active')) {
        setMenu(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 901px)').addEventListener('change', event => {
      if (event.matches) setMenu(false);
    });
  }

  /* --- 3. Scroll Reveal Observer & Animated Number Counters --- */
  const revealElements = document.querySelectorAll('.reveal, .reveal-scale, .gestcorp-enter');
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');

          if (entry.target.classList.contains('hero__stats') || entry.target.classList.contains('hero__stats-card')) {
            triggerStatsCounter();
          }

          revealObserver.unobserve(entry.target);
        });
      },
      { threshold: 0.05, rootMargin: '0px 0px -40px 0px' }
    );
    revealElements.forEach(el => {
      el.classList.add('is-observed');
      revealObserver.observe(el);
    });
  }

  let statsAnimated = false;
  function triggerStatsCounter() {
    if (statsAnimated || motion.matches) return;
    statsAnimated = true;

    const statNumbers = document.querySelectorAll('.stat-card__number, .stat-item__number');
    statNumbers.forEach(stat => {
      const target = parseInt(stat.getAttribute('data-target'), 10);
      const prefix = stat.getAttribute('data-prefix') || '';
      const suffix = stat.getAttribute('data-suffix') || '';
      if (isNaN(target)) return;

      const duration = 1600; // ms
      const startTime = performance.now();

      function updateNumber(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const currentVal = Math.floor(easeOut * target);

        stat.textContent = `${prefix}${currentVal}${suffix}`;

        if (progress < 1) {
          requestAnimationFrame(updateNumber);
        } else {
          stat.textContent = `${prefix}${target}${suffix}`;
        }
      }

      requestAnimationFrame(updateNumber);
    });
  }

  const statsBar = document.querySelector('.hero__stats-card, .hero__stats');
  if (statsBar) {
    const rect = statsBar.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      // A hero só mostra os números depois da entrada do título.
      const delay = motion.matches ? 0 : parseInt(statsBar.dataset.countDelay || '250', 10);
      setTimeout(() => {
        triggerStatsCounter();
      }, delay);
    }
  }

  /* --- 6. Smooth Anchor Links --- */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      if (e.defaultPrevented) return;
      const id = a.getAttribute('href');
      if (id === '#' || !id || id === '#!') return;
      const target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        const y = target.getBoundingClientRect().top + window.scrollY - 90;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: y, behavior: reducedMotion ? 'instant' : 'smooth' });
      }
    });
  });

  /* --- 7. Active navigation --- */
  const sections = [...document.querySelectorAll('main section[id]')];
  const navLinks = document.querySelectorAll('.header__link[href^="#"]');
  const highlightNav = () => {
    const position = window.scrollY + 170;
    const section = sections.find(item => position >= item.offsetTop && position < item.offsetTop + item.offsetHeight);
    navLinks.forEach(link => {
      if (link.hash === `#${section?.id}`) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  };
  window.addEventListener('scroll', highlightNav, { passive: true });
  highlightNav();

});
