<?php if ($recentPosts): ?>
  <section class="blog-recent" id="blog-preview" aria-labelledby="blog-preview-titulo">
    <div class="container">
      <header class="blog-recent__head-row">
        <h2 class="blog-recent__title reveal" id="blog-preview-titulo">ideias que geram<br class="blog-recent__title-break"> resultado<span class="dot-accent">.</span></h2>
        <div class="blog-recent__about reveal reveal-d1">
          <p class="blog-recent__subtitle">conteúdo sobre design, tecnologia e estratégia digital para quem quer crescer.</p>
          <a href="/blog" class="blog-recent__link-all">ver todos os artigos</a>
        </div>
      </header>

      <div class="blog-recent__grid">
        <?php foreach ($recentPosts as $post): ?>
          <?php
            $coverUrl = Security::sanitizeCoverUrl($post['cover_image'] ?? '');
            $category = $post['category_name'] ?? 'Blog';
            $publishedAt = $post['published_at'] ? strtotime($post['published_at']) : false;
          ?>
          <article class="blog-recent__story reveal">
            <a class="blog-recent__story-link" href="/blog/<?= htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') ?>">
              <div class="blog-recent__visual<?= $coverUrl ? '' : ' blog-recent__visual--empty' ?>" aria-hidden="true">
                <?php if ($coverUrl): ?>
                  <img src="<?= htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy" decoding="async">
                <?php endif; ?>
              </div>
              <div class="blog-recent__story-copy">
                <div class="blog-recent__meta">
                  <span><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span>
                  <?php if ($publishedAt !== false): ?>
                    <time datetime="<?= date('Y-m-d', $publishedAt) ?>"><?= date('d/m/Y', $publishedAt) ?></time>
                  <?php endif; ?>
                </div>
                <h3><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
