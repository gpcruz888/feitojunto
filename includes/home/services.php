<?php
$services = [
    'site-institucional' => ['sites institucionais.', 'apresente sua empresa e facilite o contato de quem procura pelos seus serviços.', ['/assets/fazemos/01.webp', 1122, 1402]],
    'landing-page' => ['landing pages.', 'páginas direcionadas para campanhas, lançamentos e ofertas específicas.', ['/assets/fazemos/02.webp', 704, 1360]],
    'sistema-web' => ['sistemas web.', 'ferramentas personalizadas para organizar processos e facilitar operações.', ['/assets/fazemos/03.webp', 704, 1360]],
    'e-commerce' => ['e-commerce.', 'lojas virtuais desenvolvidas para apresentar produtos e facilitar a compra.', ['/assets/fazemos/04.webp', 704, 1360]],
    'aplicativo' => ['aplicativos.', 'aplicativos sob medida para levar seus serviços ao celular e facilitar a experiência de quem os utiliza.', ['/assets/fazemos/05.webp', 1072, 1467]],
];
?>
<section class="home-editorial home-services" id="servicos" aria-labelledby="servicos-titulo">
  <div class="container">
    <header class="services-heading">
      <h2 class="home-editorial__title chapter-title reveal" id="servicos-titulo">o que<br class="services-heading__break"> fazemos<span>.</span></h2>
      <p class="home-editorial__lead reveal reveal-d1">sites, landing pages, sistemas web, lojas virtuais e aplicativos pensados para as necessidades de cada negócio.</p>
    </header>

    <div class="services-layout reveal">
      <div class="services-illustration" aria-hidden="true"></div>
      <ol class="services-index">
        <?php $serviceIndex = 0; foreach ($services as $slug => [$title, $description, [$image, $width, $height]]): ?>
          <?php ++$serviceIndex; ?>
          <li>
            <details class="service-entry" name="feito-servicos"<?= $serviceIndex === 1 ? ' open' : '' ?>>
              <summary class="service-entry__toggle">
                <h3 class="service-entry__name"><?= $title ?></h3>
                <span class="service-entry__sign" aria-hidden="true"></span>
              </summary>
              <div class="service-entry__details">
                <div class="service-visual" aria-hidden="true">
                  <img src="<?= $image ?>" width="<?= $width ?>" height="<?= $height ?>" alt="" loading="lazy" decoding="async">
                </div>
                <p><?= $description ?></p>
                <a class="home-editorial__link" href="/?servico=<?= $slug ?>#formulario-projeto" data-project-type="<?= $slug ?>"
                   aria-label="conversar sobre este serviço: <?= $title ?>">conversar sobre este serviço</a>
              </div>
            </details>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
