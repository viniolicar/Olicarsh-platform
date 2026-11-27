<?php
/**
 * Renda Variável: visão geral.
 * Variáveis disponíveis: $rv (data/renda-variavel.php), $categories.
 */
?>

<!-- ============================== CABEÇALHO ============================== -->
<section class="page-hero hub-hero">
    <div class="container hub-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Você está em">
                <a href="index.php">Início</a> <?= icon('chevron-right') ?> <span aria-current="page">Renda Variável</span>
            </nav>
            <span class="eyebrow"><?= icon('chart-line', 'icon--sm') ?> Investimentos</span>
            <h1 class="page-hero__title hub-hero__title">Renda Variável</h1>
            <p class="page-hero__lead">Ações, fundos imobiliários, ETFs, BDRs e REITs: entenda como cada um funciona, de onde vem o retorno, quais indicadores observar e como é a tributação.</p>

            <ul class="hub-stats">
                <li><strong class="num"><?= count($categories) ?></strong><span>categorias explicadas</span></li>
                <li><strong class="num">D+2</strong><span>prazo de liquidação na B3</span></li>
                <li><strong class="num">R$ 20 mil</strong><span>isenção mensal em vendas de ações</span></li>
            </ul>
        </div>

        <aside class="explainer">
            <span class="eyebrow">Fixa ou variável?</span>
            <div class="vs">
                <div>
                    <span class="vs__label">Renda fixa</span>
                    <p>Você <strong>empresta</strong> dinheiro e as regras de remuneração são conhecidas na aplicação.</p>
                </div>
                <div>
                    <span class="vs__label vs__label--accent">Renda variável</span>
                    <p>Você <strong>compra uma participação</strong> e o retorno depende do desempenho do ativo.</p>
                </div>
            </div>
            <p class="explainer__foot"><?= icon('triangle-alert', 'icon--sm') ?> Na renda variável não há garantia de retorno nem cobertura do FGC.</p>
        </aside>
    </div>

    <div class="container">
        <nav class="subnav" aria-label="Seções da página">
            <a href="#conceitos">Antes de começar</a>
            <a href="#categorias">Categorias</a>
            <a href="#comparativo">Comparativo</a>
            <a href="#como-investir">Como investir</a>
            <a href="#impostos">Impostos</a>
        </nav>
    </div>
</section>

<!-- ============================== CONCEITOS ============================== -->
<section class="section section--tight" id="conceitos" aria-labelledby="conceitos-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Antes de começar</span>
            <h2 class="section-title" id="conceitos-title">Quatro ideias para entender a bolsa</h2>
            <p class="section-lead">Renda variável pode multiplicar o patrimônio no longo prazo, mas exige entender como os preços se comportam.</p>
        </header>
        <div class="concept-grid">
            <?php foreach ($rv['concepts'] as $concept): ?>
            <article class="concept reveal">
                <span class="icon-box icon-box--muted"><?= icon($concept['icon']) ?></span>
                <h3><?= e($concept['title']) ?></h3>
                <p><?= e($concept['text']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== CATEGORIAS ============================== -->
<section class="section section--alt" id="categorias" aria-labelledby="categorias-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Categorias</span>
            <h2 class="section-title" id="categorias-title">Escolha o que você quer entender</h2>
            <p class="section-lead">Cada categoria tem uma página com explicação, exemplos, indicadores, riscos e tributação.</p>
        </header>
        <div class="rv-grid">
            <?php foreach ($categories as $slug => $c) { partial('rv-category-card', ['slug' => $slug, 'c' => $c]); } ?>
        </div>
    </div>
</section>

<!-- ============================== COMPARATIVO ============================== -->
<section class="section" id="comparativo" aria-labelledby="comparativo-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Comparativo</span>
            <h2 class="section-title" id="comparativo-title">As categorias lado a lado</h2>
            <p class="section-lead">Onde cada uma é negociada, como gera retorno, quanto oscila e como é tributada.</p>
        </header>

        <div class="data-table-wrap reveal">
            <table class="data-table rv-table">
                <thead>
                    <tr>
                        <th scope="col">Categoria</th>
                        <th scope="col">Como ganha</th>
                        <th scope="col">Onde negocia</th>
                        <th scope="col">Câmbio</th>
                        <th scope="col">IR sobre rendimentos</th>
                        <th scope="col">IR sobre ganho</th>
                        <th scope="col">Risco</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $slug => $c): ?>
                    <tr>
                        <td data-label="Categoria">
                            <a class="rv-table__name" href="renda-variavel.php?categoria=<?= e($slug) ?>">
                                <strong><?= e($c['name']) ?></strong>
                                <span><?= e($c['full']) ?></span>
                            </a>
                        </td>
                        <td data-label="Como ganha"><?= e($c['earns']) ?></td>
                        <td data-label="Onde negocia"><?= e($c['where']) ?></td>
                        <td data-label="Câmbio"><?= e($c['currency']) ?></td>
                        <td data-label="IR sobre rendimentos"><?= e($c['tax_income']) ?></td>
                        <td data-label="IR sobre ganho"><?= e($c['tax_gain']) ?></td>
                        <td data-label="Risco"><?= risk_meter($c['risk']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-footnote"><?= icon('info', 'icon--sm') ?> Características gerais de cada categoria. O risco de cada ativo varia: uma ação de empresa grande e estável oscila menos que a de uma empresa pequena.</p>
    </div>
</section>

<!-- ============================== COMO INVESTIR ============================== -->
<section class="section section--alt" id="como-investir" aria-labelledby="como-investir-title">
    <div class="container how-grid">
        <header class="section-head">
            <span class="eyebrow">Como investir</span>
            <h2 class="section-title" id="como-investir-title">Do cadastro à primeira compra</h2>
            <p class="section-lead">Ações, FIIs, ETFs e BDRs são comprados da mesma forma, pela corretora. REITs podem exigir uma conta no exterior.</p>
        </header>
        <?php partial('content-block', ['block' => ['type' => 'steps', 'items' => $rv['steps']]]); ?>
    </div>
</section>

<!-- ============================== IMPOSTOS ============================== -->
<section class="section" id="impostos" aria-labelledby="impostos-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Impostos</span>
            <h2 class="section-title" id="impostos-title">Resumo da tributação</h2>
            <p class="section-lead">Na renda variável, o imposto sobre lucros é calculado e pago pelo próprio investidor, via DARF, até o último dia útil do mês seguinte à venda.</p>
        </header>

        <div class="tax-cards">
            <?php foreach ($categories as $slug => $c): ?>
            <a class="tax-card reveal" href="renda-variavel.php?categoria=<?= e($slug) ?>#tributacao">
                <span class="tax-card__name"><?= icon($c['icon'], 'icon--sm') ?> <?= e($c['name']) ?></span>
                <dl>
                    <div><dt>Rendimentos</dt><dd><?= e($c['tax_income']) ?></dd></div>
                    <div><dt>Ganho na venda</dt><dd><?= e($c['tax_gain']) ?></dd></div>
                </dl>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="notice rv-disclaimer">
            <?= icon('info') ?>
            <p>O Olicarsh não recomenda investimentos. As informações desta página são educativas e descrevem características gerais. Regras tributárias mudam com frequência: confira a legislação vigente ou consulte um contador antes de declarar.</p>
        </div>
    </div>
</section>

<!-- ============================== CTA ============================== -->
<section class="section section--tight">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__mark" aria-hidden="true"><?= brand_mark() ?></div>
            <div class="cta-band__content">
                <h2>Ainda montando a base?</h2>
                <p>Antes da renda variável, vale ter uma reserva de emergência em renda fixa.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--primary btn--lg" href="renda-fixa.php">Conhecer a renda fixa <?= icon('arrow-right', 'icon--move') ?></a>
                <a class="btn btn--secondary btn--lg" href="index.php#simulador">Simular rendimentos</a>
            </div>
        </div>
    </div>
</section>
