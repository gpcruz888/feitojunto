(() => {
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const scrollBehavior = () => motion.matches ? 'instant' : 'smooth';

  /* --- Portfólio: setas, contador e barra de progresso --- */
  const rail = document.getElementById('galeria-projetos');
  const controls = document.querySelector('[data-gallery-controls]');
  if (rail && controls) {
    const buttons = [...controls.querySelectorAll('button')];
    const current = controls.querySelector('[data-gallery-current]');
    const progress = controls.querySelector('[data-gallery-progress]');
    const step = () => {
      const gap = parseFloat(getComputedStyle(rail).columnGap) || 0;
      return rail.firstElementChild.getBoundingClientRect().width + gap;
    };
    let frame = 0;
    const sync = () => {
      frame = 0;
      const max = rail.scrollWidth - rail.clientWidth;
      buttons[0].setAttribute('aria-disabled', String(rail.scrollLeft <= 2));
      buttons[1].setAttribute('aria-disabled', String(rail.scrollLeft >= max - 2));
      const index = rail.scrollLeft >= max - 2 ? rail.children.length : Math.round(rail.scrollLeft / step()) + 1;
      current.textContent = String(index).padStart(2, '0');
      progress.style.setProperty('--gallery-progress', `${((rail.scrollLeft + rail.clientWidth) / rail.scrollWidth) * 100}%`);
    };
    const request = () => { if (!frame) frame = requestAnimationFrame(sync); };

    controls.hidden = false;
    buttons.forEach((button) => button.addEventListener('click', () => {
      if (button.getAttribute('aria-disabled') === 'true') return;
      const size = step();
      const visibleItems = Math.max(1, Math.floor((rail.clientWidth + 1) / size));
      rail.scrollBy({ left: Number(button.dataset.galleryDirection) * size * visibleItems, behavior: scrollBehavior() });
    }));
    rail.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    sync();
  }

  /* --- Frase de transição: as linhas se afastam conforme a rolagem --- */
  const statement = document.querySelector('[data-statement]');
  if (statement) {
    let frame = 0;
    const drift = () => {
      frame = 0;
      if (motion.matches) return statement.style.removeProperty('--drift');
      const rect = statement.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > window.innerHeight) return;
      // -1 quando a frase entra por baixo; 0 quando chega ao centro da tela.
      // As linhas chegam de lados opostos e assentam no alinhamento final.
      const position = 1 - (rect.top + rect.height / 2) / (window.innerHeight / 2);
      statement.style.setProperty('--drift', Math.max(-1, Math.min(0, position)).toFixed(3));
    };
    window.addEventListener('scroll', () => { if (!frame) frame = requestAnimationFrame(drift); }, { passive: true });
    motion.addEventListener('change', drift);
    drift();
  }

  /* --- Processo: a etapa no centro da tela define a imagem do quadro --- */
  const process = document.querySelector('[data-process]');
  if (process && 'IntersectionObserver' in window) {
    const steps = [...process.querySelectorAll('[data-process-step]')];
    const images = [...process.querySelectorAll('[data-process-image]')];
    const activate = (index) => {
      steps.forEach((step, i) => step.classList.toggle('is-active', i === index));
      images.forEach((image, i) => image.classList.toggle('is-active', i === index));
    };
    // Carrega as quatro imagens do quadro de uma vez, para a troca não piscar.
    images.forEach((image) => { image.loading = 'eager'; });
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) activate(Number(entry.target.dataset.processStep));
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    steps.forEach((step) => observer.observe(step));
    process.classList.add('is-ready');
  }

  const testimonials = document.querySelector('[data-testimonials]');
  const testimonialNav = testimonials?.querySelector('.testimonial__nav');
  if (testimonialNav) {
    const entries = testimonials.querySelectorAll('.testimonial__entry');
    const buttons = testimonialNav.querySelectorAll('button');
    testimonialNav.hidden = false;
    buttons.forEach(button => {
      button.addEventListener('click', () => {
        const selected = Number(button.dataset.testimonialIndex);
        entries.forEach((entry, index) => {
          entry.classList.toggle('is-active', index === selected);
          entry.setAttribute('aria-hidden', String(index !== selected));
        });
        buttons.forEach((control, index) => control.setAttribute('aria-pressed', String(index === selected)));
      });
    });
  }

  const form = document.getElementById('project-briefing-form');
  if (!form) return;

  const area = document.getElementById('formulario-projeto');
  const projectType = form.elements.tipo_projeto;
  const nameField = form.elements.nome;
  const confirm = area.querySelector('[data-contact-success]');
  const error = area.querySelector('[data-contact-error]');
  const submit = form.querySelector('button[type="submit"]');
  const submitLabel = submit.querySelector('[data-submit-label]');
  const idleLabel = submitLabel.textContent;

  const focusForm = () => {
    const target = form.hidden ? confirm.querySelector('h4') : nameField;
    target.focus({ preventScroll: true });
    area.scrollIntoView({ behavior: scrollBehavior(), block: 'start' });
  };

  const showForm = () => {
    confirm.hidden = true;
    form.hidden = false;
    focusForm();
  };

  document.querySelectorAll('[data-project-type]').forEach((link) => {
    link.addEventListener('click', (event) => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.defaultPrevented) return;
      event.preventDefault();
      projectType.value = link.dataset.projectType;
      showForm();
    });
  });
  document.querySelectorAll('.home-editorial a[href="#formulario-projeto"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.defaultPrevented) return;
      event.preventDefault();
      focusForm();
    });
  });
  confirm.querySelector('[data-contact-reset]').addEventListener('click', showForm);

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (submit.disabled) return;
    error.textContent = '';
    submit.disabled = true;
    submitLabel.textContent = 'enviando…';
    form.setAttribute('aria-busy', 'true');

    const failureMessage = 'não foi possível enviar sua mensagem. tente novamente ou fale com a gente pelo whatsapp.';
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.fromEntries(new FormData(form))),
      });
      const result = await response.json();
      if (!response.ok || result.success !== true || result.received !== true) {
        if (response.status === 400 && result.field === 'whatsapp') {
          error.textContent = 'confira o telefone informado ou deixe esse campo vazio.';
        } else if (response.status === 400) {
          error.textContent = 'confira seu nome, e-mail e a descrição do projeto antes de enviar.';
        } else if (response.status === 429) {
          error.textContent = 'muitas tentativas de envio. aguarde um pouco ou fale com a gente pelo whatsapp.';
        } else {
          error.textContent = failureMessage;
        }
        return;
      }

      form.reset();
      form.hidden = true;
      confirm.hidden = false;
      confirm.querySelector('h4').focus();
    } catch {
      error.textContent = failureMessage;
    } finally {
      form.removeAttribute('aria-busy');
      submit.disabled = false;
      submitLabel.textContent = idleLabel;
    }
  });
})();
