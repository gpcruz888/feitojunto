<?php
// Frase de transição entre o portfólio e os diferenciais. As duas linhas
// chegam de lados opostos conforme a rolagem (ver home-editorial.js).
$marqueeLines = ['boas ideias merecem espaço.', 'grandes projetos começam assim.'];
?>
<section class="home-editorial home-statement" data-statement>
  <div class="container">
    <p class="statement">
      <?php foreach ($marqueeLines as $index => $line): ?>
        <span class="statement__line" data-statement-line="<?= $index ?>"><?= $line ?></span>
      <?php endforeach; ?>
    </p>
  </div>
</section>
