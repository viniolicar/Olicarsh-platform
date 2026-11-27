<?php
/**
 * Página de seção em desenvolvimento (Fase 2).
 * Mantém a navegação funcional e informa com transparência o que a seção trará.
 *
 * Variáveis: $section = [
 *   'eyebrow' => string, 'title' => string, 'lead' => string, 'icon' => string,
 *   'topics'  => string[],              // o que a seção vai cobrir
 *   'related' => [[label, href], ...],  // atalhos já disponíveis
 * ]
 */
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Você está em">
            <a href="index.php">Início</a> <?= icon('chevron-right') ?> <span><?= e($section['eyebrow']) ?></span>
        </nav>
        <span class="eyebrow"><?= icon($section['icon'], 'icon--sm') ?> <?= e($section['eyebrow']) ?></span>
        <h1 class="page-hero__title" style="margin-top: var(--sp-3)"><?= e($section['title']) ?></h1>
        <p class="page-hero__lead"><?= e($section['lead']) ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container placeholder">
        <div class="placeholder__status card">
            <span class="icon-box"><?= icon('hammer') ?></span>
            <h2>Seção em desenvolvimento</h2>
            <p>Esta área está sendo construída com atenção aos detalhes e será publicada na próxima etapa do projeto.
               Enquanto isso, você pode usar o simulador de juros compostos e explorar as outras áreas.</p>
            <div class="placeholder__actions">
                <a class="btn btn--primary" href="index.php#simulador"><?= icon('calculator') ?> Simular rendimentos</a>
                <a class="btn btn--secondary" href="index.php">Voltar ao início</a>
            </div>
        </div>

        <div class="placeholder__topics">
            <h2 class="placeholder__subtitle">O que você vai encontrar aqui</h2>
            <ul>
                <?php foreach ($section['topics'] as $topic): ?>
                <li><?= icon('check', 'icon--sm') ?> <?= e($topic) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
