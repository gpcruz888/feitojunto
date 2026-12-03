# Refinamento da feito.

## Origem e alterações

A revisão comparou a home anterior em desktop e mobile antes das alterações. A referência de código foi o Agenio em `agenio/`, também aberto em localhost. O template original está ignorado pelo Git. A home usa parciais PHP, estilos próprios e as cópias locais de GSAP e ScrollTrigger.

| Seção | Fonte local do Agenio | Implementação na feito. |
| --- | --- | --- |
| Serviços | `agenio/index.html:452`, `agenio/assets/scss/elements/_service.scss` | `includes/home/services.php` mantém quatro serviços com a copy do briefing e as fotos de `assets/fazemos/`. As imagens ficam visíveis em repouso, e o hover de desktop realça a foto com um movimento discreto. A ação de cada serviço preenche o tipo de projeto no formulário. |
| Gestcorp e portfólio | `agenio/index.html:591`, `agenio/assets/scss/elements/_project.scss` | `includes/home/works.php` mostra uma captura real em destaque com a ficha e os dois links ao lado. `includes/home/portfolio.php` conserva os outros 29 trabalhos em um carrossel separado. A captura deixou de depender de pin, zoom e Swiper. |
| Marquee | `agenio/index.html:878`, `agenio/assets/scss/elements/_working-process.scss`, `agenio/assets/js/main.js` | `includes/home/marquee.php` mantém as duas faixas em direções opostas. O CSS repete os grupos em um ciclo de 75 s, com letras menores. As faixas param no modo de movimento reduzido. |
| Diferenciais | `agenio/index.html:1528`, `agenio/assets/scss/elements/_why-choose.scss` | `includes/home/why.php` apresenta os quatro textos em linhas editoriais. O título e a introdução acompanham a lista em duas colunas em telas maiores. |
| Processo | `agenio/index.html:769`, `agenio/assets/scss/elements/_working-process.scss`, `agenio/assets/js/main.js` | `includes/home/process.php` dá mais largura à coluna das etapas e põe texto e ilustração lado a lado quando há espaço. A introdução e as etapas ficam fixas durante a rolagem em desktop e notebook. Em telas estreitas, as etapas seguem a ordem de leitura no fluxo da página. `assets/js/home-agenio-motion.js` mantém entradas leves com ScrollTrigger. |
| Apresentação do CEO | `agenio/index.html:1382`, `agenio/work-details.html:332`, `agenio/assets/scss/elements/_testimonials.scss` | `includes/home/founder.php` conserva a composição com área de retrato e painel sobreposto. A versão mobile reorganiza os elementos verticalmente. |
| Perguntas frequentes | `agenio/index.html:1747`, `agenio/assets/scss/elements/_faq.scss` | `includes/home/faq.php` conserva as sete perguntas com abertura exclusiva pelo HTML nativo. O CSS simplifica o indicador e anima a altura onde há suporte. |
| Chamada final | `agenio/index.html:1864`, `agenio/assets/scss/elements/_cta.scss`, `agenio/assets/images/cta/` | `includes/home/project-cta.php` usa o grid de fundo e os degraus adaptados em `assets/home-graphics/cta/`. Os degraus entram suavemente e o botão direciona o foco ao formulário. |
| Contato | `agenio/contact.html:303`, `agenio/index.html:1893`, `agenio/assets/scss/elements/_contact.scss` | `includes/home/contact.php` refina alinhamento, tipografia, bordas e foco dos campos. `assets/js/home-editorial.js` mantém o envio à API existente e apresenta a confirmação após o recebimento. |

## Arquivos e componentes

- `index.php` mantém a hero, organiza as parciais da home e apresenta os artigos em cards menores. `includes/home/testimonials.php` conserva as duas declarações originais em composição aberta, com controles numerados acessíveis. Os nove logos existentes passam a aparecer em uma superfície escura sólida.
- `css/variables.css`, `css/main.css`, `css/responsive.css` e `css/components/home-editorial.css` reúnem cor, espaçamento, escala tipográfica, layout responsivo e preferências de movimento. Os estilos de `blog-recent.css`, `blog.css`, `buttons.css`, `clients.css`, `footer.css`, `gestcorp.css`, `header.css`, `hero.css`, `privacy.css` e `testimonial.css` acompanham os componentes compartilhados.
- `includes/head.php`, `includes/header.php`, `includes/footer.php` e `script.js` ajustam a marca, a navegação fixa e o menu mobile. `blog.php`, `blog-post.php` e `politica-de-privacidade.php` adotam a cor de acento e os estilos compartilhados.
- O acento `#ABEC00` substitui o laranja nos elementos de identidade, no ponto da marca e nos favicons `assets/favicon.png`, `favicon.png` e `favicon.ico`. Sobre superfícies claras, `#3D5900` oferece contraste em textos e detalhes menores. O fundo claro é `#F4F5F1`. A tipografia continua Satoshi. Os stylesheets e os vetores da chamada usam cores sólidas, com sombras suaves nos componentes flutuantes.
- `admin/assets/css/admin.css`, `admin/auth/login.php`, `admin/views/layout/header.php`, `core/Helpers.php` e `core/Mailer.php` acompanham a troca de acento nos pontos de identidade. `feito-DESIGN.md` e `ADMIN.md` registram a paleta.

## Comparação local

Alturas aproximadas em pixels CSS, medidas na mesma largura antes e depois.

| Seção | Notebook 1063 × 682 | Celular 390 × 844 |
| --- | ---: | ---: |
| Serviços | 831 → 633 | 1982 → 1039 |
| Gestcorp | 1595 → 643 | 730 → 597 |
| Marquee | 418 → 210 | 222 → 127 |
| Processo | 2031 → 1184 | 2189 → 1948 |
| Blog na home | 1098 → 501 | 1818 → 605 |
| FAQ | 983 → 522 | 878 → 773 |

## Pendências e decisões

- O retrato final do Gabriel está pendente. A variável `$founderImage` em `includes/home/founder.php` recebe a foto quando estiver disponível.
- As duas primeiras ilustrações de `assets/sessao/` têm “Goals”, “Challenges”, “Audiences” e “Onboarding screens” gravados nos WebPs. A troca depende de versões em português ou dos arquivos editáveis. As quatro imagens aparecem com as cores de origem.
- A hero exibe “+9 anos”. A versão anterior dos diferenciais trazia “mais de 10 anos” para uma credencial semelhante, sem documentação que permitisse conciliá-las. A hero conserva a redação fornecida. Os diferenciais usam a copy sem números do briefing.
- As 29 imagens do portfólio foram preservadas com a identificação disponível no projeto. Os nove logos já presentes na home foram mantidos. Não havia registros de autorização associados aos arquivos locais.

## Validação

- Navegador local em desktop 1440 × 900, notebook 1063 × 682, tablet 820 × 1024 e mobile 390 × 844. Sem rolagem horizontal da página nos quatro tamanhos. Gestcorp mostrou uma captura. A rolagem lateral ficou contida no portfólio.
- Foram acionados o menu mobile com Escape, o carrossel de trabalhos, a troca entre depoimentos, o accordion pelo teclado, a pré-seleção de serviço e o foco no formulário a partir da chamada final. As rotas locais do blog, de artigo, do case e da política de privacidade renderizaram.
- A validação nativa bloqueou campos obrigatórios vazios. Um envio sintético exibiu o sucesso esperado e registrou um lead e uma entrada de histórico na cópia isolada do SQLite. A ação de reabertura devolveu o foco ao primeiro campo.
- O console da home ficou sem erros na última verificação. `php -l` validou 57 arquivos PHP. Os scripts passaram por `node --check` e a suíte existente registrou 313 aprovações. O site roda em PHP diretamente. A validação local de entrega cobre sintaxe e rotas, pois o projeto não tem etapa de compilação.

## Abrir localmente

Em um checkout sem `.env`, use uma cópia temporária do banco para testar a gravação de dados sintéticos.

```sh
review_dir=$(mktemp -d)
cp data/feito.sqlite "$review_dir/review.sqlite"
DB_CONNECTION=sqlite DB_PATH="$review_dir/review.sqlite" \
  php -d sendmail_path=/usr/bin/false -S 127.0.0.1:8093 tests/preview-router.php
```

A feito. abre em [localhost na porta 8093](http://127.0.0.1:8093/). Em outro terminal, abra a referência em [localhost na porta 8094](http://127.0.0.1:8094/index.html).

```sh
python3 -m http.server 8094 --bind 127.0.0.1 --directory agenio
```
