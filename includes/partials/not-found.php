<?php
/** Estado de "não encontrado". Variáveis: $title, $text, $back = [label, href]. */
?>
<section class="section">
    <div class="container not-found">
        <span class="icon-box"><?= icon('search') ?></span>
        <h1><?= e($title) ?></h1>
        <p><?= e($text) ?></p>
        <a class="btn btn--primary" href="<?= e($back[1]) ?>"><?= e($back[0]) ?> <?= icon('arrow-right', 'icon--move') ?></a>
    </div>
</section>
