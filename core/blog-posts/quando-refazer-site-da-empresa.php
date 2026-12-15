<?php
// Caderno editorial de dezembro de 2026 — artigo 04.
return [
    'title' => 'como saber se está na hora de refazer o site da sua empresa?',
    'slug' => 'quando-refazer-site-da-empresa',
    'category' => 'design-e-produto',
    'excerpt' => 'um site pode envelhecer antes mesmo de parecer antigo. entenda como identificar problemas de conteúdo, experiência e tecnologia e decidir entre ajustes pontuais e uma reformulação completa.',
    'cover_image' => '/assets/blog/posts/quando-refazer-site-da-empresa-capa.webp',
    'cover_alt' => 'mão reorganizando fragmentos gráficos em preto e branco sobre fundo verde-limão: à esquerda, peças soltas; à direita, uma nova composição ordenada',
    'published_at' => '2026-12-10 09:00:00',
    'seo_title' => 'Reformulação de sites: quando refazer o site da empresa?',
    'seo_description' => 'saiba quando reformular o site da sua empresa, quais sinais avaliar e como preservar conteúdo, acessos e endereços durante a mudança.',
    'tags' => ['reformulação de sites', 'redesign de site', 'modernização de sites', 'site institucional', 'experiência do usuário', 'desenvolvimento web', 'migração de site'],
    'content' => <<<'HTML'
<p class="pc-lead">uma empresa mudou de endereço, ampliou seus serviços e passou a atender um público diferente. no entanto, seu site continua apresentando a organização como ela era há cinco anos.</p>
<p>quem conhece a empresa pessoalmente percebe sua evolução. quem chega pela internet encontra uma versão que já não corresponde à realidade.</p>
<p>esse descompasso é uma das razões para considerar a reformulação de um site institucional. mas a idade de uma interface, por si só, não determina a necessidade de reconstruí-la.</p>

<h2>o que realmente indica que um site precisa mudar?</h2>

<h3>a empresa evoluiu, mas a estrutura permaneceu a mesma</h3>
<p>novos serviços não encontram espaço adequado na navegação. informações importantes aparecem em páginas secundárias. a equipe precisa improvisar banners ou arquivos em PDF porque o site não permite organizar o conteúdo de outra maneira.</p>
<p>quando essas limitações se tornam recorrentes, vale investigar se a arquitetura da informação ainda representa o negócio. adicionar páginas sem rever suas relações pode tornar a experiência cada vez mais difícil de compreender.</p>

<h3>tarefas simples exigem esforço demais</h3>
<p>abra o site em um celular e tente realizar três tarefas:</p>

<ol class="pc-steps pc-wide">
  <li><span class="pc-steps__n">01</span><strong>descobrir o que a empresa faz</strong>sem conhecer o negócio de antemão.</li>
  <li><span class="pc-steps__n">02</span><strong>localizar um serviço</strong>pela navegação, sem atalhos.</li>
  <li><span class="pc-steps__n">03</span><strong>entrar em contato</strong>até a mensagem ser enviada.</li>
</ol>

<p>depois, peça a alguém que não conhece o negócio para realizar as mesmas tarefas. observe onde surgem dúvidas, retornos desnecessários e caminhos que terminam sem resposta.</p>
<p>uma avaliação como essa ajuda a encontrar problemas que a familiaridade da equipe com o próprio site pode esconder.</p>

<h3>cada alteração se tornou um pequeno projeto</h3>
<p>quando atualizar uma fotografia ou corrigir um horário exige intervenção no código, a manutenção do conteúdo pode se tornar pouco prática. isso não significa que todo site precise de um painel administrativo. significa que a tecnologia precisa acompanhar a frequência e o tipo de mudança que a empresa realiza.</p>

<figure class="pc-figure pc-full">
  <img src="/assets/blog/posts/quando-refazer-site-da-empresa-figura.webp" alt="mão movendo peças gráficas pretas, brancas e cinza sobre fundo verde-limão, recompondo módulos de uma interface" width="1600" height="900" loading="lazy" decoding="async">
  <figcaption>reformular não é descartar tudo: é reorganizar o que continua útil e substituir o que deixou de funcionar.</figcaption>
</figure>

<h2>redesign e reconstrução são a mesma coisa?</h2>

<div class="pc-compare pc-wide">
  <div class="pc-compare__col">
    <span class="pc-label">a camada visível</span>
    <h3>redesign</h3>
    <p>uma revisão da experiência visual e de interação. pode envolver:</p>
    <ul>
      <li>tipografia e hierarquia;</li>
      <li>navegação;</li>
      <li>componentes;</li>
      <li>organização do conteúdo.</li>
    </ul>
  </div>
  <div class="pc-compare__col pc-compare__col--accent">
    <span class="pc-label">a base</span>
    <h3>reconstrução técnica</h3>
    <p>pode substituir aquilo que sustenta o site:</p>
    <ul>
      <li>a base de código;</li>
      <li>a plataforma utilizada.</li>
    </ul>
  </div>
</div>

<p>às vezes, é possível melhorar significativamente a experiência mantendo a tecnologia existente. em outros casos, a estrutura atual limita as mudanças necessárias ou dificulta sua manutenção.</p>

<blockquote class="pc-quote"><p>a decisão começa por um diagnóstico, não pela escolha de uma nova ferramenta<span>.</span></p></blockquote>

<h2>como evitar perder o que o site já conquistou no Google?</h2>
<p>uma reformulação precisa considerar os endereços que já existem na web. uma página antiga pode receber visitantes por pesquisas, links de outros sites ou favoritos armazenados há anos.</p>
<p>se os endereços precisarem mudar, a orientação do Google é mapear as URLs antigas para destinos novos equivalentes e configurar redirecionamentos permanentes quando apropriado. também é importante atualizar os links internos, revisar o sitemap e acompanhar a indexação pelo Search Console.</p>

<div class="pc-table-wrap pc-wide">
  <table class="pc-table">
    <thead>
      <tr><th>endereço antigo</th><th>novo destino</th><th class="pc-table__accent">o que fazer</th></tr>
    </thead>
    <tbody>
      <tr><th>/servicos.html</th><td>/servicos</td><td>redirecionamento permanente para a página equivalente.</td></tr>
      <tr><th>/quem-somos</th><td>/sobre</td><td>redirecionamento permanente e atualização dos links internos.</td></tr>
      <tr><th>/promocao-antiga</th><td>sem equivalente</td><td>avaliar caso a caso, em vez de enviar tudo para a página inicial.</td></tr>
    </tbody>
  </table>
  <p class="pc-note"><span class="pc-label">exemplo</span>endereços ilustrativos. o mapeamento real parte da lista completa de URLs do site atual.</p>
</div>

<p>mudanças podem provocar oscilações temporárias na busca. um redesign não garante melhores posições, mesmo quando o novo site é tecnicamente superior.</p>

<h2>o que preservar durante a reformulação?</h2>
<p>antes de iniciar, vale reunir:</p>
<ul class="pc-checklist">
<li>páginas que ainda respondem a dúvidas relevantes;</li>
<li>dados de acesso e desempenho, quando disponíveis;</li>
<li>imagens e materiais cuja utilização esteja autorizada;</li>
<li>endereços importantes e integrações existentes;</li>
<li>elementos da identidade visual que continuam válidos.</li>
</ul>
<p>essa revisão evita que uma mudança estética elimine conhecimento útil acumulado ao longo do tempo.</p>

<p class="pc-related"><span class="pc-label">leia também</span><a href="/blog/por-que-sites-demoram-para-carregar">por que alguns sites demoram tanto para carregar?</a></p>

<h2>ajustar ou começar de novo?</h2>

<div class="pc-spectrum pc-wide">
  <div class="pc-spectrum__bar"></div>
  <ol class="pc-spectrum__points pc-spectrum__points--2">
    <li><strong>melhorias graduais</strong>o problema está localizado em algumas páginas ou componentes.</li>
    <li><strong>reformulação ampla</strong>navegação, identidade, conteúdo e tecnologia apresentam limitações relacionadas entre si.</li>
  </ol>
</div>

<p>se o problema está localizado em algumas páginas ou componentes, melhorias graduais podem ser suficientes. se a navegação, a identidade, o conteúdo e a tecnologia apresentam limitações relacionadas entre si, uma reformulação mais ampla merece ser considerada.</p>
<p>na feito., desenvolvemos e reformulamos sites a partir da compreensão do negócio e das necessidades de quem utiliza a interface. o objetivo é descobrir o que precisa mudar e preservar aquilo que ainda funciona.</p>

<p class="pc-related"><span class="pc-label">leia também</span><a href="/blog/manutencao-de-sites-depois-da-publicacao">o que acontece depois que um site é publicado?</a></p>

<div class="pc-refs">
  <span class="pc-label">referências</span>
  <ol>
    <li><a href="https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes?hl=pt-BR" target="_blank">mudanças e migrações de sites</a><span>Google Search Central</span></li>
  </ol>
</div>
HTML,
];
