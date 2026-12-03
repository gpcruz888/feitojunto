<?php
$isHome = isset($isHome) ? $isHome : true;
$homeUrl = '/';
$navPrefix = $isHome ? '' : '/';
?>
  <!-- ==================== HEADER ==================== -->
  <header class="header" id="header">
    <div class="header__bar">
      <a href="<?php echo $homeUrl; ?>" class="header__logo" aria-label="feito. início">
        <span class="brand-mark"><img src="/assets/feitojunto%20logo/1.png" alt="feito."></span>
      </a>
      <nav class="header__nav">
        <ul class="header__links">
          <li><a href="<?php echo $navPrefix; ?>#projetos" class="header__link">projetos</a></li>
          <li><a href="<?php echo $navPrefix; ?>#servicos" class="header__link">serviços</a></li>
          <li><a href="<?php echo $navPrefix; ?>#processo" class="header__link">processo</a></li>
          <li><a href="<?php echo $navPrefix; ?>#sobre" class="header__link">sobre</a></li>
          <li><a href="/blog" class="header__link">blog</a></li>
        </ul>
        <button type="button" class="header__cta" data-open-modal="project-modal" onclick="openProjectModal()">
          <span>iniciar projeto</span>
        </button>
      </nav>
      <button class="header__toggle" id="mobile-toggle" aria-label="menu" aria-expanded="false" aria-controls="mobile-menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?php echo $navPrefix; ?>#projetos" data-mob>projetos</a>
    <a href="<?php echo $navPrefix; ?>#servicos" data-mob>serviços</a>
    <a href="<?php echo $navPrefix; ?>#processo" data-mob>processo</a>
    <a href="<?php echo $navPrefix; ?>#sobre" data-mob>sobre</a>
    <a href="/blog" data-mob>blog</a>
    <a href="/politica-de-privacidade" data-mob>privacidade</a>
    <button type="button" data-mob class="btn btn--white" data-open-modal="project-modal" onclick="openProjectModal()">iniciar projeto</button>
  </div>
