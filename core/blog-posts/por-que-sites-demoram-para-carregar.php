<?php
// Caderno editorial de dezembro de 2026 — artigo 08.
return [
    'title' => 'por que alguns sites demoram tanto para carregar?',
    'slug' => 'por-que-sites-demoram-para-carregar',
    'category' => 'tecnologia-e-dev',
    'excerpt' => 'a velocidade de um site envolve muito mais do que a hospedagem. descubra o que acontece entre abrir uma página e conseguir utilizá-la, e como avaliar o desempenho de verdade.',
    'cover_image' => '/assets/blog/posts/por-que-sites-demoram-para-carregar-capa.webp',
    'cover_alt' => 'sequência de placas de acrílico transparentes, como camadas de uma página web, interrompida por um bloco preto pesado sobre uma base verde-limão',
    'published_at' => '2026-12-14 09:00:00',
    'seo_title' => 'Site lento: causas e como melhorar o desempenho web',
    'seo_description' => 'entenda por que um site fica lento, como imagens, código e hospedagem afetam o desempenho e o que as métricas Core Web Vitals revelam.',
    'tags' => ['otimização de sites', 'site lento', 'velocidade de site', 'performance web', 'Core Web Vitals', 'PageSpeed Insights', 'experiência do usuário', 'desenvolvimento web'],
    'content' => <<<'HTML'
<p class="pc-lead">você abre um site pelo celular. o fundo aparece, o título surge logo depois e, quando tenta tocar em um botão, uma imagem termina de carregar e desloca o conteúdo da página.</p>

<blockquote class="pc-quote"><p>o site abriu. ainda assim, a experiência não foi boa<span>.</span></p></blockquote>

<p>essa situação ajuda a compreender por que avaliar a velocidade de um site exige mais do que medir o tempo até aparecer alguma coisa na tela.</p>

<h2>o que acontece quando uma página é aberta?</h2>
<p>o navegador precisa localizar o servidor, receber os recursos necessários e interpretar as instruções que formam a página. durante esse processo, pode buscar imagens, fontes, estilos, scripts e informações adicionais.</p>

<div class="pc-chart pc-wide reveal">
  <p class="pc-chart__title">do toque no link até uma página utilizável</p>
  <p class="pc-chart__sub">sequência ilustrativa. a ordem e a duração reais variam conforme a página, a conexão e o aparelho.</p>
  <div class="pc-rows">
    <div class="pc-row"><span class="pc-row__label"><strong>servidor</strong>localizar e receber a resposta</span><span class="pc-row__track"><span class="pc-bar pc-bar--muted pc-w-12"></span></span><span class="pc-row__value">resposta inicial</span></div>
    <div class="pc-row"><span class="pc-row__label"><strong>estilos e fontes</strong>a página ganha forma</span><span class="pc-row__track"><span class="pc-bar pc-bar--muted pc-o-12 pc-w-14"></span></span><span class="pc-row__value">texto aparece</span></div>
    <div class="pc-row pc-row--accent"><span class="pc-row__label"><strong>imagem principal</strong>o maior elemento visível</span><span class="pc-row__track"><span class="pc-bar pc-o-22 pc-w-30"></span></span><span class="pc-row__value">LCP</span></div>
    <div class="pc-row pc-row--accent"><span class="pc-row__label"><strong>scripts e ferramentas</strong>disputam o processamento</span><span class="pc-row__track"><span class="pc-bar pc-bar--line pc-o-26 pc-w-52"></span></span><span class="pc-row__value">INP</span></div>
    <div class="pc-row pc-row--accent"><span class="pc-row__label"><strong>imagem sem espaço reservado</strong>chega e empurra o conteúdo</span><span class="pc-row__track"><span class="pc-bar pc-bar--soft pc-o-60 pc-w-14"></span></span><span class="pc-row__value">CLS</span></div>
  </div>
  <div class="pc-axis"><span class="pc-axis__scale"><span>toque no link</span><span>tempo →</span></span></div>
</div>

<p>a quantidade de trabalho e a ordem em que ele acontece influenciam o momento em que o visitante consegue ver e utilizar o conteúdo. a conexão e a capacidade de processamento do dispositivo também interferem.</p>

<h2>quais são as principais causas de um site lento?</h2>

<h3>imagens maiores do que o necessário</h3>
<p>uma fotografia de alta resolução pode ser importante em um portfólio. mas enviar o mesmo arquivo enorme para todos os visitantes, independentemente da tela, pode gerar transferências desnecessárias.</p>
<p>formatos adequados, compressão, dimensões responsivas e carregamento seletivo ajudam a equilibrar qualidade visual e desempenho. uma imagem principal que precisa aparecer imediatamente exige tratamento diferente de outra localizada no final da página.</p>

<h3>código que disputa atenção com o conteúdo</h3>
<p>animações, bibliotecas e ferramentas de terceiros podem oferecer funcionalidades úteis. ao mesmo tempo, seus scripts podem consumir recursos de rede e processamento.</p>
<p>a otimização começa por identificar o que realmente precisa ser executado naquele momento. retirar uma funcionalidade importante para conquistar uma pontuação melhor pode prejudicar o produto.</p>

<h3>infraestrutura e processamento no servidor</h3>
<p>a resposta inicial de uma página pode depender da hospedagem, da arquitetura da aplicação, das consultas realizadas e da maneira como informações são armazenadas temporariamente em cache.</p>
<p>contratar uma infraestrutura mais cara pode ajudar em alguns cenários, mas não resolve automaticamente problemas de código, consultas ineficientes ou recursos excessivos.</p>

<figure class="pc-figure pc-full">
  <img src="/assets/blog/posts/por-que-sites-demoram-para-carregar-figura.webp" alt="placas de acrílico transparentes enfileiradas com um painel preto espesso no meio da sequência, sobre base verde-limão e fundo branco" width="1600" height="900" loading="lazy" decoding="async">
  <figcaption>camadas leves passam rápido. uma camada pesada segura todas as que vêm depois dela.</figcaption>
</figure>

<h2>como o Google avalia aspectos da experiência?</h2>
<p>as Core Web Vitals são três métricas relacionadas a diferentes momentos da utilização de uma página:</p>

<div class="pc-grid pc-wide">
  <div class="pc-grid__item">
    <span class="pc-grid__n">LCP</span>
    <span class="pc-grid__title">carregamento</span>
    <span class="pc-grid__text">quanto tempo o principal elemento de conteúdo visível leva para aparecer, segundo a definição da métrica.</span>
    <div class="pc-meter"><span><b>até 2,5 s</b>bom</span><span><b>até 4 s</b>a melhorar</span><span><b>acima de 4 s</b>ruim</span></div>
  </div>
  <div class="pc-grid__item">
    <span class="pc-grid__n">INP</span>
    <span class="pc-grid__title">resposta</span>
    <span class="pc-grid__text">a capacidade de resposta da página às interações de quem está usando.</span>
    <div class="pc-meter"><span><b>até 200 ms</b>bom</span><span><b>até 500 ms</b>a melhorar</span><span><b>acima de 500 ms</b>ruim</span></div>
  </div>
  <div class="pc-grid__item">
    <span class="pc-grid__n">CLS</span>
    <span class="pc-grid__title">estabilidade</span>
    <span class="pc-grid__text">deslocamentos inesperados dos elementos durante a experiência.</span>
    <div class="pc-meter"><span><b>até 0,1</b>bom</span><span><b>até 0,25</b>a melhorar</span><span><b>acima de 0,25</b>ruim</span></div>
  </div>
</div>

<p class="pc-note"><span class="pc-label">referência</span>limites recomendados pelo Google, avaliados sobre 75% das visitas de cada página.</p>

<p>na prática, uma página pode apresentar o conteúdo rapidamente e ainda responder mal ao toque. outra pode carregar de maneira progressiva, mas deslocar elementos enquanto o leitor interage com eles.</p>
<p>o Google considera as Core Web Vitals em seus sistemas de classificação. alcançar bons resultados nessas métricas, contudo, não garante as primeiras posições nas buscas. a relevância do conteúdo e outros fatores continuam importantes.</p>

<h2>como descobrir o que precisa melhorar no site?</h2>
<p>o <a href="https://pagespeed.web.dev/" target="_blank">PageSpeed Insights</a> permite analisar páginas individuais e oferece diagnósticos técnicos. quando existem dados de campo suficientes, é possível observar informações de usuários reais, além de resultados obtidos em condições simuladas.</p>
<p>um teste isolado não representa necessariamente todos os visitantes. vale comparar páginas importantes, testar no celular e investigar tarefas como preencher um formulário ou navegar entre serviços.</p>

<ol class="pc-steps pc-steps--loop pc-wide">
  <li><span class="pc-steps__n">01</span><strong>medir</strong>páginas importantes, no celular, em tarefas reais.</li>
  <li><span class="pc-steps__n">02</span><strong>identificar</strong>as dificuldades que afetam a experiência e suas causas.</li>
  <li><span class="pc-steps__n">03</span><strong>alterar</strong>o que realmente pesa, sem sacrificar o produto.</li>
  <li><span class="pc-steps__n">04</span><strong>medir de novo</strong>comparar com o ponto de partida.</li>
</ol>

<p>comece pelas dificuldades que afetam a experiência real, identifique as causas e repita as medições depois das alterações.</p>

<p class="pc-related"><span class="pc-label">leia também</span><a href="/blog/quando-refazer-site-da-empresa">como saber se está na hora de refazer o site da sua empresa?</a></p>

<h2>desempenho também é uma decisão de design</h2>
<p>a qualidade visual não precisa competir com a velocidade. a escolha de fotografias, transições, fontes e componentes pode ser planejada em conjunto com o desenvolvimento.</p>
<p>na feito., design e tecnologia fazem parte do mesmo processo. uma interface precisa comunicar bem, mas também precisa estar disponível no momento em que alguém tenta utilizá-la.</p>

<p class="pc-related"><span class="pc-label">leia também</span><a href="/blog/o-que-uma-landing-page-precisa-ter">o que uma landing page precisa ter para realmente fazer sentido?</a></p>

<div class="pc-refs">
  <span class="pc-label">referências</span>
  <ol>
    <li><a href="https://developers.google.com/search/docs/appearance/core-web-vitals?hl=pt-br" target="_blank">Core Web Vitals e resultados da pesquisa</a><span>Google Search Central</span></li>
    <li><a href="https://developers.google.com/search/docs/appearance/page-experience?hl=pt-BR" target="_blank">experiência na página</a><span>Google Search Central</span></li>
    <li><a href="https://pagespeed.web.dev/" target="_blank">ferramenta de diagnóstico</a><span>PageSpeed Insights</span></li>
    <li><a href="https://web.dev/articles/vitals?hl=pt-br" target="_blank">métricas Web Vitals e seus limites</a><span>web.dev</span></li>
  </ol>
</div>
HTML,
];
