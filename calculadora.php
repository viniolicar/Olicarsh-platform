<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Fase 1: página navegável que informa o conteúdo previsto. Implementação completa na Fase 2.
$page = [
    'id'          => 'calculadora',
    'title'       => 'Calculadora',
    'description' => 'Simule juros compostos, CDB, LCI, LCA e títulos do Tesouro com IR regressivo, isenções, IOF e aportes mensais.',
];

$section = [
    'eyebrow' => 'Calculadora',
    'title'   => 'Calculadora',
    'icon'    => 'calculator',
    'lead'    => 'Simule juros compostos, CDB, LCI, LCA e títulos do Tesouro com IR regressivo, isenções, IOF e aportes mensais.',
    'topics'  => [
        'Juros compostos com aportes mensais',
        'CDB, LCI e LCA com a tributação correta',
        'Tesouro Selic, IPCA+ e Prefixado',
        'IR regressivo, IOF e custódia',
        'Comparador entre dois ou mais investimentos',
        'Gráfico de evolução do patrimônio',
    ],
];

require __DIR__ . '/includes/header.php';
partial('section-placeholder', ['section' => $section]);
require __DIR__ . '/includes/footer.php';
