<?php
$pageTitle = 'feito. presença digital feita do jeito certo.';
$pageDescription = 'feito. — sua presença digital, feita do jeito certo. Sites, landing pages e sistemas web desenvolvidos para empresas.';
$isHome = true;
$bodyClass = '';
$homeEditorial = true;

// Busca os posts recentes publicados
$recentPosts = [];
try {
    require_once __DIR__ . '/core/Database.php';
    require_once __DIR__ . '/core/Schema.php';
    Schema::up();
    $db = Database::getInstance();
    $stmt = $db->prepare("
        SELECT p.id, p.title, p.slug, p.excerpt, p.cover_image, p.published_at, c.name as category_name
        FROM posts p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.status = 'PUBLICADO'
        ORDER BY p.published_at DESC
        LIMIT 3
    ");
    $stmt->execute();
    $recentPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentPosts = [];
}

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- ==================== HERO ==================== -->
  <section class="hero" id="hero" aria-labelledby="hero-title">
    <div class="hero__media" aria-hidden="true">
      <video class="hero__video-element" autoplay loop muted playsinline preload="auto" poster="assets/video/hero-poster.jpg">
        <source src="assets/video/hero-bg.mp4" type="video/mp4">
      </video>
    </div>

    <div class="hero__frame">
      <p class="hero__scope">
        <span>sites</span>
        <span>landing pages</span>
        <span>sistemas web</span>
      </p>

      <h1 class="hero__title" id="hero-title">
        <span class="hero__line"><span>sua presença</span></span>
        <span class="hero__line hero__line--indent"><span>digital, feita</span></span>
        <span class="hero__line"><span>do jeito certo<span class="hero__dot dot-accent">.</span></span></span>
      </h1>

      <div class="hero__aside">
        <p class="hero__subtitle">
          desenvolvemos produtos digitais estratégicos que conectam marcas às pessoas e geram resultados reais.
        </p>
        <div class="hero__actions">
          <button type="button" class="btn btn--white hero__cta" data-open-modal="project-modal" onclick="openProjectModal()">
            iniciar projeto
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
          </button>
          <a href="https://api.whatsapp.com/send/?phone=5511946898620&text=Ol%C3%A1%2C+Gabriel%21+Vim+pelo+site+do+feito+junto+e+gostaria+de+conversar+sobre+um+projeto+para+minha+empresa.&type=phone_number&app_absent=0" target="_blank" rel="noopener" class="hero__link">
            ou fale no whatsapp
          </a>
        </div>
      </div>

      <div class="hero__base">
        <dl class="hero__stats" data-count-delay="1300">
          <div class="hero__stat">
            <dt class="hero__stat-label">de experiência no digital</dt>
            <dd class="hero__stat-value stat-card__number" data-target="9" data-prefix="+" data-suffix=" anos">+9 anos</dd>
          </div>
          <div class="hero__stat">
            <dt class="hero__stat-label">projetos realizados</dt>
            <dd class="hero__stat-value stat-card__number" data-target="200" data-prefix="+" data-suffix="">+200</dd>
          </div>
          <div class="hero__stat">
            <dt class="hero__stat-label">de cliques transformados em resultados</dt>
            <dd class="hero__stat-value stat-card__number" data-target="10" data-prefix="+" data-suffix="M">+10M</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/home/services.php'; ?>

<?php require __DIR__ . '/includes/home/works.php'; ?>
<?php require __DIR__ . '/includes/home/portfolio.php'; ?>
<?php require __DIR__ . '/includes/home/marquee.php'; ?>
<?php require __DIR__ . '/includes/home/why.php'; ?>

<?php require __DIR__ . '/includes/home/process.php'; ?>

  <!-- ==================== CLIENTS ==================== -->
  <section class="clients" id="clientes" aria-labelledby="clientes-titulo">
    <div class="container">
      <h2 class="clients__title reveal" id="clientes-titulo">marcas com quem<br>trabalhamos<span class="dot-accent">.</span></h2>
      <ul class="clients__list reveal reveal-d1">
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/intelbras.svg" alt="Intelbras" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/kawasaki.svg" alt="Kawasaki" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/3coracoes.svg" alt="3 Corações" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/leveros.svg" alt="Leveros" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/momesso.svg" alt="Momesso" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/cantagallo.svg" alt="Cantagallo" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/bonini-guedes.svg" alt="Bonini Guedes" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/dm11.svg" alt="DM11" loading="lazy" decoding="async"></li>
        <li class="client-logo-item"><img class="client-logo-img" src="assets/clientes/lumiss.svg" alt="Lumiss" loading="lazy" decoding="async"></li>
      </ul>
    </div>
  </section>

<?php require __DIR__ . '/includes/home/testimonials.php'; ?>

<?php require __DIR__ . '/includes/home/blog.php'; ?>

<?php require __DIR__ . '/includes/home/founder.php'; ?>
<?php require __DIR__ . '/includes/home/faq.php'; ?>
<?php require __DIR__ . '/includes/home/project-cta.php'; ?>
<?php require __DIR__ . '/includes/home/contact.php'; ?>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/whatsapp-fab.php';
?>

  <script src="/script.js?v=<?= time(); ?>"></script>
  <script src="/assets/js/hero.js?v=<?= filemtime(__DIR__ . '/assets/js/hero.js') ?>" defer></script>
  <script src="/assets/js/home-editorial.js?v=<?= filemtime(__DIR__ . '/assets/js/home-editorial.js') ?>" defer></script>
</body>
</html>
