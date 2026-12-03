<?php
$testimonials = [
    [
        'quote' => 'O trabalho do feito. foi essencial para a evolução da nossa presença digital. Organização, agilidade e um resultado acima do esperado.',
        'name' => 'Bruno Gabriel',
        'company' => 'Santa Maria Imobiliária',
    ],
    [
        'quote' => 'A clareza no processo e a atenção meticulosa aos detalhes nos permitiram lançar nossa nova plataforma com velocidade e alto nível técnico.',
        'name' => 'Camila Duarte',
        'company' => 'Discover Tech',
    ],
];
?>
<section class="testimonial" id="depoimentos" aria-labelledby="depoimentos-titulo">
  <div class="container testimonial__inner">
    <h2 class="testimonial__title reveal" id="depoimentos-titulo">quem já fez junto<span class="dot-accent">.</span></h2>
    <div class="reveal reveal-d1" data-testimonials>
      <div class="testimonial__quotes" id="depoimentos-lista" aria-live="polite">
        <?php foreach ($testimonials as $index => $testimonial): ?>
          <figure class="testimonial__entry<?= $index === 0 ? ' is-active' : '' ?>" aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">
            <blockquote class="testimonial__text"><p><span class="testimonial__mark" aria-hidden="true">“</span><?= htmlspecialchars($testimonial['quote']) ?>”</p></blockquote>
            <figcaption class="testimonial__author">
              <strong><?= htmlspecialchars($testimonial['name']) ?></strong>
              <span class="testimonial__role"><?= htmlspecialchars($testimonial['company']) ?></span>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <?php if (count($testimonials) > 1): ?>
        <div class="testimonial__nav" role="group" aria-label="escolher depoimento" hidden>
          <?php foreach ($testimonials as $index => $testimonial): ?>
            <button type="button" data-testimonial-index="<?= $index ?>" aria-controls="depoimentos-lista" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                    aria-label="depoimento de <?= htmlspecialchars($testimonial['name']) ?>"><?= sprintf('%02d', $index + 1) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
