<?php
// agenio/contact.html e index.html: section-inner em duas colunas,
// com single-input e linhas de base no formulário. A API da feito. não recebe arquivos.
$projectTypes = require __DIR__ . '/service-types.php';
$requestedService = $_GET['servico'] ?? '';
$selectedService = is_string($requestedService) && isset($projectTypes[$requestedService]) ? $requestedService : '';
?>
  <section class="home-editorial home-contact wpr-contact-area" id="contato" aria-labelledby="contato-titulo">
    <div class="container">
      <div class="section-inner home-contact__inner">
        <div class="left-content-area home-contact__copy reveal">
          <div>
            <h2 class="home-editorial__title" id="contato-titulo">conte sobre o seu projeto<span>.</span></h2>
            <p class="home-editorial__lead">queremos conhecer sua empresa e entender o que você precisa desenvolver.</p>
          </div>
          <div class="get-in-touch home-contact__channels">
            <ul>
              <li><a class="home-editorial__link" href="mailto:contato@feitojunto.com">contato@feitojunto.com</a></li>
              <li><a class="home-editorial__link" href="https://api.whatsapp.com/send/?phone=5511946898620&amp;text=Ol%C3%A1%2C+Gabriel%21+Vim+pelo+site+do+feito+junto+e+gostaria+de+conversar+sobre+um+projeto+para+minha+empresa.&amp;type=phone_number&amp;app_absent=0" target="_blank" rel="noopener">whatsapp · +55 11 94689-8620</a></li>
            </ul>
          </div>
        </div>

        <div class="contact-form-area home-contact__form-area reveal reveal-d1" id="formulario-projeto">
          <form id="project-briefing-form" method="post" action="/api/send-mail.php" aria-labelledby="contato-titulo">
            <div class="home-contact__trap" aria-hidden="true" inert>
              <label for="form-website">site da empresa</label>
              <input type="text" id="form-website" name="_hp" autocomplete="off" tabindex="-1">
            </div>
            <input type="hidden" name="source" value="site_home">

            <div class="single-input home-contact__field">
              <label for="form-nome">seu nome</label>
              <input type="text" id="form-nome" name="nome" placeholder="como podemos chamar você?" autocomplete="name" maxlength="120" required>
            </div>
            <div class="single-input home-contact__field">
              <label for="form-email">seu e-mail</label>
              <input type="email" id="form-email" name="email" placeholder="seuemail@empresa.com.br" autocomplete="email" maxlength="150" required>
            </div>
            <div class="single-input home-contact__field">
              <label for="form-telefone">seu telefone</label>
              <input type="tel" id="form-telefone" name="whatsapp" placeholder="(11) 99999-9999" autocomplete="tel" maxlength="40">
            </div>
            <div class="single-input home-contact__field">
              <label for="form-tipo">o que você precisa?</label>
              <select id="form-tipo" name="tipo_projeto">
                <option value="">selecione o tipo de projeto</option>
                <?php foreach ($projectTypes as $slug => $label): ?>
                  <option value="<?= $slug ?>"<?= $selectedService === $slug ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="single-input home-contact__field">
              <label for="form-msg">sobre o projeto</label>
              <textarea id="form-msg" name="mensagem" rows="4" maxlength="4000" placeholder="conte um pouco sobre sua empresa e o que você gostaria de desenvolver." required></textarea>
            </div>

            <div class="form-btn-area home-contact__submit-area">
              <button type="submit" class="home-contact__submit">
                <span data-submit-label>enviar meu projeto</span>
              </button>
            </div>
          </form>
          <p class="home-contact__error" data-contact-error role="alert"></p>

          <div class="home-contact__success" data-contact-success hidden>
            <h4 tabindex="-1">mensagem enviada.</h4>
            <p>recebemos as informações do seu projeto. entraremos em contato pelo e-mail informado.</p>
            <button type="button" class="home-editorial__link" data-contact-reset>enviar outra mensagem</button>
          </div>
        </div>
      </div>
    </div>
  </section>
