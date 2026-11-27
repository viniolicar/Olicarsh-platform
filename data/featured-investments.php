<?php
/**
 * Seleção editorial de investimentos em destaque na página inicial.
 * Características gerais de cada modalidade — não são recomendações.
 * 'fgc': true = possui cobertura do FGC; false = não possui; string = observação específica.
 */

return [
    [
        'name'      => 'CDB',
        'full'      => 'Certificado de Depósito Bancário',
        'category'  => 'Renda Fixa',
        'return'    => 'Pós, pré ou híbrido',
        'risk'      => 2,
        'liquidity' => 'Diária ou no vencimento',
        'tax'       => 'IR regressivo',
        'fgc'       => true,
        'href'      => 'renda-fixa.php?produto=cdb',
    ],
    [
        'name'      => 'Tesouro Selic',
        'full'      => 'Título público pós-fixado',
        'category'  => 'Renda Fixa',
        'return'    => 'Pós-fixado (Selic)',
        'risk'      => 1,
        'liquidity' => 'Diária',
        'tax'       => 'IR regressivo',
        'fgc'       => 'Garantia do Tesouro Nacional',
        'href'      => 'renda-fixa.php?produto=tesouro-selic',
    ],
    [
        'name'      => 'LCI e LCA',
        'full'      => 'Letras de Crédito Imobiliário e do Agronegócio',
        'category'  => 'Renda Fixa',
        'return'    => 'Pós, pré ou híbrido',
        'risk'      => 2,
        'liquidity' => 'Após carência mínima',
        'tax'       => 'Isento de IR (PF)',
        'fgc'       => true,
        'href'      => 'renda-fixa.php?produto=lci',
    ],
    [
        'name'      => 'Fundos Imobiliários',
        'full'      => 'FIIs negociados na B3',
        'category'  => 'Renda Variável',
        'return'    => 'Rendimentos + variação de cotas',
        'risk'      => 3,
        'liquidity' => 'Venda em bolsa (D+2)',
        'tax'       => 'Regras próprias',
        'fgc'       => false,
        'href'      => 'renda-variavel.php?categoria=fiis',
    ],
    [
        'name'      => 'Ações',
        'full'      => 'Participação em empresas listadas',
        'category'  => 'Renda Variável',
        'return'    => 'Dividendos + valorização',
        'risk'      => 4,
        'liquidity' => 'Venda em bolsa (D+2)',
        'tax'       => 'IR sobre ganho de capital',
        'fgc'       => false,
        'href'      => 'renda-variavel.php?categoria=acoes',
    ],
    [
        'name'      => 'Bitcoin',
        'full'      => 'Criptoativo descentralizado',
        'category'  => 'Criptomoedas',
        'return'    => 'Variação de preço',
        'risk'      => 5,
        'liquidity' => 'Negociação 24/7',
        'tax'       => 'IR sobre ganho de capital',
        'fgc'       => false,
        'href'      => 'criptomoedas.php',
    ],
];
