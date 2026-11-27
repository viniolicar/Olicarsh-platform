<?php
/**
 * Card de produto de renda fixa.
 * Variáveis: $slug, $p (produto), $filters (definições de filtros, para os rótulos).
 * Os atributos data-* alimentam o filtro em assets/js/renda-fixa.js.
 */
$guaranteeClass = ['fgc' => 'guarantee--fgc', 'tesouro' => 'guarantee--tesouro', 'nenhuma' => 'guarantee--none'][$p['guarantee']];
?>
<article class="card card--link rf-card"
         id="produto-<?= e($slug) ?>"
         data-product
         data-issuer="<?= e($p['issuer']) ?>"
         data-returns="<?= e(implode(' ', $p['returns'])) ?>"
         data-tax="<?= e(implode(' ', $p['tax'])) ?>"
         data-guarantee="<?= e($p['guarantee']) ?>">
    <div class="rf-card__head">
        <span class="icon-box"><?= icon($p['icon']) ?></span>
        <span class="guarantee <?= $guaranteeClass ?>">
            <?= $p['guarantee'] === 'nenhuma' ? icon('triangle-alert', 'icon--sm') : icon('shield-check', 'icon--sm') ?>
            <?= e($p['guarantee_label']) ?>
        </span>
    </div>

    <h3 class="rf-card__title">
        <a href="renda-fixa.php?produto=<?= e($slug) ?>" class="rf-card__link"><?= e($p['name']) ?></a>
    </h3>
    <p class="rf-card__full"><?= e($p['category']) ?> · <?= e($p['issuer_label']) ?></p>
    <p class="rf-card__text"><?= e($p['summary']) ?></p>

    <dl class="rf-card__facts">
        <div><dt>Rentabilidade</dt><dd><?= e($p['return_label']) ?></dd></div>
        <div><dt>Liquidez</dt><dd><?= e($p['liquidity']) ?></dd></div>
        <div><dt>Imposto</dt><dd><?= e($p['tax_label']) ?></dd></div>
        <div><dt>Risco</dt><dd><?= risk_meter($p['risk']) ?></dd></div>
    </dl>

    <span class="link-arrow rf-card__more" aria-hidden="true">Ver detalhes <?= icon('arrow-right') ?></span>
</article>
