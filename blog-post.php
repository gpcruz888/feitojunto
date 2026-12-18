<?php
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/Env.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Schema.php';
require_once __DIR__ . '/core/Helpers.php';
require_once __DIR__ . '/core/Auth.php';

$slug = trim((string)($_GET['slug'] ?? ''));
if (empty($slug)) {
    header('Location: /blog');
    exit;
}

try {
    Schema::up();
} catch (Exception $e) {
    error_log("Schema initialization in blog-post failed: " . $e->getMessage());
}

$db = Database::getInstance();

$stmt = $db->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug, a.name as author_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN admins a ON p.author_id = a.id 
    WHERE p.slug = ? 
    LIMIT 1
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Artigo não encontrado | feito.';
    $pageDescription = 'O artigo que você procura não foi encontrado.';
    require_once __DIR__ . '/includes/head.php';
    require_once __DIR__ . '/includes/header.php';
    echo "
    <div class='container' style='padding: 160px 20px; text-align: center;'>
      <h1 style='font-size: 32px;'>Artigo não encontrado<span class='dot-accent'>.</span></h1>
      <p style='color: var(--text-white-65); margin: 16px 0 24px 0;'>O artigo pode ter sido removido ou o link está incorreto.</p>
      <a href='/blog' class='btn btn-primary'>Ver todos os artigos</a>
    </div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Se o post não estiver publicado, exige que seja admin autenticado
$isPreview = false;
if ($post['status'] !== 'PUBLICADO') {
    if (!Auth::check()) {
        http_response_code(404);
        header('Location: /blog');
        exit;
    }
    $isPreview = true;
}

// Meta tags dinâmicas
$pageTitle = !empty($post['seo_title']) ? $post['seo_title'] : "{$post['title']} | feito.";
$pageDescription = !empty($post['seo_description']) ? $post['seo_description'] : ($post['excerpt'] ?? 'Artigo publicado no blog da feito.');
$isHome = false;
$bodyClass = 'blog-post-page';

// Tags vinculadas
$tStmt = $db->prepare("
    SELECT t.name FROM tags t 
    JOIN post_tags pt ON t.id = pt.tag_id 
    WHERE pt.post_id = ?
");
$tStmt->execute([$post['id']]);
$postTags = $tStmt->fetchAll(PDO::FETCH_COLUMN);

// Tempo de leitura estimado (200 palavras por minuto)
$wordCount = str_word_count(strip_tags($post['content']));
$readTime = max(1, ceil($wordCount / 200));

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Reading Progress Bar -->
  <div class="reading-progress-bar" id="reading-progress"></div>

  <?php if ($isPreview): ?>
    <div style="background: var(--accent); color: #ffffff; text-align: center; padding: 12px 16px; font-size: 13px; font-weight: 700; position: sticky; top: 0; z-index: 1000; display: flex; justify-content: center; align-items: center; gap: 12px;">
      <span>• MODO DE PRÉ-VISUALIZAÇÃO • Este artigo está como <strong><?php echo Helpers::e($post['status']); ?></strong> e não está público.</span>
      <a href="/admin/blog/editar?id=<?php echo (int)$post['id']; ?>" style="background: #ffffff; color: #090909; padding: 4px 12px; border-radius: var(--radius-pill); text-decoration: none; font-size: 11px; font-weight: 700;">Voltar ao Editor</a>
    </div>
  <?php endif; ?>

  <!-- ==================== POST HEADER / HERO ==================== -->
  <main class="container">
    <article class="blog-article">
      
      <a href="/blog" class="blog-article__back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        <span>voltar para todos os artigos</span>
      </a>

      <?php if (!empty($post['category_name'])): ?>
        <div class="blog-article__cat">
          <?php echo Helpers::e($post['category_name']); ?>
        </div>
      <?php endif; ?>

      <h1 class="blog-article__title">
        <?= Helpers::e($post['title']) ?><?php if (!preg_match('/[.!?…]$/u', rtrim($post['title']))): ?><span class="dot-accent">.</span><?php endif; ?>
      </h1>

      <?php if (!empty($post['excerpt'])): ?>
        <p class="blog-article__excerpt">
          <?php echo Helpers::e($post['excerpt']); ?>
        </p>
      <?php endif; ?>

      <!-- Post Meta Bar with Author & Share Actions -->
      <div class="blog-article__meta">
        <div class="blog-article__meta-left">
          <span>Por <strong class="blog-article__author-name"><?php echo Helpers::e($post['author_name'] ?? 'Equipe feito.'); ?></strong></span>
          <span class="blog-article__meta-dot">•</span>
          <span><?php echo Helpers::formatDate($post['published_at'] ?: $post['created_at'], false); ?></span>
          <span class="blog-article__meta-dot">•</span>
          <span><?php echo $readTime; ?> min de leitura</span>
        </div>

        <div class="blog-article__share">
          <span class="blog-article__share-label">compartilhar:</span>
          <?php
            $appBaseUrl = rtrim((string)Env::get('APP_URL', 'https://feitojunto.com'), '/');
            $currentUrl = $appBaseUrl . '/blog/' . rawurlencode((string)$post['slug']);
            $encodedUrl = urlencode($currentUrl);
            $encodedTitle = urlencode((string)$post['title']);
          ?>
          <a href="https://api.whatsapp.com/send?text=<?php echo $encodedTitle . '%20' . $encodedUrl; ?>" target="_blank" rel="noopener" class="blog-article__share-btn" title="Compartilhar no WhatsApp">whatsapp</a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $encodedUrl; ?>" target="_blank" rel="noopener" class="blog-article__share-btn" title="Compartilhar no LinkedIn">linkedin</a>
          <button type="button" class="blog-article__share-btn" onclick="copyArticleUrl()" title="Copiar link do artigo">copiar link</button>
        </div>
      </div>

      <!-- Cover Image -->
      <?php if (!empty($post['cover_image'])): ?>
        <?php
          $coverSrc = Helpers::coverUrl($post['cover_image']);
        ?>
        <?php if (!empty($coverSrc)): ?>
        <div class="blog-article__cover">
          <img src="<?php echo Helpers::e($coverSrc); ?>" alt="<?php echo Helpers::e(trim((string)($post['cover_alt'] ?? '')) !== '' ? $post['cover_alt'] : $post['title']); ?>" loading="eager" fetchpriority="high">
        </div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- Post Content -->
      <div class="post-content">
        <?php 
        if (strip_tags((string)$post['content']) !== (string)$post['content']) {
            echo Security::sanitizeHtml((string)$post['content']);
        } else {
            echo nl2br(Helpers::e((string)$post['content']));
        }
        ?>
      </div>

      <!-- Tags -->
      <?php if (!empty($postTags)): ?>
        <div class="blog-article__tags">
          <span class="blog-article__tags-label">Tags:</span>
          <?php foreach ($postTags as $tag): ?>
            <span class="blog-article__tag-pill">
              #<?php echo Helpers::e($tag); ?>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Final Post Conversion CTA Box -->
      <div class="blog-article__cta-box">
        <div class="blog-article__cta-badge">pronto para evoluir?</div>
        <h2 class="blog-article__cta-title">Vamos construir seu próximo projeto feito junto<span class="dot-accent">.</span></h2>
        <p class="blog-article__cta-sub">
          Transformamos a presença digital de empresas com tecnologia de alta performance, design impecável e estratégia orientada a resultados.
        </p>
        <button type="button" class="btn btn--ink" data-open-modal="project-modal" onclick="openProjectModal()">
          iniciar projeto
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </button>
      </div>

    </article>
  </main>

  <div class="toast-notice" id="toast-copied" role="status" aria-live="polite">Link copiado para a área de transferência!</div>

  <script>
  // Reading Progress Bar
  window.addEventListener('scroll', function() {
    var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var scrolled = (winScroll / height) * 100;
    var bar = document.getElementById('reading-progress');
    if (bar) bar.style.width = scrolled + '%';
  });

  // Copy Link Function
  function copyArticleUrl() {
    navigator.clipboard.writeText(window.location.href).then(function() {
      var toast = document.getElementById('toast-copied');
      if (toast) {
        toast.classList.add('show');
        setTimeout(function(){ toast.classList.remove('show'); }, 3000);
      }
    });
  }
  </script>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/whatsapp-fab.php';
?>
  <script src="/script.js?v=<?= time(); ?>"></script>
</body>
</html>
