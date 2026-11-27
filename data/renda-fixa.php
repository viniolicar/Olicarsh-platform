<?php
/**
 * Conteúdo da aba Renda Fixa.
 *
 * Regras conferidas em nov/2026:
 *  - IR regressivo (Lei 11.033/2004): 22,5% / 20% / 17,5% / 15%.
 *  - IOF regressivo sobre o rendimento em resgates antes de 30 dias (Decreto 6.306/2007).
 *  - FGC: R$ 250 mil por CPF/CNPJ por instituição ou conglomerado; teto de R$ 1 milhão a cada 4 anos.
 *  - LCI/LCA: isentas de IR para pessoa física (Lei 11.033/2004; a MP 1.303/2025, que previa tributá-las, caducou).
 *    Prazo mínimo (Resolução CMN 5.215/2025): 6 meses; atreladas ao IPCA: 36 meses (LCI) e 12 meses (LCA).
 *  - Debêntures incentivadas (Lei 12.431/2011): isentas de IR para pessoa física.
 *
 * Exemplos práticos: as taxas são HIPOTÉTICAS e declaradas no próprio exemplo; os valores são
 * calculados em PHP (rf_example) para garantir que a conta exibida esteja correta.
 */

return [

    /* ---------------------------------------------------------------
       Tabelas de referência
       --------------------------------------------------------------- */
    'ir_table' => [
        ['range' => 'Até 180 dias',          'max_days' => 180,  'rate' => 0.225],
        ['range' => 'De 181 a 360 dias',     'max_days' => 360,  'rate' => 0.20],
        ['range' => 'De 361 a 720 dias',     'max_days' => 720,  'rate' => 0.175],
        ['range' => 'Acima de 720 dias',     'max_days' => null, 'rate' => 0.15],
    ],

    'fgc' => [
        'per_institution' => 250000,
        'global_cap'      => 1000000,
        'global_years'    => 4,
    ],

    /* ---------------------------------------------------------------
       Filtros do catálogo (chave => rótulo)
       --------------------------------------------------------------- */
    'filters' => [
        'issuer' => [
            'label'   => 'Emissor',
            'options' => ['banco' => 'Bancos e financeiras', 'governo' => 'Governo federal', 'empresa' => 'Empresas'],
        ],
        'returns' => [
            'label'   => 'Rentabilidade',
            'options' => ['pos' => 'Pós-fixado', 'pre' => 'Prefixado', 'ipca' => 'Inflação + taxa'],
        ],
        'tax' => [
            'label'   => 'Imposto de renda',
            'options' => ['isento' => 'Isento (PF)', 'regressivo' => 'Tabela regressiva'],
        ],
        'guarantee' => [
            'label'   => 'Garantia',
            'options' => ['fgc' => 'FGC', 'tesouro' => 'Tesouro Nacional', 'nenhuma' => 'Sem garantia'],
        ],
    ],

    /* ---------------------------------------------------------------
       Tipos de rentabilidade
       --------------------------------------------------------------- */
    'return_types' => [
        [
            'key'     => 'pos',
            'icon'    => 'activity',
            'title'   => 'Pós-fixado',
            'text'    => 'O rendimento acompanha um indicador, como o CDI ou a Selic. Você sabe a regra, mas o valor final depende de como o indicador se comportar.',
            'example' => '100% do CDI',
        ],
        [
            'key'     => 'pre',
            'icon'    => 'lock',
            'title'   => 'Prefixado',
            'text'    => 'A taxa é definida no dia da aplicação. Se você levar até o vencimento, sabe exatamente quanto vai receber, mesmo que os juros do país mudem.',
            'example' => '11% ao ano',
        ],
        [
            'key'     => 'ipca',
            'icon'    => 'shield-check',
            'title'   => 'Inflação + taxa (híbrido)',
            'text'    => 'Paga a variação da inflação (IPCA) mais uma taxa fixa. Protege o poder de compra e ainda entrega um ganho real acima da inflação.',
            'example' => 'IPCA + 6% ao ano',
        ],
    ],

    /* ---------------------------------------------------------------
       Por objetivo (conteúdo educativo, não é recomendação)
       --------------------------------------------------------------- */
    'goals' => [
        ['icon' => 'shield-check', 'title' => 'Reserva de emergência', 'text' => 'Exige liquidez diária e baixa oscilação.', 'products' => ['tesouro-selic', 'cdb']],
        ['icon' => 'activity',     'title' => 'Proteger da inflação',  'text' => 'Para objetivos de longo prazo, como aposentadoria.', 'products' => ['tesouro-ipca', 'debentures']],
        ['icon' => 'percent',      'title' => 'Evitar o imposto de renda', 'text' => 'Rendimento isento para pessoa física.', 'products' => ['lci', 'lca']],
        ['icon' => 'lock',         'title' => 'Garantir uma taxa hoje', 'text' => 'Para quem quer saber o valor final com antecedência.', 'products' => ['tesouro-prefixado', 'cdb', 'lc']],
    ],

    /* ---------------------------------------------------------------
       Produtos
       --------------------------------------------------------------- */
    'products' => [

        /* ============================ CDB ============================ */
        'cdb' => [
            'name'         => 'CDB',
            'full'         => 'Certificado de Depósito Bancário',
            'icon'         => 'landmark',
            'category'     => 'Título bancário',
            'issuer'       => 'banco',
            'issuer_label' => 'Bancos',
            'returns'      => ['pos', 'pre', 'ipca'],
            'return_label' => 'Pós, pré ou híbrido',
            'risk'         => 2,
            'liquidity'    => 'Diária ou no vencimento',
            'term'         => 'Meses a vários anos',
            'tax'          => ['regressivo'],
            'tax_label'    => 'IR regressivo + IOF',
            'guarantee'    => 'fgc',
            'guarantee_label' => 'FGC até R$ 250 mil',
            'summary'      => 'Você empresta dinheiro a um banco e recebe juros por isso. É um dos investimentos mais populares da renda fixa.',

            'what' => 'O CDB é um título que os bancos emitem para captar dinheiro. Quando você compra um CDB, está emprestando dinheiro ao banco, que usa esses recursos para financiar suas operações de crédito. Em troca, ele devolve o valor com juros.',
            'how'  => 'Você escolhe um CDB na sua corretora ou banco, observando taxa, prazo e liquidez. O dinheiro fica aplicado até o vencimento ou até você resgatar, se o título tiver liquidez diária. No resgate, o banco devolve o valor investido mais os rendimentos, já descontando o imposto de renda.',
            'yield' => 'Pode render de três formas: pós-fixado (um percentual do CDI, como 100% ou 110% do CDI), prefixado (uma taxa fixa, como 12% ao ano) ou híbrido (IPCA + uma taxa fixa). O pós-fixado atrelado ao CDI é o formato mais comum.',

            'example' => [
                'principal' => 10000,
                'rate'      => 0.10,
                'days'      => 730,
                'tax'       => 'regressivo',
                'scenario'  => 'Ana aplica R$ 10.000 em um CDB que paga 100% do CDI e resgata depois de 2 anos. Para o exemplo, consideramos um CDI hipotético e constante de 10% ao ano.',
                'note'      => 'Como o prazo passou de 720 dias, a alíquota de IR é a menor da tabela: 15% sobre o rendimento.',
            ],

            'pros' => [
                'Protegido pelo FGC até R$ 250 mil por CPF e por instituição.',
                'Existem opções com liquidez diária, úteis para a reserva de emergência.',
                'Grande variedade de prazos, taxas e emissores.',
                'Bancos médios costumam pagar taxas acima do CDI.',
            ],
            'cons' => [
                'Há imposto de renda sobre o rendimento, maior em prazos curtos.',
                'CDBs com taxas mais altas geralmente não permitem resgate antes do vencimento.',
                'Resgates em menos de 30 dias pagam IOF sobre o rendimento.',
            ],
            'risks' => [
                ['title' => 'Risco de crédito', 'text' => 'O banco pode quebrar. Nesse caso, o FGC cobre até R$ 250 mil por CPF e por instituição. O que passar desse limite pode ser perdido.'],
                ['title' => 'Risco de liquidez', 'text' => 'Em CDBs sem liquidez diária, o dinheiro fica preso até o vencimento.'],
                ['title' => 'Risco de taxa', 'text' => 'Em CDBs prefixados, se os juros do país subirem, sua taxa pode ficar menos atrativa que as novas ofertas.'],
            ],
            'liquidity_text' => 'Depende do título. Alguns CDBs têm liquidez diária: você resgata quando quiser e recebe no mesmo dia ou no dia útil seguinte. Outros só podem ser resgatados no vencimento, e por isso costumam pagar mais.',
            'term_text'      => 'Varia de poucos meses a vários anos. O prazo é definido na emissão e aparece na descrição do título.',
            'tax_text'       => 'Imposto de renda pela tabela regressiva, de 22,5% a 15% conforme o tempo de aplicação, cobrado apenas sobre o rendimento e retido na fonte. Resgates antes de 30 dias também pagam IOF sobre o rendimento.',
            'fgc_text'       => 'Sim. O FGC garante até R$ 250 mil por CPF ou CNPJ, por instituição ou conglomerado financeiro, com teto global de R$ 1 milhão a cada 4 anos.',
            'profile_text'   => 'Pode fazer sentido para quem está começando, para a reserva de emergência (com liquidez diária) e para quem quer previsibilidade com proteção do FGC. É adequado para diferentes perfis, do conservador ao arrojado.',
        ],

        /* ============================ LCI ============================ */
        'lci' => [
            'name'         => 'LCI',
            'full'         => 'Letra de Crédito Imobiliário',
            'icon'         => 'building',
            'category'     => 'Título bancário',
            'issuer'       => 'banco',
            'issuer_label' => 'Bancos',
            'returns'      => ['pos', 'pre', 'ipca'],
            'return_label' => 'Pós, pré ou híbrido',
            'risk'         => 2,
            'liquidity'    => 'Após carência mínima',
            'term'         => 'Mínimo de 6 meses',
            'tax'          => ['isento'],
            'tax_label'    => 'Isento de IR (PF)',
            'guarantee'    => 'fgc',
            'guarantee_label' => 'FGC até R$ 250 mil',
            'summary'      => 'Título bancário ligado ao setor imobiliário, com rendimento isento de imposto de renda para pessoa física.',

            'what' => 'A LCI é um título emitido por bancos para financiar o setor imobiliário. O dinheiro captado é direcionado a operações como financiamentos de imóveis. Para estimular esse setor, o governo isenta de imposto de renda o rendimento recebido por pessoas físicas.',
            'how'  => 'Funciona como um CDB: você empresta dinheiro ao banco e recebe juros. A diferença está no destino dos recursos, na isenção de IR e no prazo mínimo obrigatório, durante o qual não é possível resgatar.',
            'yield' => 'Pode ser pós-fixada (percentual do CDI), prefixada ou atrelada ao IPCA. Como é isenta, a taxa costuma ser menor que a de um CDB equivalente, por exemplo 90% do CDI. Para comparar com um CDB, é preciso considerar o imposto que o CDB pagaria.',

            'example' => [
                'principal' => 10000,
                'rate'      => 0.09,
                'days'      => 365,
                'tax'       => 'isento',
                'scenario'  => 'Bruno aplica R$ 10.000 em uma LCI que paga 90% do CDI, por 1 ano. Considerando um CDI hipotético de 10% ao ano, a LCI rende 9% ao ano.',
                'note'      => 'Sem imposto, o rendimento bruto é igual ao líquido. Um CDB precisaria render cerca de 10,9% ao ano no mesmo prazo para entregar o mesmo valor líquido, já que pagaria 17,5% de IR.',
            ],

            'pros' => [
                'Rendimento isento de imposto de renda para pessoa física.',
                'Protegida pelo FGC até R$ 250 mil por CPF e por instituição.',
                'Sem IOF na prática, porque o prazo mínimo é bem maior que 30 dias.',
            ],
            'cons' => [
                'Prazo mínimo obrigatório: o dinheiro não pode ser resgatado antes do fim da carência.',
                'Taxas nominais geralmente menores que as de CDBs.',
                'Menos opções disponíveis que CDBs, e às vezes com aplicação mínima mais alta.',
            ],
            'risks' => [
                ['title' => 'Risco de crédito', 'text' => 'Se o banco emissor quebrar, o FGC cobre até R$ 250 mil por CPF e por instituição.'],
                ['title' => 'Risco de liquidez', 'text' => 'Durante a carência não há como resgatar. Depois dela, a liquidez depende das regras de cada título.'],
                ['title' => 'Risco regulatório', 'text' => 'A isenção de IR é definida em lei e já foi alvo de propostas de mudança. Hoje ela continua valendo para pessoa física.'],
            ],
            'liquidity_text' => 'Só depois do prazo mínimo definido pelo Conselho Monetário Nacional. Após esse período, algumas LCIs passam a ter liquidez diária e outras só podem ser resgatadas no vencimento.',
            'term_text'      => 'Prazo mínimo de 6 meses para LCIs pós ou prefixadas e de 36 meses para LCIs atreladas ao IPCA (Resolução CMN 5.215/2025). Muitos títulos têm vencimento maior que o mínimo.',
            'tax_text'       => 'Isenta de imposto de renda para pessoa física. Pessoas jurídicas pagam IR normalmente.',
            'fgc_text'       => 'Sim. Até R$ 250 mil por CPF ou CNPJ, por instituição ou conglomerado, com teto global de R$ 1 milhão a cada 4 anos.',
            'profile_text'   => 'Pode fazer sentido para quem tem dinheiro que não vai precisar durante a carência e quer um rendimento livre de IR com a proteção do FGC. Não é indicada para a reserva de emergência.',
        ],

        /* ============================ LCA ============================ */
        'lca' => [
            'name'         => 'LCA',
            'full'         => 'Letra de Crédito do Agronegócio',
            'icon'         => 'globe',
            'category'     => 'Título bancário',
            'issuer'       => 'banco',
            'issuer_label' => 'Bancos',
            'returns'      => ['pos', 'pre', 'ipca'],
            'return_label' => 'Pós, pré ou híbrido',
            'risk'         => 2,
            'liquidity'    => 'Após carência mínima',
            'term'         => 'Mínimo de 6 meses',
            'tax'          => ['isento'],
            'tax_label'    => 'Isento de IR (PF)',
            'guarantee'    => 'fgc',
            'guarantee_label' => 'FGC até R$ 250 mil',
            'summary'      => 'Título bancário que financia o agronegócio, também isento de imposto de renda para pessoa física.',

            'what' => 'A LCA é um título emitido por bancos para financiar o agronegócio, como crédito a produtores rurais e cooperativas. Assim como a LCI, o rendimento é isento de imposto de renda para pessoas físicas.',
            'how'  => 'Você empresta dinheiro ao banco por um prazo definido e recebe o valor de volta com juros. Existe um prazo mínimo obrigatório durante o qual não é possível resgatar.',
            'yield' => 'Pode ser pós-fixada (percentual do CDI), prefixada ou atrelada ao IPCA. A taxa costuma ser menor que a de um CDB, porque já é líquida de imposto.',

            'example' => [
                'principal' => 20000,
                'rate'      => 0.092,
                'days'      => 730,
                'tax'       => 'isento',
                'scenario'  => 'Carla aplica R$ 20.000 em uma LCA que paga 92% do CDI, por 2 anos. Considerando um CDI hipotético e constante de 10% ao ano, a LCA rende 9,2% ao ano.',
                'note'      => 'Por ser isenta, o valor líquido é igual ao bruto. Um CDB de 2 anos pagaria 15% de IR e precisaria render cerca de 10,7% ao ano para empatar.',
            ],

            'pros' => [
                'Rendimento isento de imposto de renda para pessoa física.',
                'Protegida pelo FGC até R$ 250 mil por CPF e por instituição.',
                'Prazo mínimo menor que o da LCI quando atrelada à inflação (12 contra 36 meses).',
            ],
            'cons' => [
                'O dinheiro fica preso durante a carência.',
                'Taxas nominais menores que as de CDBs.',
                'Oferta concentrada em bancos com carteira de crédito rural.',
            ],
            'risks' => [
                ['title' => 'Risco de crédito', 'text' => 'Se o banco emissor quebrar, o FGC cobre até R$ 250 mil por CPF e por instituição.'],
                ['title' => 'Risco de liquidez', 'text' => 'Não é possível resgatar antes do prazo mínimo.'],
                ['title' => 'Risco regulatório', 'text' => 'Mudanças na legislação podem alterar a isenção ou os prazos mínimos para novas emissões.'],
            ],
            'liquidity_text' => 'Somente após o prazo mínimo. Depois dele, a liquidez depende de cada título: alguns permitem resgate diário, outros só no vencimento.',
            'term_text'      => 'Prazo mínimo de 6 meses para LCAs pós ou prefixadas e de 12 meses para LCAs atreladas ao IPCA (Resolução CMN 5.215/2025).',
            'tax_text'       => 'Isenta de imposto de renda para pessoa física. Pessoas jurídicas pagam IR normalmente.',
            'fgc_text'       => 'Sim. Até R$ 250 mil por CPF ou CNPJ, por instituição ou conglomerado, com teto global de R$ 1 milhão a cada 4 anos.',
            'profile_text'   => 'Pode fazer sentido para objetivos de médio prazo, para quem não precisará do dinheiro durante a carência e quer rendimento isento com proteção do FGC.',
        ],

        /* ============================ LC ============================ */
        'lc' => [
            'name'         => 'LC',
            'full'         => 'Letra de Câmbio',
            'icon'         => 'wallet',
            'category'     => 'Título bancário',
            'issuer'       => 'banco',
            'issuer_label' => 'Financeiras',
            'returns'      => ['pos', 'pre', 'ipca'],
            'return_label' => 'Pós, pré ou híbrido',
            'risk'         => 2,
            'liquidity'    => 'Geralmente no vencimento',
            'term'         => 'Meses a alguns anos',
            'tax'          => ['regressivo'],
            'tax_label'    => 'IR regressivo + IOF',
            'guarantee'    => 'fgc',
            'guarantee_label' => 'FGC até R$ 250 mil',
            'summary'      => 'Parecida com o CDB, mas emitida por financeiras. Costuma pagar taxas maiores em troca de menos liquidez.',

            'what' => 'A Letra de Câmbio é um título emitido por financeiras, as sociedades de crédito, financiamento e investimento. Essas instituições oferecem crédito ao consumidor, como financiamento de veículos e crédito pessoal, e usam a LC para captar recursos.',
            'how'  => 'Funciona como um CDB: você empresta dinheiro à financeira por um prazo determinado e recebe juros. Na maioria dos casos, o resgate só é possível no vencimento.',
            'yield' => 'Pode ser pós-fixada, prefixada ou atrelada ao IPCA. Por serem instituições menores e menos conhecidas, as financeiras costumam pagar taxas acima das de grandes bancos.',

            'example' => [
                'principal' => 10000,
                'rate'      => 0.11,
                'days'      => 730,
                'tax'       => 'regressivo',
                'scenario'  => 'Diego aplica R$ 10.000 em uma LC que paga 110% do CDI por 2 anos. Com um CDI hipotético de 10% ao ano, a LC rende 11% ao ano.',
                'note'      => 'Com mais de 720 dias, o IR é de 15% sobre o rendimento.',
            ],

            'pros' => [
                'Protegida pelo FGC até R$ 250 mil por CPF e por instituição.',
                'Taxas geralmente mais altas que as de CDBs de grandes bancos.',
                'Funcionamento simples, igual ao de um CDB.',
            ],
            'cons' => [
                'Normalmente sem liquidez antes do vencimento.',
                'Imposto de renda pela tabela regressiva.',
                'Menos ofertas disponíveis nas plataformas.',
            ],
            'risks' => [
                ['title' => 'Risco de crédito', 'text' => 'Financeiras são, em geral, menores que bancos. Se quebrarem, o FGC cobre até R$ 250 mil por CPF e por instituição.'],
                ['title' => 'Risco de liquidez', 'text' => 'Como o resgate costuma ser apenas no vencimento, o dinheiro fica indisponível durante todo o prazo.'],
            ],
            'liquidity_text' => 'Na maioria dos casos, apenas no vencimento. Algumas LCs oferecem liquidez antes disso, mas com taxas menores.',
            'term_text'      => 'De alguns meses a poucos anos, conforme a emissão.',
            'tax_text'       => 'Imposto de renda pela tabela regressiva, de 22,5% a 15%, retido na fonte. IOF sobre o rendimento em resgates antes de 30 dias.',
            'fgc_text'       => 'Sim. Até R$ 250 mil por CPF ou CNPJ, por instituição ou conglomerado, com teto global de R$ 1 milhão a cada 4 anos.',
            'profile_text'   => 'Pode fazer sentido para quem tem um objetivo com data definida e aceita deixar o dinheiro aplicado até o vencimento em troca de uma taxa maior, dentro do limite do FGC.',
        ],

        /* ============================ TESOURO SELIC ============================ */
        'tesouro-selic' => [
            'name'         => 'Tesouro Selic',
            'full'         => 'Título público pós-fixado (LFT)',
            'icon'         => 'landmark',
            'category'     => 'Título público',
            'issuer'       => 'governo',
            'issuer_label' => 'Tesouro Nacional',
            'returns'      => ['pos'],
            'return_label' => 'Pós-fixado (Selic)',
            'risk'         => 1,
            'liquidity'    => 'Diária',
            'term'         => 'Cerca de 2 a 6 anos',
            'tax'          => ['regressivo'],
            'tax_label'    => 'IR regressivo + IOF',
            'guarantee'    => 'tesouro',
            'guarantee_label' => 'Tesouro Nacional',
            'summary'      => 'Título do governo que acompanha a taxa Selic. É considerado o investimento de menor risco do país.',

            'what' => 'O Tesouro Selic é um título público: ao comprá-lo, você empresta dinheiro ao governo federal. Ele é negociado pelo programa Tesouro Direto e é considerado o investimento mais seguro do Brasil, porque o risco é o do próprio governo.',
            'how'  => 'Você compra o título pelo Tesouro Direto, por meio de uma corretora ou banco habilitado, com valores a partir de cerca de R$ 30. O Tesouro Nacional recompra os títulos diariamente, então você pode vender quando quiser.',
            'yield' => 'Acompanha a taxa Selic, a taxa básica de juros da economia. Ao comprar, pode haver um pequeno ágio ou deságio, mas como a variação diária é mínima ele é o título público mais estável.',

            'example' => [
                'principal' => 10000,
                'rate'      => 0.10,
                'days'      => 365,
                'tax'       => 'regressivo',
                'scenario'  => 'Eduarda guarda R$ 10.000 da sua reserva de emergência no Tesouro Selic e vende após 1 ano. Para o exemplo, consideramos uma Selic hipotética e constante de 10% ao ano.',
                'note'      => 'Com 365 dias, a alíquota de IR é de 17,5%. Investimentos de até R$ 10 mil no Tesouro Selic são isentos da taxa de custódia da B3.',
            ],

            'pros' => [
                'Menor risco de crédito do país, com garantia do Tesouro Nacional.',
                'Liquidez diária com oscilação mínima, ideal para a reserva de emergência.',
                'Aplicação mínima baixa, a partir de cerca de R$ 30.',
                'Se os juros sobem, o rendimento sobe junto.',
            ],
            'cons' => [
                'Imposto de renda regressivo, alto em prazos curtos.',
                'Taxa de custódia da B3 de 0,20% ao ano sobre o valor que passar de R$ 10 mil.',
                'Se os juros caem, o rendimento cai junto.',
            ],
            'risks' => [
                ['title' => 'Risco soberano', 'text' => 'O risco é o de o governo federal não pagar sua dívida, considerado o mais baixo do país.'],
                ['title' => 'Oscilação mínima', 'text' => 'Pequenas variações de preço podem ocorrer, especialmente nos primeiros dias, mas tendem a ser insignificantes.'],
            ],
            'liquidity_text' => 'Diária. O Tesouro Nacional recompra o título em todos os dias úteis, e o dinheiro costuma cair no mesmo dia ou no dia útil seguinte, conforme o horário da venda.',
            'term_text'      => 'Cada título tem uma data de vencimento, normalmente de 2 a 6 anos. Você não precisa esperar o vencimento para vender.',
            'tax_text'       => 'Imposto de renda pela tabela regressiva, de 22,5% a 15%, retido na fonte. IOF sobre o rendimento em vendas antes de 30 dias.',
            'fgc_text'       => 'Não. Títulos públicos não são cobertos pelo FGC porque a garantia é do próprio Tesouro Nacional, considerada mais forte.',
            'profile_text'   => 'Pode fazer sentido para a reserva de emergência, para quem está dando os primeiros passos e para qualquer objetivo de curto prazo que precise de segurança e liquidez.',
        ],

        /* ============================ TESOURO IPCA+ ============================ */
        'tesouro-ipca' => [
            'name'         => 'Tesouro IPCA+',
            'full'         => 'Título público atrelado à inflação (NTN-B)',
            'icon'         => 'shield-check',
            'category'     => 'Título público',
            'issuer'       => 'governo',
            'issuer_label' => 'Tesouro Nacional',
            'returns'      => ['ipca'],
            'return_label' => 'IPCA + taxa fixa',
            'risk'         => 2,
            'liquidity'    => 'Diária, com marcação a mercado',
            'term'         => 'Médio e longo prazo',
            'tax'          => ['regressivo'],
            'tax_label'    => 'IR regressivo + IOF',
            'guarantee'    => 'tesouro',
            'guarantee_label' => 'Tesouro Nacional',
            'summary'      => 'Título do governo que paga a inflação mais uma taxa fixa. Protege o poder de compra no longo prazo.',

            'what' => 'O Tesouro IPCA+ é um título público que garante ganho acima da inflação. Ele paga a variação do IPCA, o índice oficial de inflação do país, mais uma taxa fixa definida no momento da compra.',
            'how'  => 'Você compra pelo Tesouro Direto e trava a taxa real do dia. Existe a versão tradicional, que paga tudo no vencimento, e a versão com juros semestrais, que paga parte dos rendimentos a cada seis meses.',
            'yield' => 'Rende IPCA + uma taxa fixa, por exemplo IPCA + 6% ao ano. Se você levar até o vencimento, recebe exatamente a inflação do período mais a taxa contratada. Antes disso, o preço oscila com a marcação a mercado.',

            'example' => [
                'principal'   => 10000,
                'rate'        => 0.1077, // (1,045 × 1,06) − 1, arredondado
                'rate_parts'  => ['ipca' => 0.045, 'real' => 0.06],
                'days'        => 1825,
                'tax'         => 'regressivo',
                'scenario'    => 'Felipe investe R$ 10.000 no Tesouro IPCA+ com taxa de IPCA + 6% ao ano e leva até o vencimento, em 5 anos. Considerando um IPCA hipotético e constante de 4,5% ao ano.',
                'note'        => 'A rentabilidade nominal combinada é (1,045 × 1,06) − 1 ≈ 10,77% ao ano. Com mais de 720 dias, o IR é de 15%. O exemplo não inclui a taxa de custódia da B3.',
            ],

            'pros' => [
                'Protege o poder de compra: o rendimento sempre acompanha a inflação.',
                'Permite travar uma taxa real por muitos anos.',
                'Garantia do Tesouro Nacional.',
                'Se os juros caírem, é possível vender antes com lucro.',
            ],
            'cons' => [
                'Pode mostrar perdas se vendido antes do vencimento (marcação a mercado).',
                'Taxa de custódia da B3 de 0,20% ao ano.',
                'Menos indicado para dinheiro que pode ser necessário no curto prazo.',
            ],
            'risks' => [
                ['title' => 'Marcação a mercado', 'text' => 'O preço do título muda todos os dias conforme os juros do mercado. Se os juros sobem, o preço cai, e vender antes do vencimento pode gerar prejuízo.'],
                ['title' => 'Risco soberano', 'text' => 'O risco de calote é o do governo federal, o mais baixo do país.'],
            ],
            'liquidity_text' => 'Diária: o Tesouro recompra o título todos os dias úteis. Porém, o valor de venda antes do vencimento segue o preço de mercado do dia, que pode ser maior ou menor que o esperado.',
            'term_text'      => 'Títulos de médio e longo prazo, com vencimentos que podem passar de 20 anos. A taxa contratada só é garantida para quem leva até o vencimento.',
            'tax_text'       => 'Imposto de renda pela tabela regressiva, de 22,5% a 15%. Na versão com juros semestrais, o IR é cobrado a cada pagamento, conforme o tempo desde a compra. IOF em vendas antes de 30 dias.',
            'fgc_text'       => 'Não. A garantia é do Tesouro Nacional.',
            'profile_text'   => 'Pode fazer sentido para objetivos de longo prazo, como aposentadoria ou a compra de um imóvel daqui a muitos anos, para quem consegue esperar até o vencimento.',
        ],

        /* ============================ TESOURO PREFIXADO ============================ */
        'tesouro-prefixado' => [
            'name'         => 'Tesouro Prefixado',
            'full'         => 'Título público com taxa fixa (LTN)',
            'icon'         => 'lock',
            'category'     => 'Título público',
            'issuer'       => 'governo',
            'issuer_label' => 'Tesouro Nacional',
            'returns'      => ['pre'],
            'return_label' => 'Prefixado',
            'risk'         => 2,
            'liquidity'    => 'Diária, com marcação a mercado',
            'term'         => 'Curto a médio prazo',
            'tax'          => ['regressivo'],
            'tax_label'    => 'IR regressivo + IOF',
            'guarantee'    => 'tesouro',
            'guarantee_label' => 'Tesouro Nacional',
            'summary'      => 'Título do governo com taxa definida na compra. Você sabe quanto vai receber no vencimento.',

            'what' => 'O Tesouro Prefixado é um título público com rentabilidade fixa, conhecida no momento da compra. No vencimento, cada título vale exatamente R$ 1.000 (antes do IR), e a diferença entre o preço pago e esse valor é o seu rendimento.',
            'how'  => 'Você compra pelo Tesouro Direto e trava a taxa do dia. Existe a versão que paga tudo no vencimento e a versão com juros semestrais.',
            'yield' => 'A taxa é fixa, por exemplo 11% ao ano, independentemente do que aconteça com a Selic ou a inflação depois da compra. Antes do vencimento, o preço oscila com a marcação a mercado.',

            'example' => [
                'principal' => 10000,
                'rate'      => 0.11,
                'days'      => 1095,
                'tax'       => 'regressivo',
                'scenario'  => 'Gabriela investe R$ 10.000 no Tesouro Prefixado a 11% ao ano e mantém até o vencimento, daqui a 3 anos.',
                'note'      => 'Levando até o vencimento, a taxa contratada é garantida. Com mais de 720 dias, o IR é de 15%. O exemplo não inclui a taxa de custódia da B3.',
            ],

            'pros' => [
                'Previsibilidade: você sabe quanto vai receber no vencimento.',
                'Pode ser vantajoso quando os juros estão altos e a tendência é de queda.',
                'Garantia do Tesouro Nacional.',
            ],
            'cons' => [
                'Se a inflação ou os juros subirem muito, a taxa contratada pode perder atratividade.',
                'Pode mostrar perdas se vendido antes do vencimento.',
                'Taxa de custódia da B3 de 0,20% ao ano.',
            ],
            'risks' => [
                ['title' => 'Marcação a mercado', 'text' => 'Se os juros sobem depois da compra, o preço do título cai. Vender antes do vencimento pode gerar prejuízo.'],
                ['title' => 'Risco de inflação', 'text' => 'Como a taxa é fixa, uma inflação muito alta reduz o ganho real.'],
                ['title' => 'Risco soberano', 'text' => 'Garantido pelo Tesouro Nacional, com o menor risco de crédito do país.'],
            ],
            'liquidity_text' => 'Diária: o Tesouro recompra todos os dias úteis, mas pelo preço de mercado do dia, que pode ser maior ou menor que o esperado.',
            'term_text'      => 'Vencimentos geralmente de curto a médio prazo, de 1 a 10 anos.',
            'tax_text'       => 'Imposto de renda pela tabela regressiva, de 22,5% a 15%. IOF em vendas antes de 30 dias.',
            'fgc_text'       => 'Não. A garantia é do Tesouro Nacional.',
            'profile_text'   => 'Pode fazer sentido para objetivos com data marcada, como uma viagem ou a entrada de um imóvel, para quem quer saber o valor final com antecedência e pode esperar até o vencimento.',
        ],

        /* ============================ DEBÊNTURES ============================ */
        'debentures' => [
            'name'         => 'Debêntures',
            'full'         => 'Títulos de dívida de empresas',
            'icon'         => 'building',
            'category'     => 'Crédito privado',
            'issuer'       => 'empresa',
            'issuer_label' => 'Empresas',
            'returns'      => ['pos', 'pre', 'ipca'],
            'return_label' => 'Pós, pré ou híbrido',
            'risk'         => 3,
            'liquidity'    => 'Venda no mercado secundário',
            'term'         => 'Longo prazo',
            'tax'          => ['isento', 'regressivo'],
            'tax_label'    => 'Isento (incentivadas) ou regressivo',
            'guarantee'    => 'nenhuma',
            'guarantee_label' => 'Sem garantia do FGC',
            'summary'      => 'Você empresta dinheiro diretamente a uma empresa. Paga mais que títulos bancários, mas sem a proteção do FGC.',

            'what' => 'Debêntures são títulos de dívida emitidos por empresas, geralmente sociedades anônimas, para financiar projetos e operações. Ao comprar uma debênture, você empresta dinheiro diretamente à empresa, sem um banco no meio.',
            'how'  => 'A empresa define taxa, prazo e forma de pagamento. Você compra na emissão ou no mercado secundário, por meio da corretora, e recebe juros periódicos ou no vencimento. As debêntures incentivadas financiam projetos de infraestrutura e são isentas de IR para pessoa física.',
            'yield' => 'Pode ser prefixada, pós-fixada (percentual do CDI ou CDI + taxa) ou atrelada ao IPCA. Como o risco é maior que o de um banco ou do governo, as taxas costumam ser mais altas.',

            'example' => [
                'principal'  => 10000,
                'rate'       => 0.1182, // (1,045 × 1,07) − 1, arredondado
                'rate_parts' => ['ipca' => 0.045, 'real' => 0.07],
                'days'       => 1095,
                'tax'        => 'isento',
                'scenario'   => 'Helena compra R$ 10.000 de uma debênture incentivada de infraestrutura que paga IPCA + 7% ao ano e leva até o vencimento, em 3 anos. Considerando um IPCA hipotético e constante de 4,5% ao ano.',
                'note'       => 'A taxa nominal combinada é (1,045 × 1,07) − 1 ≈ 11,82% ao ano. Por ser incentivada, o rendimento é isento de IR para pessoa física. O exemplo considera que a empresa paga tudo em dia.',
            ],

            'pros' => [
                'Taxas geralmente maiores que as de títulos bancários e públicos.',
                'Debêntures incentivadas são isentas de IR para pessoa física.',
                'Permitem diversificar entre empresas e setores.',
            ],
            'cons' => [
                'Não têm proteção do FGC.',
                'Liquidez baixa: vender antes do vencimento depende de encontrar um comprador.',
                'Exigem análise da saúde financeira da empresa emissora.',
            ],
            'risks' => [
                ['title' => 'Risco de crédito', 'text' => 'Se a empresa não conseguir pagar, você pode perder parte ou todo o valor investido. Não há FGC.'],
                ['title' => 'Risco de liquidez', 'text' => 'O mercado secundário é pequeno. Pode ser difícil vender antes do vencimento sem desconto.'],
                ['title' => 'Marcação a mercado', 'text' => 'O preço muda com os juros do mercado e com a percepção de risco da empresa.'],
            ],
            'liquidity_text' => 'Não há recompra garantida. Para sair antes do vencimento, é preciso vender no mercado secundário, pelo preço que alguém estiver disposto a pagar.',
            'term_text'      => 'Geralmente de longo prazo, de 3 a mais de 10 anos, especialmente as incentivadas de infraestrutura.',
            'tax_text'       => 'Debêntures incentivadas (Lei 12.431/2011) são isentas de IR para pessoa física. Debêntures comuns seguem a tabela regressiva, de 22,5% a 15%.',
            'fgc_text'       => 'Não. Debêntures não têm cobertura do FGC. A segurança depende da capacidade de pagamento da empresa e de eventuais garantias previstas na emissão.',
            'profile_text'   => 'Pode fazer sentido para investidores mais experientes, com horizonte longo, que entendem o risco de crédito e diversificam entre vários emissores.',
        ],
    ],
];
