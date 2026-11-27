<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Fase 1: página navegável que informa o conteúdo previsto. Implementação completa na Fase 2.
$page = [
    'id'          => 'aprenda',
    'title'       => 'Aprenda',
    'description' => 'Uma biblioteca de educação financeira organizada do iniciante ao avançado, com linguagem simples e exemplos práticos.',
];

$section = [
    'eyebrow' => 'Aprenda',
    'title'   => 'Aprenda',
    'icon'    => 'graduation-cap',
    'lead'    => 'Uma biblioteca de educação financeira organizada do iniciante ao avançado, com linguagem simples e exemplos práticos.',
    'topics'  => [
        'Trilha Iniciante: inflação, Selic, CDI, juros compostos e liquidez',
        'Trilha Intermediária: carteira, CDB, LCI x LCA, FIIs e ações',
        'Trilha Avançada: alocação, marcação a mercado e correlação',
        'Glossário financeiro pesquisável',
        'Quiz para testar seus conhecimentos',
    ],
];

require __DIR__ . '/includes/header.php';
partial('section-placeholder', ['section' => $section]);
require __DIR__ . '/includes/footer.php';
