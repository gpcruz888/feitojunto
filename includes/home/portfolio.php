<?php
// Carrossel da feito. com os trabalhos que não possuem ficha individual.
$projectImages = [
    'projeto64b96251974681.Y3JvcCwxMzQyLDEwNTprojetosMjksMprojeto.jpg',
    '5fd23595077003.Y3JvcCw1NzU4LDQ1MDQsMCww.png',
    '1225db246924013.Y3JvcCwyNDMyLDE5MDIsMCww.webp',
    'e6cbd5162108719.Y3JvcCwxNjE2LDEyNjQsMCww.webp',
    '06f6f697007209.Y3JvcCw4MDgsNjMyLDprojetosMprojeto.png',
    '32d5e3244106701.Y3JvcCwxNjE2LDEyNjQsMCww.webp',
    '508590246924655.Y3JvcCwyMzprojetoxLDE4MDprojetosNjIsMprojeto.webp',
    '5340d9247114747.Y3JvcCwyNDMyLDE5MDIsMCww.webp',
    '56382f246918917.Y3JvcCwyMzprojetoxLDE4MDprojetosNjIsMprojeto.webp',
    '5df9e3246920423.Y3JvcCwxMzI0LDEwMzYsMzksMprojeto.webp',
    '61155projeto100794849.Y3JvcCw4NDprojetosNjU3LDc2LDg4Mg.webp',
    '7091bc250237965.Y3JvcCwyNDkxLDE5NDksMjQwLDprojeto.webp',
    '8projeto1f03249678427.Y3JvcCwxODI4LDE0MjksMCw3Ng.webp',
    '9f7projetoprojetob216803591.Y3JvcCwxMjE1LDk1MCwwLDprojeto.jpg',
    '106e7b213987031.Y3JvcCw4MDgsNjMyLDprojetosMprojeto.png',
    '14845c110646613.Y3JvcCw1NzU4LDQ1MDQsMCww.png',
    '3e7503214446583.Y3JvcCwxOTIwLDE1MDEsMCww.png',
    '4projeto67projeto4109590463.Y3JvcCw0ODE2LDM3NjcsMjc0LDMzMw.png',
    'b28534249536161.Y3JvcCwxNzg1LDEzOTYsNzksMTI4.webp',
    'bc03bd114388377.Y3JvcCw1NzU4LDQ1MDQsMCww.jpg',
    'c4b0cprojeto108487459.Y3JvcCw1NzU4LDQ1MDQsMCww.png',
    'cprojeto222f246923697.Y3JvcCwyNDMyLDE5MDIsMCww.webp',
    'd02bbprojeto247115237.Y3JvcCwyNDMyLDE5MDIsMCwzNzM.webp',
    'd3b83c249739747.Y3JvcCw5ODEsNzY4LDIxLDprojeto.webp',
    'e97594246953845.Y3JvcCwyMTYwLDE2ODksMCw2OQ.webp',
    'ed0020253585571.Y3JvcCwxNjE2LDEyNjQsMCww.webp',
    'f3projetod43249680605.Y3JvcCwxNzU2LDEzNzQsMzprojetosMprojeto.webp',
    'f4980b113871583.Y3JvcCw1NzU4LDQ1MDQsMCww.jpg',
    'projeto6b016248491217.Y3JvcCwyNDMyLDE5MDIsMCww.webp',
];
?>
<section class="home-editorial home-works" id="portfolio" aria-labelledby="galeria-titulo">
  <div class="container" data-home-gallery>
    <header class="home-works__gallery-head reveal">
      <h2 class="home-editorial__title" id="galeria-titulo">mais do portfólio<span>.</span></h2>
      <p class="home-editorial__lead">outras ideias que ganharam forma e se tornaram projetos reais.</p>
      <a class="home-editorial__link home-editorial__link--out" href="https://api.whatsapp.com/send/?phone=5511946898620&amp;text=Ol%C3%A1%2C+Gabriel%21+Vim+pelo+site+do+feito+junto+e+gostaria+de+conversar+sobre+um+projeto+para+minha+empresa.&amp;type=phone_number&amp;app_absent=0" target="_blank" rel="noopener">pedir portfólio completo</a>
    </header>
  </div>
  <ul class="home-works__rail" id="galeria-projetos" tabindex="0" aria-label="imagens de projetos">
    <?php foreach ($projectImages as $index => $filename): ?>
      <li>
        <img src="/assets/projetos/<?= rawurlencode($filename) ?>" alt="projeto feito. <?= $index + 1 ?>" loading="lazy" decoding="async" draggable="false">
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="container">
    <div class="home-works__navigation" data-gallery-controls hidden>
      <p class="home-works__count" aria-hidden="true"><span data-gallery-current>01</span> / <?= sprintf('%02d', count($projectImages)) ?></p>
      <span class="home-works__progress" aria-hidden="true"><span data-gallery-progress></span></span>
      <div class="home-works__buttons">
        <button type="button" data-gallery-direction="-1" aria-label="projetos anteriores" aria-controls="galeria-projetos" aria-disabled="true"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4"/></svg></button>
        <button type="button" data-gallery-direction="1" aria-label="próximos projetos" aria-controls="galeria-projetos"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg></button>
      </div>
    </div>
  </div>
</section>
