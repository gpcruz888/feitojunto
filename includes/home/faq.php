<?php
// Agenio index.html: accordion-one, com a exclusividade do data-bs-parent nativa.
$faqs = [
    'quanto custa desenvolver um site ou sistema?' => [
        'o investimento depende das necessidades e da complexidade de cada projeto.',
        'antes de começar, conversamos sobre o que precisa ser desenvolvido e preparamos uma proposta com escopo, etapas e valores.',
    ],
    'quanto tempo leva para um projeto ficar pronto?' => [
        'o prazo varia de acordo com o tipo de projeto, suas funcionalidades e a quantidade de conteúdo.',
        'depois de entender as necessidades, definimos um cronograma para o desenvolvimento.',
    ],
    'já tenho um site. vocês podem reformular?' => [
        'sim. podemos avaliar a estrutura atual, entender o que funciona e identificar o que precisa ser atualizado.',
        'dependendo do projeto, a melhor solução pode ser uma reformulação ou uma nova implementação.',
    ],
    'a feito. também cuida de domínio e hospedagem?' => [
        'podemos orientar sobre as necessidades técnicas de domínio, hospedagem e publicação.',
        'a responsabilidade por configuração, contratação ou manutenção desses serviços é definida no escopo de cada projeto.',
    ],
    'vou conseguir atualizar o conteúdo depois?' => [
        'isso depende da estrutura escolhida para o projeto.',
        'quando existe necessidade de atualização frequente, podemos avaliar a implementação de uma área administrativa ou de ferramentas de gerenciamento de conteúdo.',
    ],
    'como funciona o suporte após a publicação?' => [
        'as condições de suporte, manutenção e futuras atualizações são definidas conforme o serviço contratado.',
        'essas informações devem estar claras antes do início do projeto.',
    ],
    'como posso começar um projeto com a feito.?' => [
        'basta preencher o formulário de contato e contar um pouco sobre o que precisa.',
        'a partir dessas informações, podemos conversar sobre as possibilidades e os próximos passos.',
    ],
];
?>
<section class="home-editorial home-faq wpr-faq-area" id="perguntas-frequentes" aria-labelledby="faq-titulo">
  <div class="container">
    <div class="section-inner">
      <div class="section-content-area">
        <header class="home-editorial__intro">
          <h2 class="home-editorial__title reveal" id="faq-titulo">perguntas frequentes<span>.</span></h2>
          <p class="home-editorial__lead">algumas dúvidas costumam aparecer antes de começar um projeto. reunimos aqui as principais.</p>
        </header>
        <div class="accordion-one reveal reveal-d1">
          <?php $faqIndex = 0; foreach ($faqs as $question => $answer): $faqIndex++; ?>
            <details class="accordion-item" name="feito-faq">
              <summary class="accordion-header" id="faq-pergunta-<?= $faqIndex ?>" aria-controls="faq-resposta-<?= $faqIndex ?>">
                <?= $question ?>
                <span class="accordion-icon" aria-hidden="true"></span>
              </summary>
              <div class="accordion-collapse" id="faq-resposta-<?= $faqIndex ?>" role="region" aria-labelledby="faq-pergunta-<?= $faqIndex ?>">
                <div class="accordion-body">
                  <?php foreach ($answer as $paragraph): ?>
                    <p><?= $paragraph ?></p>
                  <?php endforeach; ?>
                  <?php if ($faqIndex === count($faqs)): ?>
                    <a href="#formulario-projeto" class="home-editorial__link">ir ao formulário</a>
                  <?php endif; ?>
                </div>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
