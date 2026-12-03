<?php
// Perfil do fundador. Sem retrato, a composição é tipográfica; com retrato
// ($founderImage), a foto ocupa a coluna da esquerda.
$founderImage = '/assets/img/gabriel.webp';
$founderJourneyUrl = null;
?>
<section class="home-editorial home-founder<?= $founderImage !== null ? ' home-founder--portrait' : '' ?>" id="sobre" aria-labelledby="sobre-titulo">
  <div class="container founder">
    <h2 class="home-editorial__title founder__title reveal" id="sobre-titulo">quem está à frente da feito<span>.</span></h2>

    <?php if ($founderImage !== null): ?>
      <figure class="founder__portrait reveal">
        <img src="<?= htmlspecialchars($founderImage, ENT_QUOTES, 'UTF-8') ?>" alt="retrato de Gabriel, ceo da feito." width="1024" height="1024" loading="lazy" decoding="async">
      </figure>
    <?php endif; ?>

    <div class="founder__body">
      <h3 class="founder__name reveal">prazer, eu sou o gabriel<span>.</span></h3>
      <div class="founder__text reveal reveal-d1">
        <p class="founder__role">sou ceo da feito., designer e desenvolvedor web.</p>
        <p>minha trajetória passa pela criação de interfaces, pelo desenvolvimento de produtos digitais e pela construção de soluções para diferentes necessidades.</p>
        <p>gosto de participar das decisões, acompanhar os detalhes e construir uma relação próxima com quem confia seu projeto à feito.</p>
        <?php if ($founderJourneyUrl !== null): ?>
          <a class="home-editorial__link" href="<?= htmlspecialchars($founderJourneyUrl, ENT_QUOTES, 'UTF-8') ?>">conheça minha trajetória</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
