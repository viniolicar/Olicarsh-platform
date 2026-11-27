<?php
/** Card de categoria de renda variável. Variáveis: $slug, $c (categoria). */
?>
<article class="card card--link rv-card reveal">
    <div class="rv-card__head">
        <span class="icon-box"><?= icon($c['icon']) ?></span>
        <?= risk_meter($c['risk']) ?>
    </div>
    <h3 class="rv-card__title"><a class="stretched-link" href="renda-variavel.php?categoria=<?= e($slug) ?>"><?= e($c['name']) ?></a></h3>
    <p class="rv-card__full"><?= e($c['full']) ?></p>
    <p class="rv-card__text"><?= e($c['summary']) ?></p>
    <dl class="rv-card__facts">
        <div><dt>Como ganha</dt><dd><?= e($c['earns']) ?></dd></div>
        <div><dt>Onde negocia</dt><dd><?= e($c['where']) ?></dd></div>
        <div><dt>Exposição ao câmbio</dt><dd><?= e($c['currency']) ?></dd></div>
    </dl>
    <span class="link-arrow rv-card__more" aria-hidden="true">Entender <?= e($c['name']) ?> <?= icon('arrow-right') ?></span>
</article>
