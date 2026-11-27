<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Fase 1: página navegável que informa o conteúdo previsto. Implementação completa na Fase 2.
$page = [
    'id'          => 'mercado',
    'title'       => 'Mercado',
    'description' => 'Acompanhe Selic, CDI, IPCA, dólar, Ibovespa, IFIX, Bitcoin e Ethereum com fonte, data e horário de cada atualização.',
];

$section = [
    'eyebrow' => 'Mercado',
    'title'   => 'Mercado',
    'icon'    => 'activity',
    'lead'    => 'Acompanhe Selic, CDI, IPCA, dólar, Ibovespa, IFIX, Bitcoin e Ethereum com fonte, data e horário de cada atualização.',
    'topics'  => [
        'Valor atual e variação diária',
        'Gráficos históricos',
        'Fonte oficial de cada indicador',
        'Data e horário da última atualização',
        'Aviso claro quando uma fonte estiver indisponível',
    ],
];

require __DIR__ . '/includes/header.php';
partial('section-placeholder', ['section' => $section]);
require __DIR__ . '/includes/footer.php';
