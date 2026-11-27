<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Fase 1: página navegável que informa o conteúdo previsto. Implementação completa na Fase 2.
$page = [
    'id'          => 'criptomoedas',
    'title'       => 'Criptomoedas',
    'description' => 'Bitcoin, Ethereum, Solana e stablecoins, com foco em blockchain, carteiras digitais, segurança e riscos.',
];

$section = [
    'eyebrow' => 'Criptomoedas',
    'title'   => 'Criptomoedas',
    'icon'    => 'bitcoin',
    'lead'    => 'Bitcoin, Ethereum, Solana e stablecoins, com foco em blockchain, carteiras digitais, segurança e riscos.',
    'topics'  => [
        'O que é blockchain e como funciona o Bitcoin',
        'Ethereum, Solana, stablecoins e altcoins',
        'Exchanges e carteiras digitais',
        'Como armazenar criptomoedas com segurança',
        'Golpes mais comuns e como evitá-los',
        'Volatilidade e riscos',
    ],
];

require __DIR__ . '/includes/header.php';
partial('section-placeholder', ['section' => $section]);
require __DIR__ . '/includes/footer.php';
