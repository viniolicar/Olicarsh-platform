<?php
/**
 * Renderiza um bloco de conteúdo educativo a partir de dados.
 * Reutilizado pelas páginas de detalhe (Renda Variável e as próximas abas).
 *
 * Variável: $block = ['type' => ..., ...]
 * Tipos: text, list, cards, metrics, tickers, proscons, risks, tax, callout, steps
 */

switch ($block['type']) {

    case 'text':
        foreach ($block['paragraphs'] as $paragraph) {
            echo '<p class="doc-section__text">' . e($paragraph) . '</p>';
        }
        break;

    case 'list': ?>
        <ul class="bullet-list">
            <?php foreach ($block['items'] as $item): ?>
            <li><?= icon('check', 'icon--sm') ?> <span><?= e($item) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php break;

    case 'cards': ?>
        <div class="info-cards info-cards--<?= (int) ($block['columns'] ?? 3) ?>">
            <?php foreach ($block['items'] as $card): ?>
            <div class="info-card">
                <?php if (!empty($card['icon'])): ?><span class="icon-box"><?= icon($card['icon']) ?></span><?php endif; ?>
                <?php if (!empty($card['tag'])): ?><?= tag($card['tag'], 'accent') ?><?php endif; ?>
                <h3><?= e($card['title']) ?></h3>
                <p><?= e($card['text']) ?></p>
                <?php if (!empty($card['meta'])): ?><span class="info-card__meta"><?= e($card['meta']) ?></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php break;

    case 'metrics': ?>
        <div class="metrics">
            <?php foreach ($block['items'] as $m): ?>
            <div class="metric">
                <div class="metric__head">
                    <h3><?= e($m['name']) ?></h3>
                    <span><?= e($m['full']) ?></span>
                </div>
                <code class="metric__formula"><?= e($m['formula']) ?></code>
                <p><?= e($m['meaning']) ?></p>
                <div class="metric__example"><span>Exemplo</span><strong class="num"><?= e($m['example']) ?></strong></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php break;

    case 'tickers': ?>
        <div class="tickers">
            <?php foreach ($block['items'] as $t): ?>
            <div class="ticker">
                <div class="ticker__head">
                    <span class="ticker__code num"><?= e($t['code']) ?></span>
                    <?= tag($t['sector']) ?>
                </div>
                <h3><?= e($t['name']) ?></h3>
                <span class="ticker__kind"><?= e($t['kind']) ?></span>
                <p><?= e($t['note']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php break;

    case 'proscons': ?>
        <div class="pros-cons">
            <div class="pros-cons__col pros-cons__col--pros">
                <h3 class="pros-cons__title">Vantagens</h3>
                <ul>
                    <?php foreach ($block['pros'] as $item): ?><li><?= icon('check', 'icon--sm') ?> <?= e($item) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <div class="pros-cons__col pros-cons__col--cons">
                <h3 class="pros-cons__title">Desvantagens</h3>
                <ul>
                    <?php foreach ($block['cons'] as $item): ?><li><?= icon('x', 'icon--sm') ?> <?= e($item) ?></li><?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php break;

    case 'risks': ?>
        <div class="risk-list">
            <?php foreach ($block['items'] as $risk): ?>
            <div class="risk-item">
                <?= icon('triangle-alert') ?>
                <div>
                    <h3><?= e($risk['title']) ?></h3>
                    <p><?= e($risk['text']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php break;

    case 'tax':
        $compare = $block['compare'] ?? null; ?>
        <div class="kv-table<?= $compare ? ' kv-table--compare' : '' ?>">
            <?php if ($compare): ?>
            <div class="kv-table__row kv-table__row--head">
                <span></span><span><?= e($compare[0]) ?></span><span><?= e($compare[1]) ?></span>
            </div>
            <?php endif; ?>
            <?php foreach ($block['rows'] as $row): ?>
            <div class="kv-table__row">
                <span class="kv-table__label"><?= e($row['label']) ?></span>
                <?php if ($compare): ?>
                    <span class="kv-table__value" data-label="<?= e($compare[0]) ?>"><?= e($row['value']) ?></span>
                    <span class="kv-table__value" data-label="<?= e($compare[1]) ?>"><?= e($row['value2']) ?></span>
                <?php else: ?>
                    <strong class="kv-table__value num<?= $row['value'] === 'Isentos' ? ' text-accent' : '' ?>"><?= e($row['value']) ?></strong>
                    <?php if (!empty($row['note'])): ?><span class="kv-table__note"><?= e($row['note']) ?></span><?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php break;

    case 'callout': ?>
        <div class="notice<?= ($block['variant'] ?? '') === 'muted' ? '' : ' notice--accent' ?> doc-callout">
            <?= icon('info') ?>
            <p><?= e($block['text']) ?></p>
        </div>
        <?php break;

    case 'steps': ?>
        <ol class="steps">
            <?php foreach ($block['items'] as $i => $step): ?>
            <li><span class="steps__num num"><?= $i + 1 ?></span><div><h3><?= e($step['title']) ?></h3><p><?= e($step['text']) ?></p></div></li>
            <?php endforeach; ?>
        </ol>
        <?php break;
}
