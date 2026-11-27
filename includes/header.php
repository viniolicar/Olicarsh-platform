<?php
/**
 * Cabeçalho global: <head>, barra de navegação e menu móvel.
 *
 * Variáveis esperadas (definidas pela página antes do include):
 *   $page = [
 *     'id'          => 'home',            // id do item de navegação ativo
 *     'title'       => 'Título da aba',   // opcional
 *     'description' => 'Meta descrição',  // opcional
 *     'styles'      => ['css/pages/home.css'], // CSS específico da página (opcional)
 *   ];
 */

declare(strict_types=1);

$page        = $page ?? [];
$pageId      = $page['id'] ?? '';
$title       = isset($page['title']) ? $page['title'] . ' · ' . $app['name'] : $app['name'] . ' — ' . $app['tagline'];
$description = $page['description'] ?? $app['description'];

// Fase 1: o CTA "Simular" leva ao simulador da página inicial.
// Quando a Calculadora completa for publicada (Fase 2), trocar para 'calculadora.php'.
$simulateHref = 'index.php#simulador';
?>
<!DOCTYPE html>
<html lang="<?= e($app['locale']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="theme-color" content="#071C16">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/brand/favicon.svg')) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">

    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
    <?php foreach ($page['styles'] ?? [] as $style): ?>
    <link rel="stylesheet" href="<?= e(asset($style)) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">

    <script>document.documentElement.classList.add('js');</script>
</head>
<body data-page="<?= e($pageId) ?>">
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="index.php" aria-label="<?= e($app['name']) ?> — página inicial">
            <?= brand_mark() ?>
            <span class="brand-word">olica<span>rsh</span></span>
        </a>

        <nav class="nav" aria-label="Navegação principal">
            <?php foreach ($app['nav'] as $item): $active = $item['id'] === $pageId; ?>
            <a class="nav__link<?= $active ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="site-header__actions">
            <a class="btn btn--primary btn--sm site-header__cta" href="<?= e($simulateHref) ?>">
                <?= icon('calculator') ?> Simular
            </a>
            <button class="nav-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobile-nav" data-nav-toggle>
                <span class="icon-open"><?= icon('menu') ?></span>
                <span class="icon-close"><?= icon('x') ?></span>
            </button>
        </div>
    </div>
</header>

<nav class="mobile-nav" id="mobile-nav" aria-label="Navegação principal (móvel)" data-mobile-nav>
    <?php foreach ($app['nav'] as $item): $active = $item['id'] === $pageId; ?>
    <a class="mobile-nav__link<?= $active ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
        <?= e($item['label']) ?> <?= icon('chevron-right') ?>
    </a>
    <?php endforeach; ?>
    <a class="btn btn--primary btn--lg mobile-nav__cta" href="<?= e($simulateHref) ?>"><?= icon('calculator') ?> Simular rendimentos</a>
    <p class="mobile-nav__note">Conteúdo educativo. O Olicarsh não é corretora e não recomenda investimentos.</p>
</nav>

<main id="conteudo">
