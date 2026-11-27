<?php
/**
 * Renda Fixa
 *   renda-fixa.php                 → visão geral, catálogo com filtros e comparativo
 *   renda-fixa.php?produto=cdb     → página individual do produto
 */

declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$rf       = data('renda-fixa');
$products = $rf['products'];
$slug     = isset($_GET['produto']) ? (string) $_GET['produto'] : null;

if ($slug !== null) {
    // Aceita apenas slugs conhecidos (lista branca)
    if (!isset($products[$slug])) {
        http_response_code(404);
        $page = ['id' => 'renda-fixa', 'title' => 'Produto não encontrado', 'styles' => ['css/pages/renda-fixa.css']];
        require __DIR__ . '/includes/header.php';
        partial('not-found', [
            'title' => 'Produto não encontrado',
            'text'  => 'O investimento que você procura não existe ou mudou de endereço.',
            'back'  => ['Ver todos os produtos de renda fixa', 'renda-fixa.php#produtos'],
        ]);
        require __DIR__ . '/includes/footer.php';
        exit;
    }

    $product = $products[$slug];
    $page = [
        'id'          => 'renda-fixa',
        'title'       => $product['name'] . ' — Renda Fixa',
        'description' => $product['full'] . ': ' . $product['summary'],
        'styles'      => ['css/detail.css', 'css/pages/renda-fixa.css'],
        'scripts'     => ['js/detail.js'],
    ];
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/pages/renda-fixa/product.php';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page = [
    'id'          => 'renda-fixa',
    'title'       => 'Renda Fixa',
    'description' => 'CDB, LCI, LCA, LC, Tesouro Selic, Tesouro IPCA+, Tesouro Prefixado e debêntures explicados: rentabilidade, liquidez, tributação, FGC e riscos.',
    'styles'      => ['css/pages/renda-fixa.css'],
    'scripts'     => ['js/renda-fixa.js'],
];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/renda-fixa/overview.php';
require __DIR__ . '/includes/footer.php';
