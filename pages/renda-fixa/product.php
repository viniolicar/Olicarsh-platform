<?php
/**
 * Renda Fixa: página individual de produto.
 * Variáveis disponíveis: $rf, $products, $slug, $product.
 */

$p   = $product;
$ex  = fixed_income_example($p['example'], $rf['ir_table']);

// Navegação anterior / próximo
$slugs = array_keys($products);
$index = array_search($slug, $slugs, true);
$prev  = $index > 0 ? $slugs[$index - 1] : null;
$next  = $index < count($slugs) - 1 ? $slugs[$index + 1] : null;

// Relacionados: mesmo emissor primeiro, depois os demais (máx. 3)
$others  = array_diff_key($products, [$slug => true]);
uasort($others, fn ($a, $b) => ($b['issuer'] === $p['issuer']) <=> ($a['issuer'] === $p['issuer']));
$related = array_slice($others, 0, 3, true);

$toc = [
    'o-que-e'      => 'O que é?',
    'como-funciona' => 'Como funciona?',
    'como-rende'   => 'Como rende?',
    'exemplo'      => 'Exemplo prático',
    'vantagens'    => 'Vantagens',
    'desvantagens' => 'Desvantagens',
    'riscos'       => 'Riscos',
    'liquidez'     => 'Liquidez',
    'prazo'        => 'Prazo de vencimento',
    'tributacao'   => 'Tributação',
    'fgc'          => 'Possui proteção do FGC?',
    'perfil'       => 'Para qual perfil faz sentido?',
];
$n = array_flip(array_keys($toc)); // número de cada seção
$num = fn (string $id) => str_pad((string) ($n[$id] + 1), 2, '0', STR_PAD_LEFT);

$guaranteeIcon = $p['guarantee'] === 'nenhuma' ? 'triangle-alert' : 'shield-check';
?>

<!-- ============================== CABEÇALHO DO PRODUTO ============================== -->
<section class="page-hero product-hero">
    <div class="container product-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Você está em">
                <a href="index.php">Início</a> <?= icon('chevron-right') ?>
                <a href="renda-fixa.php">Renda Fixa</a> <?= icon('chevron-right') ?>
                <span aria-current="page"><?= e($p['name']) ?></span>
            </nav>

            <div class="product-hero__title-row">
                <span class="icon-box product-hero__icon"><?= icon($p['icon'], 'icon--lg') ?></span>
                <div>
                    <span class="eyebrow"><?= e($p['category']) ?></span>
                    <h1 class="product-hero__title"><?= e($p['name']) ?></h1>
                </div>
            </div>
            <p class="product-hero__full"><?= e($p['full']) ?></p>
            <p class="page-hero__lead"><?= e($p['summary']) ?></p>

            <div class="product-hero__tags">
                <?php foreach ($p['returns'] as $r): ?>
                    <?= tag($rf['filters']['returns']['options'][$r]) ?>
                <?php endforeach; ?>
                <?= tag($p['tax'] === ['isento'] ? 'Isento de IR (PF)' : $p['tax_label'], $p['tax'] === ['isento'] ? 'accent' : 'default') ?>
            </div>
        </div>

        <aside class="fact-sheet" aria-label="Ficha rápida">
            <h2 class="fact-sheet__title">Ficha rápida</h2>
            <dl>
                <div><dt><?= icon('chart-line', 'icon--sm') ?> Rentabilidade</dt><dd><?= e($p['return_label']) ?></dd></div>
                <div><dt><?= icon('activity', 'icon--sm') ?> Risco</dt><dd><?= risk_meter($p['risk']) ?></dd></div>
                <div><dt><?= icon('wallet', 'icon--sm') ?> Liquidez</dt><dd><?= e($p['liquidity']) ?></dd></div>
                <div><dt><?= icon('clock', 'icon--sm') ?> Prazo</dt><dd><?= e($p['term']) ?></dd></div>
                <div><dt><?= icon('percent', 'icon--sm') ?> Imposto</dt><dd><?= e($p['tax_label']) ?></dd></div>
                <div><dt><?= icon($guaranteeIcon, 'icon--sm') ?> Garantia</dt><dd class="<?= $p['guarantee'] === 'nenhuma' ? 'text-warning' : 'text-accent' ?>"><?= e($p['guarantee_label']) ?></dd></div>
            </dl>
        </aside>
    </div>
</section>

<!-- ============================== CONTEÚDO ============================== -->
<div class="section section--tight">
    <div class="container product-layout">

        <aside class="toc" aria-label="Nesta página">
            <span class="toc__title">Nesta página</span>
            <ol class="toc__list" data-toc>
                <?php foreach ($toc as $id => $label): ?>
                <li><a href="#<?= e($id) ?>"><span class="num"><?= $num($id) ?></span><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ol>
        </aside>

        <article class="product-body">

            <?php foreach (['o-que-e' => 'what', 'como-funciona' => 'how', 'como-rende' => 'yield'] as $id => $field): ?>
            <section class="doc-section" id="<?= $id ?>" data-section>
                <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num($id) ?></span><?= e($toc[$id]) ?></h2>
                <p class="doc-section__text"><?= e($p[$field]) ?></p>
            </section>
            <?php endforeach; ?>

            <!-- Exemplo prático -->
            <section class="doc-section" id="exemplo" data-section>
                <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num('exemplo') ?></span>Exemplo prático</h2>
                <div class="example">
                    <div class="example__head">
                        <p><?= e($p['example']['scenario']) ?></p>
                        <?= tag('Taxas hipotéticas', 'warning') ?>
                    </div>

                    <dl class="example__grid">
                        <div><dt>Valor investido</dt><dd class="num"><?= brl($ex['principal']) ?></dd></div>
                        <div><dt>Prazo</dt><dd class="num"><?= days_label($ex['days']) ?></dd></div>
                        <div><dt>Taxa anual usada</dt><dd class="num"><?= pct($ex['rate'], 2) ?> a.a.</dd></div>
                        <div><dt>Rendimento bruto</dt><dd class="num"><?= brl($ex['gross']) ?></dd></div>
                        <div>
                            <dt>Imposto de renda <?= $ex['ir_rate'] > 0 ? '(' . pct($ex['ir_rate']) . ')' : '' ?></dt>
                            <dd class="num"><?= $ex['ir_rate'] > 0 ? '− ' . brl($ex['ir']) : 'Isento' ?></dd>
                        </div>
                        <div><dt>Rendimento líquido</dt><dd class="num text-accent"><?= brl($ex['net']) ?></dd></div>
                    </dl>

                    <div class="example__total">
                        <span>Valor final líquido</span>
                        <strong class="num"><?= brl($ex['final']) ?></strong>
                    </div>

                    <p class="example__note"><?= icon('info', 'icon--sm') ?> <span><?= e($p['example']['note']) ?> Cálculo: rendimento bruto = valor × ((1 + taxa)<sup>anos</sup> − 1).</span></p>
                </div>
            </section>

            <!-- Vantagens e desvantagens -->
            <div class="pros-cons">
                <section class="doc-section pros-cons__col pros-cons__col--pros" id="vantagens" data-section>
                    <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num('vantagens') ?></span>Vantagens</h2>
                    <ul>
                        <?php foreach ($p['pros'] as $item): ?><li><?= icon('check', 'icon--sm') ?> <?= e($item) ?></li><?php endforeach; ?>
                    </ul>
                </section>
                <section class="doc-section pros-cons__col pros-cons__col--cons" id="desvantagens" data-section>
                    <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num('desvantagens') ?></span>Desvantagens</h2>
                    <ul>
                        <?php foreach ($p['cons'] as $item): ?><li><?= icon('x', 'icon--sm') ?> <?= e($item) ?></li><?php endforeach; ?>
                    </ul>
                </section>
            </div>

            <!-- Riscos -->
            <section class="doc-section" id="riscos" data-section>
                <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num('riscos') ?></span>Riscos</h2>
                <div class="risk-list">
                    <?php foreach ($p['risks'] as $risk): ?>
                    <div class="risk-item">
                        <?= icon('triangle-alert') ?>
                        <div>
                            <h3><?= e($risk['title']) ?></h3>
                            <p><?= e($risk['text']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Regras do produto -->
            <div class="rules-grid">
                <?php
                $rules = [
                    'liquidez'   => ['icon' => 'wallet',  'value' => $p['liquidity'],       'text' => $p['liquidity_text']],
                    'prazo'      => ['icon' => 'clock',   'value' => $p['term'],            'text' => $p['term_text']],
                    'tributacao' => ['icon' => 'percent', 'value' => $p['tax_label'],       'text' => $p['tax_text']],
                    'fgc'        => ['icon' => $guaranteeIcon, 'value' => $p['guarantee'] === 'fgc' ? 'Sim' : 'Não', 'text' => $p['fgc_text']],
                ];
                foreach ($rules as $id => $rule): ?>
                <section class="doc-section rule-card" id="<?= $id ?>" data-section>
                    <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num($id) ?></span><?= e($toc[$id]) ?></h2>
                    <p class="rule-card__value<?= $id === 'fgc' ? ($p['guarantee'] === 'fgc' ? ' text-accent' : ' text-warning') : '' ?>"><?= icon($rule['icon'], 'icon--sm') ?> <?= e($rule['value']) ?></p>
                    <p class="doc-section__text"><?= e($rule['text']) ?></p>
                </section>
                <?php endforeach; ?>
            </div>

            <!-- Perfil -->
            <section class="doc-section profile" id="perfil" data-section>
                <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num('perfil') ?></span>Para qual perfil pode fazer sentido?</h2>
                <p class="doc-section__text"><?= e($p['profile_text']) ?></p>
                <p class="profile__disclaimer"><?= icon('info', 'icon--sm') ?> Conteúdo educativo, não é recomendação de investimento.</p>
            </section>

            <!-- Anterior / próximo -->
            <nav class="pager" aria-label="Outros produtos">
                <?php if ($prev): ?>
                <a class="pager__link" href="renda-fixa.php?produto=<?= e($prev) ?>">
                    <span>Anterior</span><strong><?= e($products[$prev]['name']) ?></strong>
                </a>
                <?php else: ?><span></span><?php endif; ?>
                <?php if ($next): ?>
                <a class="pager__link pager__link--next" href="renda-fixa.php?produto=<?= e($next) ?>">
                    <span>Próximo</span><strong><?= e($products[$next]['name']) ?></strong>
                </a>
                <?php endif; ?>
            </nav>
        </article>
    </div>
</div>

<!-- ============================== RELACIONADOS ============================== -->
<section class="section section--alt section--tight" aria-labelledby="relacionados-title">
    <div class="container">
        <div class="section-row">
            <header class="section-head">
                <span class="eyebrow">Continue explorando</span>
                <h2 class="section-title" id="relacionados-title">Outros produtos de renda fixa</h2>
            </header>
            <a class="link-arrow" href="renda-fixa.php#comparativo">Comparar todos <?= icon('arrow-right') ?></a>
        </div>
        <div class="rf-grid rf-grid--3">
            <?php foreach ($related as $s => $item) { partial('rf-product-card', ['slug' => $s, 'p' => $item]); } ?>
        </div>
    </div>
</section>
