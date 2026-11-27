<?php
/**
 * Renda Fixa: visão geral.
 * Variáveis disponíveis: $rf (data/renda-fixa.php), $products.
 */

$fgc       = $rf['fgc'];
$fgcYes    = array_keys(array_filter($products, fn ($p) => $p['guarantee'] === 'fgc'));
$fgcNo     = array_keys(array_filter($products, fn ($p) => $p['guarantee'] !== 'fgc'));
$irTable   = $rf['ir_table'];
$irMax     = $irTable[0]['rate'];
?>

<!-- ============================== CABEÇALHO ============================== -->
<section class="page-hero hub-hero">
    <div class="container hub-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Você está em">
                <a href="index.php">Início</a> <?= icon('chevron-right') ?> <span aria-current="page">Renda Fixa</span>
            </nav>
            <span class="eyebrow"><?= icon('landmark', 'icon--sm') ?> Investimentos</span>
            <h1 class="page-hero__title hub-hero__title">Renda Fixa</h1>
            <p class="page-hero__lead">Entenda como funcionam CDB, LCI, LCA, Tesouro Direto, LC e debêntures: como cada um rende, quando dá para resgatar, quanto de imposto paga e quem garante o seu dinheiro.</p>

            <ul class="hub-stats">
                <li><strong class="num"><?= count($products) ?></strong><span>produtos explicados</span></li>
                <li><strong class="num">R$ 250 mil</strong><span>cobertura do FGC por instituição</span></li>
                <li><strong class="num"><?= pct($irTable[0]['rate']) ?> → <?= pct(end($irTable)['rate']) ?></strong><span>IR regressivo pelo prazo</span></li>
            </ul>
        </div>

        <aside class="explainer">
            <span class="eyebrow">Em 30 segundos</span>
            <p class="explainer__text">Na renda fixa, você <strong>empresta dinheiro</strong> para alguém e recebe <strong>juros</strong> em troca. As regras de remuneração são definidas no momento da aplicação.</p>
            <ul class="explainer__list">
                <li><span class="icon-box icon-box--muted"><?= icon('landmark') ?></span><div><strong>Para bancos</strong><span>CDB, LCI, LCA e LC</span></div></li>
                <li><span class="icon-box icon-box--muted"><?= icon('shield-check') ?></span><div><strong>Para o governo</strong><span>Tesouro Selic, IPCA+ e Prefixado</span></div></li>
                <li><span class="icon-box icon-box--muted"><?= icon('building') ?></span><div><strong>Para empresas</strong><span>Debêntures</span></div></li>
            </ul>
        </aside>
    </div>

    <div class="container">
        <nav class="subnav" aria-label="Seções da página">
            <a href="#rentabilidade">Tipos de rentabilidade</a>
            <a href="#produtos">Produtos</a>
            <a href="#comparativo">Comparativo</a>
            <a href="#impostos">Impostos e FGC</a>
            <a href="#objetivos">Por objetivo</a>
        </nav>
    </div>
</section>

<!-- ============================== TIPOS DE RENTABILIDADE ============================== -->
<section class="section section--tight" id="rentabilidade" aria-labelledby="rentabilidade-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Fundamentos</span>
            <h2 class="section-title" id="rentabilidade-title">As três formas de render</h2>
            <p class="section-lead">Todo investimento de renda fixa se encaixa em um destes modelos. Entender a diferença é o primeiro passo para comparar ofertas.</p>
        </header>

        <div class="return-grid">
            <?php foreach ($rf['return_types'] as $type): ?>
            <article class="return-card reveal">
                <span class="icon-box"><?= icon($type['icon']) ?></span>
                <h3><?= e($type['title']) ?></h3>
                <p><?= e($type['text']) ?></p>
                <div class="return-card__example">
                    <span>Exemplo de taxa</span>
                    <strong class="num"><?= e($type['example']) ?></strong>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== CATÁLOGO ============================== -->
<section class="section section--alt" id="produtos" aria-labelledby="produtos-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Produtos</span>
            <h2 class="section-title" id="produtos-title">Conheça cada investimento</h2>
            <p class="section-lead">Use os filtros para encontrar produtos pelo emissor, pela forma de rendimento, pelo imposto ou pela garantia.</p>
        </header>

        <div class="filters" data-filters>
            <?php foreach ($rf['filters'] as $key => $group): ?>
            <div class="filter-group" role="group" aria-label="<?= e($group['label']) ?>">
                <span class="filter-group__label"><?= e($group['label']) ?></span>
                <div class="chips">
                    <button type="button" class="chip is-active" data-filter="<?= e($key) ?>" data-value="" aria-pressed="true">Todos</button>
                    <?php foreach ($group['options'] as $value => $label): ?>
                    <button type="button" class="chip" data-filter="<?= e($key) ?>" data-value="<?= e($value) ?>" aria-pressed="false"><?= e($label) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="filters__status">
            <p aria-live="polite"><strong class="num" data-count><?= count($products) ?></strong> <span data-count-label>produtos</span></p>
            <button type="button" class="btn btn--ghost btn--sm" data-filters-reset hidden><?= icon('x') ?> Limpar filtros</button>
        </div>

        <div class="rf-grid" data-products>
            <?php foreach ($products as $slug => $p) { partial('rf-product-card', ['slug' => $slug, 'p' => $p]); } ?>
        </div>

        <div class="empty-state" data-empty hidden>
            <span class="icon-box icon-box--muted"><?= icon('search') ?></span>
            <p>Nenhum produto combina com todos esses filtros.</p>
            <button type="button" class="btn btn--secondary btn--sm" data-filters-reset>Limpar filtros</button>
        </div>
    </div>
</section>

<!-- ============================== COMPARATIVO ============================== -->
<section class="section" id="comparativo" aria-labelledby="comparativo-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Comparativo</span>
            <h2 class="section-title" id="comparativo-title">Todos os produtos lado a lado</h2>
            <p class="section-lead">As diferenças que mais pesam na decisão: liquidez, prazo, imposto e quem garante o pagamento.</p>
        </header>

        <div class="data-table-wrap reveal">
            <table class="data-table rf-table">
                <thead>
                    <tr>
                        <th scope="col">Produto</th>
                        <th scope="col">Emissor</th>
                        <th scope="col">Rentabilidade</th>
                        <th scope="col">Liquidez</th>
                        <th scope="col">Prazo</th>
                        <th scope="col">Imposto de renda</th>
                        <th scope="col">Garantia</th>
                        <th scope="col">Risco</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $slug => $p): ?>
                    <tr>
                        <td data-label="Produto">
                            <a class="rf-table__name" href="renda-fixa.php?produto=<?= e($slug) ?>">
                                <strong><?= e($p['name']) ?></strong>
                                <span><?= e($p['full']) ?></span>
                            </a>
                        </td>
                        <td data-label="Emissor"><?= e($p['issuer_label']) ?></td>
                        <td data-label="Rentabilidade"><?= e($p['return_label']) ?></td>
                        <td data-label="Liquidez"><?= e($p['liquidity']) ?></td>
                        <td data-label="Prazo"><?= e($p['term']) ?></td>
                        <td data-label="Imposto de renda">
                            <?php if ($p['tax'] === ['isento']): ?>
                                <span class="text-accent">Isento (PF)</span>
                            <?php else: ?>
                                <?= e($p['tax_label']) ?>
                            <?php endif; ?>
                        </td>
                        <td data-label="Garantia">
                            <?php if ($p['guarantee'] === 'fgc'): ?>
                                <span class="fgc fgc--yes"><?= icon('shield-check', 'icon--sm') ?> FGC</span>
                            <?php elseif ($p['guarantee'] === 'tesouro'): ?>
                                <span class="fgc fgc--gov"><?= icon('landmark', 'icon--sm') ?> Tesouro</span>
                            <?php else: ?>
                                <span class="fgc fgc--no">Nenhuma</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Risco"><?= risk_meter($p['risk']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-footnote">
            <?= icon('info', 'icon--sm') ?>
            Características gerais de cada modalidade. Taxas, prazos e liquidez variam conforme o emissor e o título; confira sempre as condições da oferta.
        </p>
    </div>
</section>

<!-- ============================== IMPOSTOS E FGC ============================== -->
<section class="section section--alt" id="impostos" aria-labelledby="impostos-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Impostos e garantias</span>
            <h2 class="section-title" id="impostos-title">O que é descontado e quem protege seu dinheiro</h2>
            <p class="section-lead">Dois produtos com a mesma taxa podem entregar resultados bem diferentes depois do imposto. E nem todo investimento tem a mesma garantia.</p>
        </header>

        <div class="tax-grid">
            <article class="panel reveal">
                <header class="panel__head">
                    <span class="icon-box"><?= icon('percent') ?></span>
                    <div>
                        <h3>Imposto de renda regressivo</h3>
                        <p>Quanto mais tempo o dinheiro fica aplicado, menor a alíquota. O imposto incide só sobre o rendimento e é retido na fonte.</p>
                    </div>
                </header>

                <ol class="ir-bars">
                    <?php foreach ($irTable as $row): ?>
                    <li>
                        <span class="ir-bars__range"><?= e($row['range']) ?></span>
                        <span class="ir-bars__track"><span class="ir-bars__fill" style="width: <?= round($row['rate'] / $irMax * 100) ?>%"></span></span>
                        <strong class="ir-bars__rate num"><?= pct($row['rate']) ?></strong>
                    </li>
                    <?php endforeach; ?>
                </ol>

                <div class="panel__notes">
                    <p><?= icon('clock', 'icon--sm') ?> <span><strong>IOF:</strong> resgates feitos antes de 30 dias pagam IOF sobre o rendimento, com alíquota que começa em 96% no 1º dia e chega a zero no 30º.</span></p>
                    <p><?= icon('check', 'icon--sm') ?> <span><strong>Isentos de IR para pessoa física:</strong> LCI, LCA e debêntures incentivadas.</span></p>
                    <p><?= icon('info', 'icon--sm') ?> <span><strong>A tabela regressiva vale para:</strong> CDB, LC, títulos do Tesouro Direto e debêntures comuns.</span></p>
                </div>
            </article>

            <article class="panel reveal">
                <header class="panel__head">
                    <span class="icon-box"><?= icon('shield-check') ?></span>
                    <div>
                        <h3>Fundo Garantidor de Créditos (FGC)</h3>
                        <p>Se uma instituição associada quebrar, o FGC devolve o dinheiro do investidor até o limite da garantia.</p>
                    </div>
                </header>

                <div class="fgc-limits">
                    <div>
                        <strong class="num"><?= brl($fgc['per_institution']) ?></strong>
                        <span>por CPF ou CNPJ, por instituição ou conglomerado financeiro</span>
                    </div>
                    <div>
                        <strong class="num"><?= brl($fgc['global_cap']) ?></strong>
                        <span>teto global por pessoa, renovado a cada <?= (int) $fgc['global_years'] ?> anos</span>
                    </div>
                </div>

                <div class="fgc-lists">
                    <div>
                        <span class="fgc-lists__title fgc-lists__title--yes"><?= icon('check', 'icon--sm') ?> Tem FGC</span>
                        <ul>
                            <?php foreach ($fgcYes as $s): ?><li><a href="renda-fixa.php?produto=<?= e($s) ?>"><?= e($products[$s]['name']) ?></a></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <div>
                        <span class="fgc-lists__title"><?= icon('x', 'icon--sm') ?> Não tem FGC</span>
                        <ul>
                            <?php foreach ($fgcNo as $s): ?>
                            <li><a href="renda-fixa.php?produto=<?= e($s) ?>"><?= e($products[$s]['name']) ?></a>
                                <small><?= $products[$s]['guarantee'] === 'tesouro' ? 'garantia do Tesouro' : 'risco da empresa' ?></small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ============================== POR OBJETIVO ============================== -->
<section class="section" id="objetivos" aria-labelledby="objetivos-title">
    <div class="container">
        <header class="section-head">
            <span class="eyebrow">Por objetivo</span>
            <h2 class="section-title" id="objetivos-title">Qual característica você procura?</h2>
            <p class="section-lead">Cada produto tem pontos fortes diferentes. Veja quais costumam se encaixar em objetivos comuns, sem que isso seja uma recomendação.</p>
        </header>

        <div class="goal-grid">
            <?php foreach ($rf['goals'] as $goal): ?>
            <article class="goal-card reveal">
                <span class="icon-box icon-box--muted"><?= icon($goal['icon']) ?></span>
                <h3><?= e($goal['title']) ?></h3>
                <p><?= e($goal['text']) ?></p>
                <ul class="goal-card__products">
                    <?php foreach ($goal['products'] as $s): ?>
                    <li><a class="tag tag--accent" href="renda-fixa.php?produto=<?= e($s) ?>"><?= e($products[$s]['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="notice rf-disclaimer">
            <?= icon('info') ?>
            <p>O Olicarsh não recomenda investimentos. As informações desta página são educativas e descrevem características gerais de cada modalidade. Antes de investir, avalie seus objetivos, prazo e tolerância a risco, e leia as condições específicas de cada título.</p>
        </div>
    </div>
</section>

<!-- ============================== CTA ============================== -->
<section class="section section--tight">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__mark" aria-hidden="true"><?= brand_mark() ?></div>
            <div class="cta-band__content">
                <h2>Quer ver os números?</h2>
                <p>Simule quanto seu dinheiro pode render com juros compostos e aportes mensais.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--primary btn--lg" href="index.php#simulador"><?= icon('calculator') ?> Simular rendimentos</a>
                <a class="btn btn--secondary btn--lg" href="aprenda.php">Aprender o básico</a>
            </div>
        </div>
    </div>
</section>
