<?php
/**
 * Configuração geral da aplicação Olicarsh.
 * Nada aqui é exposto ao navegador; credenciais de banco ficarão em config/database.php (Fase 3).
 */

declare(strict_types=1);

return [
    'name'        => 'Olicarsh',
    'tagline'     => 'Entenda o dinheiro. Construa seu futuro.',
    'description' => 'Plataforma de educação financeira: aprenda a investir, compare investimentos, simule rendimentos e acompanhe indicadores do mercado.',
    'locale'      => 'pt-BR',
    'year'        => (int) date('Y'),

    // Navegação principal. 'id' identifica a página atual para destacar o item ativo.
    'nav' => [
        ['id' => 'home',            'label' => 'Início',          'href' => 'index.php'],
        ['id' => 'renda-fixa',      'label' => 'Renda Fixa',      'href' => 'renda-fixa.php'],
        ['id' => 'renda-variavel',  'label' => 'Renda Variável',  'href' => 'renda-variavel.php'],
        ['id' => 'criptomoedas',    'label' => 'Criptomoedas',    'href' => 'criptomoedas.php'],
        ['id' => 'calculadora',     'label' => 'Calculadora',     'href' => 'calculadora.php'],
        ['id' => 'aprenda',         'label' => 'Aprenda',         'href' => 'aprenda.php'],
        ['id' => 'mercado',         'label' => 'Mercado',         'href' => 'mercado.php'],
    ],
];
