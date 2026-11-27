<?php
/**
 * Renda Variável
 *   renda-variavel.php                    → visão geral, categorias e comparativo
 *   renda-variavel.php?categoria=acoes    → página individual da categoria
 */

declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$rv         = data('renda-variavel');
$categories = $rv['categories'];
$slug       = isset($_GET['categoria']) ? (string) $_GET['categoria'] : null;

if ($slug !== null) {
    // Aceita apenas slugs conhecidos (lista branca)
    if (!isset($categories[$slug])) {
        http_response_code(404);
        $page = ['id' => 'renda-variavel', 'title' => 'Categoria não encontrada'];
        require __DIR__ . '/includes/header.php';
        partial('not-found', [
            'title' => 'Categoria não encontrada',
            'text'  => 'A categoria de renda variável que você procura não existe ou mudou de endereço.',
            'back'  => ['Ver todas as categorias', 'renda-variavel.php#categorias'],
        ]);
        require __DIR__ . '/includes/footer.php';
        exit;
    }

    $category = $categories[$slug];
    $page = [
        'id'          => 'renda-variavel',
        'title'       => $category['name'] . ' — Renda Variável',
        'description' => $category['full'] . '. ' . $category['summary'],
        'styles'      => ['css/detail.css', 'css/pages/renda-variavel.css'],
        'scripts'     => ['js/detail.js'],
    ];
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/pages/renda-variavel/category.php';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page = [
    'id'          => 'renda-variavel',
    'title'       => 'Renda Variável',
    'description' => 'Ações, fundos imobiliários, ETFs, BDRs e REITs explicados: como funcionam, como geram retorno, riscos, indicadores e tributação.',
    'styles'      => ['css/detail.css', 'css/pages/renda-variavel.css'],
];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/renda-variavel/overview.php';
require __DIR__ . '/includes/footer.php';
