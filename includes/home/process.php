<?php
// Etapas do processo. No desktop, o quadro à esquerda acompanha a leitura
// e troca de imagem conforme a etapa ativa; no celular, cada etapa traz a sua.
$steps = [
    [
        'title' => 'entender',
        'body' => [
            'começamos conhecendo o negócio, os objetivos e as necessidades do projeto.',
            'essa conversa ajuda a definir o que precisa ser resolvido e quais caminhos fazem sentido seguir.',
        ],
        'image' => '/assets/sessao/01%20%281%29.webp',
    ],
    [
        'title' => 'estruturar',
        'body' => [
            'com o escopo definido, organizamos conteúdos, funcionalidades e fluxos.',
            'é o momento de estabelecer a estrutura que orientará a experiência e o desenvolvimento.',
        ],
        'image' => '/assets/sessao/02%20%281%29.webp',
    ],
    [
        'title' => 'construir',
        'body' => [
            'transformamos o planejamento em uma solução funcional.',
            'as interfaces, interações e funcionalidades são desenvolvidas e revisadas conforme as necessidades do projeto.',
        ],
        'image' => '/assets/sessao/03%20%281%29.webp',
    ],
    [
        'title' => 'testar e publicar',
        'body' => [
            'antes da publicação, verificamos o funcionamento, a navegação e a adaptação aos diferentes dispositivos.',
            'depois dos ajustes e da aprovação, o projeto é preparado para entrar no ar.',
        ],
        'image' => '/assets/sessao/04%20%281%29.webp',
    ],
];
?>
<section class="home-editorial home-process" id="processo" aria-labelledby="processo-titulo">
  <div class="container">
    <header class="process-head">
      <h2 class="home-editorial__title chapter-title reveal" id="processo-titulo">um projeto não começa com uma tela<span>.</span></h2>
      <div class="process-head__aside reveal reveal-d1">
        <div class="home-editorial__lead">
          <p>antes de definir aparência ou tecnologia, precisamos entender o que será desenvolvido, quem vai utilizar e quais necessidades o projeto deve atender.</p>
          <p>a partir disso, cada etapa ganha uma direção mais clara.</p>
        </div>
        <a class="home-editorial__link" href="#formulario-projeto">iniciar projeto</a>
      </div>
    </header>

    <div class="process-body" data-process>
      <figure class="process-stage" aria-hidden="true">
        <?php foreach ($steps as $index => $step): ?>
          <img src="<?= htmlspecialchars($step['image'], ENT_QUOTES, 'UTF-8') ?>" width="1208" height="640" alt="" loading="lazy" decoding="async"
               data-process-image="<?= $index ?>"<?= $index === 0 ? ' class="is-active"' : '' ?>>
        <?php endforeach; ?>
      </figure>

      <ol class="process-steps">
        <?php foreach ($steps as $index => $step): ?>
          <li class="process-step<?= $index === 0 ? ' is-active' : '' ?>" data-process-step="<?= $index ?>">
            <div class="process-step__media" aria-hidden="true">
              <img src="<?= htmlspecialchars($step['image'], ENT_QUOTES, 'UTF-8') ?>" width="1208" height="640" alt="" loading="lazy" decoding="async">
            </div>
            <span class="process-step__number" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
            <h3 class="process-step__title"><?= $step['title'] ?>.</h3>
            <?php foreach ($step['body'] as $paragraph): ?>
              <p><?= $paragraph ?></p>
            <?php endforeach; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
