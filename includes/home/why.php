<?php
$advantages = [
    ['você conversa com quem faz.', 'participação direta nas decisões e uma comunicação próxima durante o projeto.'],
    ['o projeto acompanha o seu negócio.', 'antes de definir a solução, entendemos suas necessidades, seus processos e seus objetivos.'],
    ['experiência que faz diferença.', 'uma trajetória construída em diferentes projetos, mercados e necessidades.'],
    ['o trabalho não termina na aparência.', 'navegação, responsividade e funcionamento também fazem parte das decisões.'],
];
?>
<section class="home-editorial home-why" id="diferenciais" aria-labelledby="diferenciais-titulo">
  <div class="container why-layout">
    <div class="why-intro reveal">
      <h2 class="home-editorial__title" id="diferenciais-titulo">por que nos escolher<span>.</span></h2>
      <p class="home-editorial__lead">escolher quem vai desenvolver seu projeto também é decidir quem vai participar das próximas etapas do seu negócio.</p>
      <a class="home-editorial__link" href="#formulario-projeto">vamos falar sobre o seu projeto</a>
    </div>
    <ol class="why-list">
      <?php foreach ($advantages as $index => [$title, $description]): ?>
        <li class="why-item reveal">
          <h3><?= $title ?></h3>
          <p><?= $description ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
