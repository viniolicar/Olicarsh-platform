<?php
/**
 * Renda Variável: página individual de categoria.
 * Variáveis disponíveis: $rv, $categories, $slug, $category.
 */

$c      = $category;
$topics = $c['topics'];

$slugs = array_keys($categories);
$index = array_search($slug, $slugs, true);
$prev  = $index > 0 ? $slugs[$index - 1] : null;
$next  = $index < count($slugs) - 1 ? $slugs[$index + 1] : null;
$related = array_slice(array_diff_key($categories, [$slug => true]), 0, 3, true);

$num = fn (int $i) => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
?>

<!-- ============================== CABEÇALHO ============================== -->
<section class="page-hero product-hero">
    <div class="container product-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Você está em">
                <a href="index.php">Início</a> <?= icon('chevron-right') ?>
                <a href="renda-variavel.php">Renda Variável</a> <?= icon('chevron-right') ?>
                <span aria-current="page"><?= e($c['name']) ?></span>
            </nav>

            <div class="product-hero__title-row">
                <span class="icon-box product-hero__icon"><?= icon($c['icon'], 'icon--lg') ?></span>
                <div>
                    <span class="eyebrow">Renda Variável</span>
                    <h1 class="product-hero__title"><?= e($c['name']) ?></h1>
                </div>
            </div>
            <p class="product-hero__full"><?= e($c['full']) ?></p>
            <p class="page-hero__lead"><?= e($c['summary']) ?></p>

            <div class="product-hero__tags">
                <?php foreach ($c['tags'] as $t): ?><?= tag($t) ?><?php endforeach; ?>
            </div>
        </div>

        <aside class="fact-sheet" aria-label="Ficha rápida">
            <h2 class="fact-sheet__title">Ficha rápida</h2>
            <dl>
                <div><dt><?= icon('activity', 'icon--sm') ?> Risco</dt><dd><?= risk_meter($c['risk']) ?></dd></div>
                <div><dt><?= icon('trending-up', 'icon--sm') ?> Como ganha</dt><dd><?= e($c['earns']) ?></dd></div>
                <div><dt><?= icon('landmark', 'icon--sm') ?> Onde negocia</dt><dd><?= e($c['where']) ?></dd></div>
                <div><dt><?= icon('wallet', 'icon--sm') ?> Liquidez</dt><dd><?= e($c['liquidity']) ?></dd></div>
                <div><dt><?= icon('dollar-sign', 'icon--sm') ?> Câmbio</dt><dd><?= e($c['currency']) ?></dd></div>
                <div><dt><?= icon('percent', 'icon--sm') ?> IR rendimentos</dt><dd><?= e($c['tax_income']) ?></dd></div>
                <div><dt><?= icon('percent', 'icon--sm') ?> IR ganho</dt><dd><?= e($c['tax_gain']) ?></dd></div>
                <div><dt><?= icon('shield-check', 'icon--sm') ?> FGC</dt><dd class="text-warning">Não possui</dd></div>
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
                <?php foreach ($topics as $i => $topic): ?>
                <li><a href="#<?= e($topic['id']) ?>"><span class="num"><?= $num($i) ?></span><?= e($topic['title']) ?></a></li>
                <?php endforeach; ?>
            </ol>
        </aside>

        <article class="product-body">
            <?php foreach ($topics as $i => $topic): ?>
            <section class="doc-section" id="<?= e($topic['id']) ?>" data-section>
                <h2 class="doc-section__title"><span class="doc-section__num num"><?= $num($i) ?></span><?= e($topic['title']) ?></h2>
                <div class="doc-section__body">
                    <?php foreach ($topic['blocks'] as $block) { partial('content-block', ['block' => $block]); } ?>
                </div>
            </section>
            <?php endforeach; ?>

            <p class="profile__disclaimer"><?= icon('info', 'icon--sm') ?> Conteúdo educativo, não é recomendação de investimento.</p>

            <nav class="pager" aria-label="Outras categorias">
                <?php if ($prev): ?>
                <a class="pager__link" href="renda-variavel.php?categoria=<?= e($prev) ?>">
                    <span>Anterior</span><strong><?= e($categories[$prev]['name']) ?></strong>
                </a>
                <?php else: ?><span></span><?php endif; ?>
                <?php if ($next): ?>
                <a class="pager__link pager__link--next" href="renda-variavel.php?categoria=<?= e($next) ?>">
                    <span>Próxima</span><strong><?= e($categories[$next]['name']) ?></strong>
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
                <h2 class="section-title" id="relacionados-title">Outras categorias de renda variável</h2>
            </header>
            <a class="link-arrow" href="renda-variavel.php#comparativo">Comparar todas <?= icon('arrow-right') ?></a>
        </div>
        <div class="rv-grid rv-grid--3">
            <?php foreach ($related as $s => $item) { partial('rv-category-card', ['slug' => $s, 'c' => $item]); } ?>
        </div>
    </div>
</section>
