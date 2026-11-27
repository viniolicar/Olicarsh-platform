<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'id'      => 'home',
    'styles'  => ['css/pages/home.css'],
    'scripts' => ['js/finance.js', 'js/charts.js', 'js/home.js'],
];

$quickAccess = data('quick-access');
$indicators  = data('indicators');
$featured    = data('featured-investments');
$highlights  = data('learn-highlights');

// Parâmetros da prévia ilustrativa do hero (exibidos ao usuário na nota de rodapé do card)
$heroSim = ['initial' => 1000, 'monthly' => 500, 'rate' => 0.10, 'years' => 10];

require __DIR__ . '/includes/header.php';
?>

<!-- ============================== HERO ============================== -->
<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <span class="tag tag--accent hero__badge"><?= icon('shield-check') ?> Educação financeira independente</span>
            <h1 class="hero__title">Seu dinheiro merece um <span class="text-accent">futuro melhor.</span></h1>
            <p class="hero__lead">Aprenda a investir, compare oportunidades e descubra o potencial do seu dinheiro.</p>

            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="#explorar">Explorar investimentos <?= icon('arrow-right', 'icon--move') ?></a>
                <a class="btn btn--secondary btn--lg" href="#simulador"><?= icon('calculator') ?> Simular rendimentos</a>
            </div>

            <ul class="hero__trust">
                <li><?= icon('check') ?> Conteúdo didático e sem jargão</li>
                <li><?= icon('check') ?> Não vendemos investimentos</li>
                <li><?= icon('check') ?> Fontes sempre identificadas</li>
            </ul>
        </div>

        <div class="hero__visual">
            <div class="sim-preview"
                 data-hero-sim
                 data-initial="<?= $heroSim['initial'] ?>"
                 data-monthly="<?= $heroSim['monthly'] ?>"
                 data-rate="<?= $heroSim['rate'] ?>"
                 data-years="<?= $heroSim['years'] ?>">
                <div class="sim-preview__head">
                    <div>
                        <span class="sim-preview__label">Patrimônio em <?= $heroSim['years'] ?> anos</span>
                        <strong class="sim-preview__value num" data-out="balance">—</strong>
                    </div>
                    <?= tag('Exemplo ilustrativo', 'muted') ?>
                </div>

                <div class="sim-preview__stats">
                    <div>
                        <span><i class="sw sw--invested"></i>Total investido</span>
                        <strong class="num" data-out="invested">—</strong>
                    </div>
                    <div>
                        <span><i class="sw sw--balance"></i>Juros acumulados</span>
                        <strong class="num text-accent" data-out="interest">—</strong>
                    </div>
                </div>

                <div class="sim-preview__chart" data-chart></div>

                <p class="sim-preview__note">
                    <?= icon('info', 'icon--sm') ?>
                    Hipótese: R$ <?= number_br($heroSim['initial'], 0) ?> iniciais + R$ <?= number_br($heroSim['monthly'], 0) ?>/mês
                    a <?= number_br($heroSim['rate'] * 100, 0) ?>% a.a., valores brutos. Não é projeção de rentabilidade.
                </p>
            </div>

            <div class="hero__float" aria-hidden="true">
                <span class="icon-box"><?= icon('trending-up') ?></span>
                <div>
                    <strong class="num" data-out="share">—</strong>
                    <span>do patrimônio veio dos juros</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================== INDICADORES ============================== -->
<section class="section section--tight indicators" id="indicadores" aria-labelledby="indicadores-title">
    <div class="container">
        <div class="section-row">
            <header class="section-head">
                <span class="eyebrow">Mercado</span>
                <h2 class="section-title" id="indicadores-title">Indicadores do mercado</h2>
            </header>
            <a class="link-arrow" href="mercado.php">Ver página de mercado <?= icon('arrow-right') ?></a>
        </div>

        <div class="indicator-grid">
            <?php foreach ($indicators as $ind): ?>
            <article class="indicator reveal">
                <div class="indicator__head">
                    <span class="indicator__icon"><?= icon($ind['icon']) ?></span>
                    <div>
                        <h3 class="indicator__name"><?= e($ind['name']) ?></h3>
                        <span class="indicator__hint"><?= e($ind['hint']) ?></span>
                    </div>
                </div>

                <?php if ($ind['value'] !== null): ?>
                <p class="indicator__value num"><?= e((string) $ind['value']) ?> <small><?= e($ind['unit']) ?></small></p>
                <p class="indicator__meta"><?= icon('clock', 'icon--sm') ?> <?= e((string) $ind['updated']) ?></p>
                <?php else: ?>
                <p class="indicator__value indicator__value--empty"><span aria-hidden="true">—</span> <small><?= e($ind['unit']) ?></small><span class="sr-only">Valor indisponível</span></p>
                <p class="indicator__meta"><span class="status-dot status-dot--pending"></span> Integração pendente</p>
                <?php endif; ?>

                <footer class="indicator__foot">
                    <span>Fonte: <?= e($ind['source']) ?></span>
                    <span class="indicator__freq"><?= e($ind['frequency']) ?></span>
                </footer>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="notice indicators__notice">
            <?= icon('plug') ?>
            <p><strong>Nenhum valor é inventado.</strong> Os indicadores ainda não estão conectados às fontes oficiais
            (Banco Central, IBGE, B3 e CoinGecko). Quando a integração estiver ativa, cada card exibirá o valor,
            a data e o horário da última atualização.</p>
        </div>
    </div>
</section>

<!-- ============================== ACESSO RÁPIDO ============================== -->
<section class="section section--alt" id="explorar" aria-labelledby="explorar-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Explore</span>
            <h2 class="section-title" id="explorar-title">Tudo o que você precisa para começar a investir</h2>
            <p class="section-lead">Escolha um caminho. Cada área explica os produtos com clareza, mostra riscos e ajuda você a comparar antes de decidir.</p>
        </header>

        <div class="quick-grid">
            <?php foreach ($quickAccess as $i => $card): ?>
            <a class="card card--link quick-card reveal<?= $i < 2 ? ' quick-card--wide' : '' ?>" href="<?= e($card['href']) ?>">
                <span class="icon-box"><?= icon($card['icon']) ?></span>
                <h3 class="quick-card__title"><?= e($card['title']) ?></h3>
                <p class="quick-card__text"><?= e($card['text']) ?></p>
                <ul class="quick-card__topics">
                    <?php foreach ($card['topics'] as $topic): ?>
                    <li><?= tag($topic) ?></li>
                    <?php endforeach; ?>
                </ul>
                <span class="quick-card__arrow" aria-hidden="true"><?= icon('arrow-up-right') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== MAIS PESQUISADOS ============================== -->
<section class="section" id="investimentos" aria-labelledby="investimentos-title">
    <div class="container">
        <div class="section-row">
            <header class="section-head">
                <span class="eyebrow">Investimentos</span>
                <h2 class="section-title" id="investimentos-title">Investimentos mais pesquisados</h2>
                <p class="section-lead">Os produtos que mais aparecem nas dúvidas de quem está começando, lado a lado.</p>
            </header>
        </div>

        <div class="data-table-wrap reveal">
            <table class="data-table invest-table">
                <thead>
                    <tr>
                        <th scope="col">Investimento</th>
                        <th scope="col">Categoria</th>
                        <th scope="col">Rentabilidade</th>
                        <th scope="col">Risco</th>
                        <th scope="col">Liquidez</th>
                        <th scope="col">Tributação</th>
                        <th scope="col">FGC</th>
                        <th scope="col"><span class="sr-only">Detalhes</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($featured as $inv): ?>
                    <tr>
                        <td data-label="Investimento">
                            <a class="invest-table__name" href="<?= e($inv['href']) ?>">
                                <strong><?= e($inv['name']) ?></strong>
                                <span><?= e($inv['full']) ?></span>
                            </a>
                        </td>
                        <td data-label="Categoria"><?= tag($inv['category']) ?></td>
                        <td data-label="Rentabilidade"><?= e($inv['return']) ?></td>
                        <td data-label="Risco"><?= risk_meter($inv['risk']) ?></td>
                        <td data-label="Liquidez"><?= e($inv['liquidity']) ?></td>
                        <td data-label="Tributação"><?= e($inv['tax']) ?></td>
                        <td data-label="FGC">
                            <?php if ($inv['fgc'] === true): ?>
                                <span class="fgc fgc--yes"><?= icon('shield-check', 'icon--sm') ?> Sim</span>
                            <?php elseif ($inv['fgc'] === false): ?>
                                <span class="fgc fgc--no">Não</span>
                            <?php else: ?>
                                <span class="fgc fgc--other">Não <small><?= e($inv['fgc']) ?></small></span>
                            <?php endif; ?>
                        </td>
                        <td class="invest-table__go">
                            <a href="<?= e($inv['href']) ?>" aria-label="Ver detalhes de <?= e($inv['name']) ?>"><?= icon('chevron-right') ?></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="table-footnote">
            <?= icon('info', 'icon--sm') ?>
            Seleção editorial com características gerais de cada modalidade. Condições como taxa, prazo, carência e liquidez
            variam conforme o emissor e o título. Não é recomendação de investimento.
        </p>
    </div>
</section>

<!-- ============================== SIMULADOR EM DESTAQUE ============================== -->
<section class="section section--alt" id="simulador" aria-labelledby="simulador-title">
    <div class="container">
        <div class="section-row">
            <header class="section-head">
                <span class="eyebrow">Calculadora em destaque</span>
                <h2 class="section-title" id="simulador-title">Veja os juros compostos trabalhando por você</h2>
                <p class="section-lead">Ajuste os valores e acompanhe, mês a mês, quanto do seu patrimônio vem do que você investiu e quanto vem dos juros.</p>
            </header>
            <a class="link-arrow" href="calculadora.php">Abrir calculadora completa <?= icon('arrow-right') ?></a>
        </div>

        <form class="calc reveal" data-mini-calc novalidate>
            <div class="calc__inputs">
                <div class="field">
                    <label class="field__label" for="calc-initial">Valor inicial</label>
                    <div class="input-group">
                        <span class="input-group__affix">R$</span>
                        <input id="calc-initial" name="initial" type="text" inputmode="decimal" value="5.000,00" autocomplete="off" data-money>
                    </div>
                    <span class="field__error" role="alert"></span>
                </div>

                <div class="field">
                    <label class="field__label" for="calc-monthly">Aporte mensal</label>
                    <div class="input-group">
                        <span class="input-group__affix">R$</span>
                        <input id="calc-monthly" name="monthly" type="text" inputmode="decimal" value="300,00" autocomplete="off" data-money>
                    </div>
                    <span class="field__error" role="alert"></span>
                </div>

                <div class="field">
                    <label class="field__label" for="calc-rate">Rentabilidade anual <span class="field__hint" data-out="monthlyRate"></span></label>
                    <div class="input-group">
                        <input id="calc-rate" name="rate" type="text" inputmode="decimal" value="10" autocomplete="off">
                        <span class="input-group__affix">% a.a.</span>
                    </div>
                    <span class="field__error" role="alert"></span>
                </div>

                <div class="field">
                    <label class="field__label" for="calc-years">Prazo <strong class="text-accent num" data-out="years">10 anos</strong></label>
                    <input class="range" id="calc-years" name="years" type="range" min="1" max="40" step="1" value="10">
                    <div class="range-scale"><span>1 ano</span><span>40 anos</span></div>
                </div>

                <p class="calc__assumptions">
                    <?= icon('info', 'icon--sm') ?>
                    Taxa anual convertida em mensal equivalente, aportes no fim de cada mês e valores brutos,
                    sem IR, IOF ou taxas. Na calculadora completa você simula cada investimento com suas regras de tributação.
                </p>
            </div>

            <div class="calc__results" data-results aria-live="polite">
                <div class="calc__summary">
                    <div class="calc__main">
                        <span>Patrimônio final estimado</span>
                        <strong class="num" data-out="balance">—</strong>
                    </div>
                    <div class="calc__stat">
                        <span><i class="sw sw--invested"></i>Total investido</span>
                        <strong class="num" data-out="invested">—</strong>
                    </div>
                    <div class="calc__stat">
                        <span><i class="sw sw--balance"></i>Juros acumulados</span>
                        <strong class="num text-accent" data-out="interest">—</strong>
                    </div>
                    <div class="calc__stat">
                        <span>Juros no patrimônio</span>
                        <strong class="num" data-out="share">—</strong>
                    </div>
                </div>
                <div class="calc__chart" data-chart></div>
                <p class="calc__empty">Informe um valor inicial ou um aporte mensal para ver a simulação.</p>
            </div>
        </form>
    </div>
</section>

<!-- ============================== CONTEÚDOS ============================== -->
<section class="section" id="conteudos" aria-labelledby="conteudos-title">
    <div class="container">
        <div class="section-row">
            <header class="section-head">
                <span class="eyebrow">Aprenda</span>
                <h2 class="section-title" id="conteudos-title">Conteúdos educativos recentes</h2>
                <p class="section-lead">Do primeiro investimento à alocação de ativos, com linguagem simples e exemplos práticos.</p>
            </header>
            <a class="link-arrow" href="aprenda.php">Ver biblioteca completa <?= icon('arrow-right') ?></a>
        </div>

        <div class="content-grid">
            <?php foreach ($highlights as $item): ?>
            <a class="card card--link content-card reveal" href="aprenda.php#<?= e($item['slug']) ?>">
                <div class="content-card__top">
                    <span class="icon-box icon-box--muted"><?= icon($item['icon']) ?></span>
                    <?= level_tag($item['level']) ?>
                </div>
                <span class="content-card__category"><?= e($item['category']) ?></span>
                <h3 class="content-card__title"><?= e($item['title']) ?></h3>
                <p class="content-card__text"><?= e($item['summary']) ?></p>
                <span class="link-arrow">Ler conteúdo <?= icon('arrow-right') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== PROPOSTA ============================== -->
<section class="section section--alt" id="sobre" aria-labelledby="sobre-title">
    <div class="container about">
        <div class="about__intro">
            <span class="eyebrow">Por que o Olicarsh</span>
            <h2 class="section-title" id="sobre-title">Informação financeira clara, do jeito que deveria ser.</h2>
            <p class="section-lead">O mercado financeiro costuma ser explicado com termos difíceis e letras miúdas. O Olicarsh reúne conteúdo didático, ferramentas de simulação e indicadores em um só lugar para você tomar decisões com mais segurança.</p>

            <ul class="about__not">
                <li><?= icon('ban', 'icon--sm') ?> Não somos corretora</li>
                <li><?= icon('ban', 'icon--sm') ?> Não recebemos o seu dinheiro</li>
                <li><?= icon('ban', 'icon--sm') ?> Não fazemos recomendações personalizadas</li>
            </ul>
        </div>

        <div class="pillars">
            <article class="pillar reveal">
                <span class="icon-box"><?= icon('graduation-cap') ?></span>
                <div>
                    <h3>Educação</h3>
                    <p>Conteúdos organizados por nível, do iniciante ao avançado, com exemplos práticos e sem jargão desnecessário.</p>
                </div>
            </article>
            <article class="pillar reveal">
                <span class="icon-box"><?= icon('calculator') ?></span>
                <div>
                    <h3>Tecnologia</h3>
                    <p>Simuladores que respeitam as regras de cada investimento: IR regressivo, isenções, IOF e liquidez.</p>
                </div>
            </article>
            <article class="pillar reveal">
                <span class="icon-box"><?= icon('eye') ?></span>
                <div>
                    <h3>Transparência</h3>
                    <p>Fontes, datas e hipóteses sempre visíveis. Riscos explicados com a mesma clareza que os benefícios.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ============================== CTA FINAL ============================== -->
<section class="section section--tight">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__mark" aria-hidden="true"><?= brand_mark() ?></div>
            <div class="cta-band__content">
                <h2>Comece pelo básico. Evolua no seu ritmo.</h2>
                <p>Entenda os fundamentos, compare produtos e simule antes de investir o primeiro real.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--primary btn--lg" href="aprenda.php">Começar a aprender <?= icon('arrow-right', 'icon--move') ?></a>
                <a class="btn btn--secondary btn--lg" href="#simulador">Simular rendimentos</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
