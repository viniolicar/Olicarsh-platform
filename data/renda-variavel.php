<?php
/**
 * Conteúdo da aba Renda Variável.
 *
 * Regras conferidas em nov/2026:
 *  - Ações: ganho de capital 15% (isenção se vendas de ações no mês ≤ R$ 20 mil); day trade 20%.
 *  - Dividendos isentos para PF; desde jan/2026, retenção de 10% quando uma mesma empresa paga
 *    mais de R$ 50 mil no mês à mesma pessoa física, e imposto mínimo para rendas acima de
 *    R$ 600 mil/ano (Lei 15.270/2025).
 *  - JCP: IRRF de 17,5% desde jan/2026 (LC 224/2025).
 *  - FIIs: rendimentos isentos para PF com requisitos (Lei 11.033/2004, alterada pela Lei 14.754/2023);
 *    ganho de capital 20%, sem isenção.
 *  - ETFs de ações: 15% / 20% day trade, sem isenção de R$ 20 mil. ETFs de renda fixa: 25% / 20% / 15%
 *    conforme o prazo médio da carteira (Lei 13.043/2014).
 *  - BDRs: ganho 15% / 20% day trade, sem isenção; dividendos tributáveis.
 *  - Exterior (REITs diretos): 15% anual na declaração (Lei 14.754/2023); EUA retêm 30% dos dividendos.
 *
 * Nenhuma cotação é exibida. Tickers e empresas aparecem apenas como exemplos conhecidos, não como recomendação.
 *
 * Tipos de bloco aceitos em 'topics' (renderizados por includes/partials/content-block.php):
 *   text, list, cards, metrics, tickers, proscons, risks, tax, callout, steps
 */

return [

    /* ---------------------------------------------------------------
       Visão geral
       --------------------------------------------------------------- */
    'concepts' => [
        ['icon' => 'activity',    'title' => 'Volatilidade',  'text' => 'Os preços mudam todos os dias, conforme oferta e demanda. Quedas de 20% ou mais em poucos meses fazem parte do jogo.'],
        ['icon' => 'clock',       'title' => 'Horizonte longo', 'text' => 'Dinheiro que pode ser necessário em breve não deveria estar em renda variável. O tempo ajuda a diluir as oscilações.'],
        ['icon' => 'layers',      'title' => 'Diversificação', 'text' => 'Distribuir o dinheiro entre vários ativos e setores reduz o impacto de um resultado ruim isolado.'],
        ['icon' => 'scale',       'title' => 'Risco e retorno', 'text' => 'O potencial de ganho maior vem junto com a possibilidade de perda. Não existe retorno garantido.'],
    ],

    'steps' => [
        ['title' => 'Abra conta em uma corretora', 'text' => 'Instituições autorizadas pela CVM e pelo Banco Central dão acesso à bolsa.'],
        ['title' => 'Transfira o dinheiro',         'text' => 'O saldo fica na corretora, em seu nome, pronto para as ordens de compra.'],
        ['title' => 'Envie a ordem pelo home broker', 'text' => 'Escolha o código do ativo, a quantidade e o preço durante o pregão.'],
        ['title' => 'Acompanhe e declare',          'text' => 'Os ativos ficam registrados na B3 em seu CPF. Lucros e rendimentos precisam ser declarados no IR.'],
    ],

    /* ---------------------------------------------------------------
       Categorias
       --------------------------------------------------------------- */
    'categories' => [

        /* ============================ AÇÕES ============================ */
        'acoes' => [
            'name'       => 'Ações',
            'full'       => 'Participação no capital de empresas listadas na B3',
            'icon'       => 'chart-line',
            'summary'    => 'Ao comprar uma ação, você se torna sócio de uma empresa e participa dos lucros e da valorização dela.',
            'risk'       => 4,
            'where'      => 'B3',
            'earns'      => 'Dividendos, JCP e valorização',
            'liquidity'  => 'Pregão diário, liquidação em D+2',
            'tax_income' => 'Dividendos isentos (com exceções)',
            'tax_gain'   => '15%, isento até R$ 20 mil/mês em vendas',
            'currency'   => 'Não',
            'tags'       => ['Sociedade', 'Dividendos', 'Longo prazo'],

            'topics' => [
                [
                    'id' => 'o-que-sao', 'title' => 'O que são ações?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Uma ação é a menor parte do capital de uma empresa. Quando uma companhia abre o capital na bolsa, ela divide sua propriedade em milhões de ações e as oferece a investidores.',
                            'Ao comprar uma ação, você vira sócio daquela empresa, ainda que com uma participação pequena. Se a empresa cresce e lucra, você participa desse resultado; se ela vai mal, sua ação tende a perder valor.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-funcionam', 'title' => 'Como funcionam?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'As ações são negociadas na B3, a bolsa de valores brasileira, durante o pregão em dias úteis. A compra e a venda são feitas por meio de uma corretora, pelo home broker ou aplicativo.',
                        ]],
                        ['type' => 'cards', 'columns' => 3, 'items' => [
                            ['tag' => 'Final 3', 'title' => 'Ordinárias (ON)', 'text' => 'Dão direito a voto nas assembleias da empresa. Ex.: VALE3.'],
                            ['tag' => 'Final 4', 'title' => 'Preferenciais (PN)', 'text' => 'Têm preferência no recebimento de dividendos e, em geral, não votam. Ex.: ITUB4.'],
                            ['tag' => 'Final 11', 'title' => 'Units', 'text' => 'Pacotes que reúnem ações ON e PN da mesma empresa em um único código.'],
                        ]],
                        ['type' => 'list', 'items' => [
                            'O lote padrão é de 100 ações. No mercado fracionário você compra de 1 a 99 ações, usando o código com "F" no final (ex.: ITUB4F).',
                            'A liquidação acontece em D+2: o dinheiro sai da sua conta e as ações passam para o seu nome dois dias úteis após a compra.',
                            'As ações ficam registradas na B3 em seu CPF, mesmo que a corretora deixe de existir.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-ganhar', 'title' => 'Como se ganha dinheiro com ações?',
                    'blocks' => [
                        ['type' => 'cards', 'columns' => 3, 'items' => [
                            ['icon' => 'coins',       'title' => 'Dividendos', 'text' => 'Parte do lucro distribuída aos acionistas em dinheiro. A Lei das S.A. exige um dividendo mínimo obrigatório, definido no estatuto de cada empresa.'],
                            ['icon' => 'percent',     'title' => 'Juros sobre capital próprio', 'text' => 'Outra forma de distribuir lucro, vantajosa para a empresa. Para o investidor, tem 17,5% de IR retido na fonte.'],
                            ['icon' => 'trending-up', 'title' => 'Valorização', 'text' => 'Se a empresa cresce e o mercado passa a pagar mais por ela, você pode vender a ação por um preço maior do que pagou.'],
                        ]],
                        ['type' => 'callout', 'text' => 'Para receber dividendos, é preciso ter a ação até a "data com" anunciada pela empresa. Quem compra a partir da "data ex" não recebe aquele pagamento.'],
                    ],
                ],
                [
                    'id' => 'indicadores', 'title' => 'Indicadores fundamentalistas básicos',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Indicadores ajudam a comparar empresas, mas nenhum deles sozinho diz se uma ação está "barata" ou "cara". O ideal é comparar empresas do mesmo setor e olhar vários números juntos. Os exemplos abaixo usam uma empresa hipotética.',
                        ]],
                        ['type' => 'metrics', 'items' => [
                            ['name' => 'P/L', 'full' => 'Preço sobre lucro', 'formula' => 'Preço da ação ÷ Lucro por ação', 'meaning' => 'Quantos anos de lucro atual o mercado está pagando pela empresa.', 'example' => 'R$ 30 ÷ R$ 3 = 10'],
                            ['name' => 'P/VP', 'full' => 'Preço sobre valor patrimonial', 'formula' => 'Preço da ação ÷ Patrimônio por ação', 'meaning' => 'Abaixo de 1, o mercado paga menos que o patrimônio contábil da empresa.', 'example' => 'R$ 30 ÷ R$ 20 = 1,5'],
                            ['name' => 'Dividend Yield', 'full' => 'Rendimento em dividendos', 'formula' => 'Dividendos dos últimos 12 meses ÷ Preço', 'meaning' => 'Quanto a ação pagou em proventos em relação ao seu preço.', 'example' => 'R$ 2,40 ÷ R$ 30 = 8%'],
                            ['name' => 'ROE', 'full' => 'Retorno sobre o patrimônio', 'formula' => 'Lucro líquido ÷ Patrimônio líquido', 'meaning' => 'Mostra a eficiência da empresa em gerar lucro com o capital dos sócios.', 'example' => 'R$ 150 mi ÷ R$ 1 bi = 15%'],
                            ['name' => 'Margem líquida', 'full' => 'Lucro sobre receita', 'formula' => 'Lucro líquido ÷ Receita líquida', 'meaning' => 'Quanto sobra de lucro a cada real vendido.', 'example' => 'R$ 150 mi ÷ R$ 1,5 bi = 10%'],
                            ['name' => 'Dív. líq./EBITDA', 'full' => 'Alavancagem', 'formula' => 'Dívida líquida ÷ EBITDA', 'meaning' => 'Quantos anos de geração de caixa operacional seriam necessários para pagar a dívida.', 'example' => 'R$ 2 bi ÷ R$ 1 bi = 2x'],
                        ]],
                    ],
                ],
                [
                    'id' => 'exemplos', 'title' => 'Exemplos do mercado brasileiro',
                    'blocks' => [
                        ['type' => 'tickers', 'items' => [
                            ['code' => 'ITUB4', 'name' => 'Itaú Unibanco', 'sector' => 'Bancos', 'kind' => 'Preferencial (PN)', 'note' => 'Maior banco privado do país, com operações de varejo, atacado e gestão de recursos.'],
                            ['code' => 'BBAS3', 'name' => 'Banco do Brasil', 'sector' => 'Bancos', 'kind' => 'Ordinária (ON)', 'note' => 'Sociedade de economia mista controlada pela União, forte em crédito ao agronegócio.'],
                            ['code' => 'PETR4', 'name' => 'Petrobras', 'sector' => 'Petróleo e gás', 'kind' => 'Preferencial (PN)', 'note' => 'Exploração, produção e refino de petróleo. Controlada pela União.'],
                            ['code' => 'VALE3', 'name' => 'Vale', 'sector' => 'Mineração', 'kind' => 'Ordinária (ON)', 'note' => 'Uma das maiores produtoras de minério de ferro do mundo.'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Empresas citadas por serem conhecidas e muito negociadas, não como recomendação. As cotações serão exibidas quando a integração com dados de mercado estiver ativa.'],
                    ],
                ],
                [
                    'id' => 'vantagens-riscos', 'title' => 'Vantagens e desvantagens',
                    'blocks' => [
                        ['type' => 'proscons',
                            'pros' => [
                                'Maior potencial de retorno no longo prazo.',
                                'Renda passiva com dividendos, em geral isentos de IR.',
                                'Alta liquidez nas ações mais negociadas.',
                                'É possível começar com pouco dinheiro no mercado fracionário.',
                            ],
                            'cons' => [
                                'Preços oscilam muito e podem cair por longos períodos.',
                                'Não há garantia de dividendos nem de valorização.',
                                'Exige estudo e acompanhamento das empresas.',
                                'Não há proteção do FGC.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'riscos', 'title' => 'Riscos',
                    'blocks' => [
                        ['type' => 'risks', 'items' => [
                            ['title' => 'Risco de mercado', 'text' => 'O preço pode cair por fatores da economia, juros, política ou humor dos investidores, mesmo que a empresa vá bem.'],
                            ['title' => 'Risco da empresa', 'text' => 'Má gestão, dívidas ou perda de mercado podem derrubar o valor da ação. Em casos extremos, a empresa pode quebrar.'],
                            ['title' => 'Risco de liquidez', 'text' => 'Ações pouco negociadas podem ser difíceis de vender sem aceitar um preço menor.'],
                            ['title' => 'Risco de concentração', 'text' => 'Ter muito dinheiro em uma única empresa ou setor aumenta o impacto de um resultado ruim.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'tributacao', 'title' => 'Tributação',
                    'blocks' => [
                        ['type' => 'tax', 'rows' => [
                            ['label' => 'Ganho na venda (operações comuns)', 'value' => '15%', 'note' => 'Isento quando o total de vendas de ações no mês é de até R$ 20 mil.'],
                            ['label' => 'Ganho em day trade', 'value' => '20%', 'note' => 'Compra e venda no mesmo dia. Não tem isenção.'],
                            ['label' => 'Dividendos', 'value' => 'Isentos', 'note' => 'Desde 2026, há retenção de 10% quando uma mesma empresa paga mais de R$ 50 mil no mês à mesma pessoa (Lei 15.270/2025).'],
                            ['label' => 'Juros sobre capital próprio', 'value' => '17,5%', 'note' => 'Retido na fonte pela empresa (LC 224/2025).'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'O imposto sobre ganhos é pago pelo próprio investidor via DARF até o último dia útil do mês seguinte à venda. Rendas anuais acima de R$ 600 mil também estão sujeitas ao imposto mínimo criado pela Lei 15.270/2025.'],
                    ],
                ],
                [
                    'id' => 'perfil', 'title' => 'Para quem pode fazer sentido?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Para quem tem objetivos de longo prazo, já tem uma reserva de emergência montada e aceita ver o patrimônio oscilar no caminho. É comum começar com uma parcela pequena da carteira e aumentar conforme o conhecimento cresce.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ============================ FIIs ============================ */
        'fiis' => [
            'name'       => 'Fundos Imobiliários',
            'full'       => 'FIIs: cotas de fundos que investem no mercado imobiliário',
            'icon'       => 'building',
            'summary'    => 'Você investe em imóveis e títulos imobiliários comprando cotas na bolsa e recebe rendimentos, geralmente todo mês.',
            'risk'       => 3,
            'where'      => 'B3',
            'earns'      => 'Rendimentos mensais e valorização',
            'liquidity'  => 'Pregão diário, liquidação em D+2',
            'tax_income' => 'Rendimentos isentos para PF (com requisitos)',
            'tax_gain'   => '20%, sem isenção',
            'currency'   => 'Não',
            'tags'       => ['Renda mensal', 'Imóveis', 'Isenção de IR'],

            'topics' => [
                [
                    'id' => 'o-que-sao', 'title' => 'O que são FIIs?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Fundos imobiliários reúnem o dinheiro de muitos investidores para aplicar no mercado imobiliário: comprar imóveis e alugá-los, ou investir em títulos de dívida ligados a imóveis.',
                            'Em vez de comprar um imóvel inteiro, você compra cotas do fundo na bolsa e passa a receber uma parte proporcional dos aluguéis e juros, sem precisar lidar com inquilinos, reformas ou escritura.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-funcionam', 'title' => 'Como funcionam?',
                    'blocks' => [
                        ['type' => 'list', 'items' => [
                            'Cada fundo tem um administrador e um gestor profissional, que escolhem os ativos e cuidam da operação. Eles cobram taxas descontadas do resultado do fundo.',
                            'As cotas são negociadas na B3, como ações, e os códigos terminam em 11.',
                            'Por lei, os FIIs distribuem pelo menos 95% do lucro apurado em regime de caixa a cada semestre. Na prática, a maioria paga rendimentos todo mês.',
                            'O valor da cota oscila na bolsa conforme oferta e demanda, juros e expectativas sobre os imóveis.',
                        ]],
                    ],
                ],
                [
                    'id' => 'tipos', 'title' => 'Fundos de tijolo, de papel e híbridos',
                    'blocks' => [
                        ['type' => 'cards', 'columns' => 3, 'items' => [
                            ['icon' => 'building', 'title' => 'Tijolo', 'text' => 'Investem em imóveis físicos, como galpões logísticos, shoppings, lajes corporativas, agências bancárias e hospitais. A renda vem dos aluguéis.', 'meta' => 'Riscos principais: vacância e inadimplência'],
                            ['icon' => 'book-open', 'title' => 'Papel', 'text' => 'Investem em títulos de dívida imobiliária, principalmente CRIs. O rendimento acompanha juros e índices como CDI e IPCA.', 'meta' => 'Risco principal: crédito dos devedores'],
                            ['icon' => 'layers', 'title' => 'Híbridos', 'text' => 'Combinam imóveis físicos e títulos de dívida em uma mesma carteira, buscando equilibrar renda e diversificação.', 'meta' => 'Riscos: combinação dos dois tipos'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Existem também os fundos de fundos (FoFs), que compram cotas de outros FIIs e funcionam como uma carteira diversificada pronta.'],
                    ],
                ],
                [
                    'id' => 'dividendos', 'title' => 'Rendimentos (dividendos)',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Os rendimentos dos FIIs são popularmente chamados de dividendos. Eles vêm dos aluguéis recebidos, no caso dos fundos de tijolo, ou dos juros dos títulos, no caso dos fundos de papel.',
                            'Para pessoa física, esses rendimentos são isentos de imposto de renda, desde que o fundo e o investidor cumpram os requisitos da lei. O valor pago varia mês a mês e não é garantido.',
                        ]],
                    ],
                ],
                [
                    'id' => 'indicadores', 'title' => 'Vacância, P/VP e outros indicadores',
                    'blocks' => [
                        ['type' => 'metrics', 'items' => [
                            ['name' => 'Vacância física', 'full' => 'Área vazia', 'formula' => 'Área vaga ÷ Área total', 'meaning' => 'Indica quanto dos imóveis está sem inquilino. Quanto maior, menor a renda.', 'example' => '10 mil m² ÷ 100 mil m² = 10%'],
                            ['name' => 'Vacância financeira', 'full' => 'Receita perdida', 'formula' => 'Aluguel não recebido ÷ Aluguel potencial', 'meaning' => 'Mostra o impacto da vacância no bolso, já que imóveis têm valores de aluguel diferentes.', 'example' => 'R$ 0,5 mi ÷ R$ 4 mi = 12,5%'],
                            ['name' => 'P/VP', 'full' => 'Preço sobre valor patrimonial', 'formula' => 'Preço da cota ÷ Valor patrimonial da cota', 'meaning' => 'Abaixo de 1, a cota é negociada com desconto em relação ao valor dos ativos; acima de 1, com ágio.', 'example' => 'R$ 95 ÷ R$ 100 = 0,95'],
                            ['name' => 'Dividend Yield', 'full' => 'Rendimento sobre o preço', 'formula' => 'Rendimentos de 12 meses ÷ Preço da cota', 'meaning' => 'Quanto o fundo distribuiu em relação ao preço atual da cota.', 'example' => 'R$ 9,60 ÷ R$ 100 = 9,6%'],
                        ]],
                    ],
                ],
                [
                    'id' => 'vantagens-riscos', 'title' => 'Vantagens e desvantagens',
                    'blocks' => [
                        ['type' => 'proscons',
                            'pros' => [
                                'Renda geralmente mensal e isenta de IR para pessoa física.',
                                'Acesso a imóveis de alto padrão com pouco dinheiro.',
                                'Gestão profissional, sem trabalho com inquilinos.',
                                'Mais fácil de vender que um imóvel físico.',
                            ],
                            'cons' => [
                                'O preço da cota oscila e pode cair, principalmente quando os juros sobem.',
                                'Rendimentos variam e podem ser reduzidos.',
                                'Lucro na venda paga 20% de IR, sem isenção.',
                                'Não há proteção do FGC.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'riscos', 'title' => 'Riscos',
                    'blocks' => [
                        ['type' => 'risks', 'items' => [
                            ['title' => 'Vacância e inadimplência', 'text' => 'Imóveis vazios ou inquilinos que não pagam reduzem os rendimentos de fundos de tijolo.'],
                            ['title' => 'Risco de crédito', 'text' => 'Em fundos de papel, se os devedores dos CRIs não pagarem, o fundo perde receita.'],
                            ['title' => 'Risco de juros', 'text' => 'Quando a Selic sobe, a renda fixa fica mais atrativa e as cotas de FIIs tendem a cair.'],
                            ['title' => 'Risco de liquidez e concentração', 'text' => 'Fundos pequenos ou com poucos imóveis podem ser difíceis de vender e mais sensíveis a um único problema.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'tributacao', 'title' => 'Tributação',
                    'blocks' => [
                        ['type' => 'tax', 'rows' => [
                            ['label' => 'Rendimentos mensais', 'value' => 'Isentos', 'note' => 'Para pessoa física, se o fundo tiver ao menos 100 cotistas e cotas negociadas exclusivamente em bolsa ou balcão organizado, e o investidor tiver menos de 10% das cotas e dos rendimentos.'],
                            ['label' => 'Ganho na venda das cotas', 'value' => '20%', 'note' => 'Vale para operações comuns e day trade, sem a isenção de R$ 20 mil das ações.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'perfil', 'title' => 'Para quem pode fazer sentido?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Para quem busca renda recorrente e exposição ao mercado imobiliário sem comprar um imóvel, e entende que o valor das cotas oscila. Costuma ser usado por investidores que querem complementar a renda no longo prazo.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ============================ ETFs ============================ */
        'etfs' => [
            'name'       => 'ETFs',
            'full'       => 'Fundos de índice negociados em bolsa',
            'icon'       => 'layers',
            'summary'    => 'Com um único código, você investe em uma cesta de ativos que replica um índice, como o Ibovespa ou o S&P 500.',
            'risk'       => 3,
            'where'      => 'B3',
            'earns'      => 'Valorização do índice',
            'liquidity'  => 'Pregão diário, liquidação em D+2',
            'tax_income' => 'Em geral reinvestem os proventos',
            'tax_gain'   => '15% (ações) ou tabela própria (renda fixa)',
            'currency'   => 'Depende do índice',
            'tags'       => ['Diversificação', 'Custo baixo', 'Gestão passiva'],

            'topics' => [
                [
                    'id' => 'o-que-sao', 'title' => 'O que são ETFs?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'ETF significa Exchange Traded Fund, ou fundo de índice. É um fundo que tem como objetivo acompanhar o desempenho de um índice de mercado, comprando os ativos que fazem parte dele nas mesmas proporções.',
                            'Na prática, ao comprar uma cota de um ETF que replica o Ibovespa, você passa a ter exposição a todas as empresas do índice de uma só vez.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-funcionam', 'title' => 'Como funcionam?',
                    'blocks' => [
                        ['type' => 'list', 'items' => [
                            'As cotas são negociadas na B3 como ações, com códigos que terminam em 11.',
                            'A gestão é passiva: o gestor apenas replica o índice, por isso a taxa de administração costuma ser baixa.',
                            'A maioria dos ETFs brasileiros reinveste automaticamente os dividendos recebidos das empresas.',
                            'Há ETFs de ações brasileiras, de ações internacionais, de renda fixa e de criptoativos.',
                        ]],
                    ],
                ],
                [
                    'id' => 'exemplos', 'title' => 'Exemplos',
                    'blocks' => [
                        ['type' => 'tickers', 'items' => [
                            ['code' => 'BOVA11', 'name' => 'Ibovespa', 'sector' => 'Ações brasileiras', 'kind' => 'ETF de ações', 'note' => 'Replica o principal índice da bolsa brasileira.'],
                            ['code' => 'SMAL11', 'name' => 'Small Caps', 'sector' => 'Ações brasileiras', 'kind' => 'ETF de ações', 'note' => 'Replica o índice de empresas de menor valor de mercado da B3.'],
                            ['code' => 'IVVB11', 'name' => 'S&P 500', 'sector' => 'Ações dos EUA', 'kind' => 'ETF internacional', 'note' => 'Acompanha as 500 maiores empresas americanas, com variação do dólar.'],
                            ['code' => 'IMAB11', 'name' => 'IMA-B', 'sector' => 'Títulos públicos', 'kind' => 'ETF de renda fixa', 'note' => 'Replica um índice de títulos públicos atrelados à inflação.'],
                            ['code' => 'HASH11', 'name' => 'Criptoativos', 'sector' => 'Cripto', 'kind' => 'ETF de cripto', 'note' => 'Acompanha um índice de criptoativos, sem precisar de carteira digital.'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Exemplos de ETFs conhecidos negociados na B3, citados apenas para ilustrar os tipos existentes. Não é recomendação.'],
                    ],
                ],
                [
                    'id' => 'vantagens-riscos', 'title' => 'Vantagens e desvantagens',
                    'blocks' => [
                        ['type' => 'proscons',
                            'pros' => [
                                'Diversificação imediata com um único código.',
                                'Taxas de administração geralmente baixas.',
                                'Transparência: a carteira segue regras públicas do índice.',
                                'Acesso simples a mercados internacionais e a outras classes de ativos.',
                            ],
                            'cons' => [
                                'Acompanha o índice também nas quedas.',
                                'Não tem a isenção de R$ 20 mil mensais das ações.',
                                'Alguns ETFs têm baixo volume de negociação.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'riscos', 'title' => 'Riscos',
                    'blocks' => [
                        ['type' => 'risks', 'items' => [
                            ['title' => 'Risco de mercado', 'text' => 'Se o índice cair, o ETF cai junto. Não há gestor tentando evitar as quedas.'],
                            ['title' => 'Risco cambial', 'text' => 'ETFs de índices estrangeiros variam também com o dólar.'],
                            ['title' => 'Erro de acompanhamento', 'text' => 'Custos e ajustes podem fazer o ETF render um pouco diferente do índice.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'tributacao', 'title' => 'Tributação',
                    'blocks' => [
                        ['type' => 'tax', 'rows' => [
                            ['label' => 'ETFs de ações: ganho na venda', 'value' => '15%', 'note' => 'Day trade: 20%. Não há isenção para vendas de até R$ 20 mil.'],
                            ['label' => 'ETFs de renda fixa: prazo médio até 180 dias', 'value' => '25%', 'note' => 'Retido na fonte na venda.'],
                            ['label' => 'ETFs de renda fixa: de 181 a 720 dias', 'value' => '20%', 'note' => 'Retido na fonte na venda.'],
                            ['label' => 'ETFs de renda fixa: acima de 720 dias', 'value' => '15%', 'note' => 'Retido na fonte na venda.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'perfil', 'title' => 'Para quem pode fazer sentido?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Para quem quer diversificar de forma simples e barata, sem escolher ações uma a uma, e para quem quer exposição a mercados internacionais ou a índices específicos com poucos cliques.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ============================ BDRs ============================ */
        'bdrs' => [
            'name'       => 'BDRs',
            'full'       => 'Certificados de empresas estrangeiras negociados no Brasil',
            'icon'       => 'globe',
            'summary'    => 'Invista em empresas como Apple e Microsoft pela B3, em reais, sem abrir conta no exterior.',
            'risk'       => 4,
            'where'      => 'B3',
            'earns'      => 'Valorização, câmbio e dividendos',
            'liquidity'  => 'Pregão diário, liquidação em D+2',
            'tax_income' => 'Dividendos tributáveis',
            'tax_gain'   => '15%, sem isenção',
            'currency'   => 'Sim, acompanha o dólar',
            'tags'       => ['Exterior', 'Dólar', 'Em reais'],

            'topics' => [
                [
                    'id' => 'o-que-sao', 'title' => 'O que são BDRs?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'BDR significa Brazilian Depositary Receipt. É um certificado emitido no Brasil por uma instituição depositária que representa ações (ou outros ativos) negociadas no exterior.',
                            'A instituição compra os papéis lá fora, mantém em custódia e emite os BDRs aqui. Assim, você investe em empresas estrangeiras pela B3, usando reais e a sua corretora de sempre.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-funcionam', 'title' => 'Como funcionam?',
                    'blocks' => [
                        ['type' => 'list', 'items' => [
                            'O preço do BDR acompanha o preço da ação lá fora, convertido pelo câmbio e ajustado pela proporção entre BDR e ação original.',
                            'Desde 2020, qualquer investidor pessoa física pode comprar BDRs na B3, sem exigência de patrimônio mínimo.',
                            'Os códigos de BDRs de ações costumam terminar em 34 ou 35. BDRs de ETFs terminam em 39.',
                            'Dividendos pagos pela empresa estrangeira são repassados em reais, já com o imposto retido no país de origem.',
                        ]],
                    ],
                ],
                [
                    'id' => 'exemplos', 'title' => 'Exemplos',
                    'blocks' => [
                        ['type' => 'tickers', 'items' => [
                            ['code' => 'AAPL34', 'name' => 'Apple', 'sector' => 'Tecnologia', 'kind' => 'BDR de ação (EUA)', 'note' => 'Fabricante do iPhone e de serviços digitais.'],
                            ['code' => 'MSFT34', 'name' => 'Microsoft', 'sector' => 'Tecnologia', 'kind' => 'BDR de ação (EUA)', 'note' => 'Software, nuvem e produtividade.'],
                            ['code' => 'AMZO34', 'name' => 'Amazon', 'sector' => 'Varejo e nuvem', 'kind' => 'BDR de ação (EUA)', 'note' => 'Comércio eletrônico e computação em nuvem.'],
                            ['code' => 'GOGL34', 'name' => 'Alphabet', 'sector' => 'Tecnologia', 'kind' => 'BDR de ação (EUA)', 'note' => 'Controladora do Google e do YouTube.'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Empresas citadas apenas como exemplos conhecidos. Não é recomendação.'],
                    ],
                ],
                [
                    'id' => 'vantagens-riscos', 'title' => 'Vantagens e desvantagens',
                    'blocks' => [
                        ['type' => 'proscons',
                            'pros' => [
                                'Acesso a grandes empresas globais sem conta no exterior.',
                                'Negociação em reais, pela corretora brasileira.',
                                'Diversificação geográfica e exposição ao dólar.',
                            ],
                            'cons' => [
                                'Sem isenção de R$ 20 mil no ganho de capital.',
                                'Dividendos são tributados duas vezes: lá fora e aqui.',
                                'Muitos BDRs têm baixa liquidez e diferença entre preço de compra e venda.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'riscos', 'title' => 'Riscos',
                    'blocks' => [
                        ['type' => 'risks', 'items' => [
                            ['title' => 'Risco cambial', 'text' => 'Se o real se valorizar frente ao dólar, o BDR pode cair mesmo que a ação lá fora suba.'],
                            ['title' => 'Risco de mercado', 'text' => 'O preço acompanha a bolsa estrangeira, sujeita às mesmas oscilações das ações.'],
                            ['title' => 'Risco de liquidez', 'text' => 'Fora dos horários e dos ativos mais negociados, o BDR pode descolar do preço justo.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'tributacao', 'title' => 'Tributação',
                    'blocks' => [
                        ['type' => 'tax', 'rows' => [
                            ['label' => 'Ganho na venda', 'value' => '15%', 'note' => 'Day trade: 20%. Não há isenção para vendas de até R$ 20 mil.'],
                            ['label' => 'Dividendos', 'value' => 'Tributáveis', 'note' => 'Chegam com o imposto já retido no país de origem e também precisam ser declarados e tributados no Brasil, conforme as regras da Receita Federal.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'perfil', 'title' => 'Para quem pode fazer sentido?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Para quem quer diversificar internacionalmente de forma prática, entende que a variação do dólar afeta o resultado e aceita a tributação mais pesada sobre os dividendos.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ============================ REITs ============================ */
        'reits' => [
            'name'       => 'REITs',
            'full'       => 'Fundos imobiliários internacionais (Real Estate Investment Trusts)',
            'icon'       => 'building',
            'summary'    => 'O equivalente aos FIIs nos Estados Unidos e em outros países: empresas que possuem imóveis e distribuem a maior parte do lucro.',
            'risk'       => 4,
            'where'      => 'Bolsas no exterior (ou via BDRs e ETFs)',
            'earns'      => 'Dividendos, valorização e câmbio',
            'liquidity'  => 'Pregão diário nas bolsas de origem',
            'tax_income' => 'Retenção de 30% nos EUA + 15% no Brasil',
            'tax_gain'   => '15% (aplicações no exterior)',
            'currency'   => 'Sim, em dólar',
            'tags'       => ['Exterior', 'Imóveis', 'Dólar'],

            'topics' => [
                [
                    'id' => 'o-que-sao', 'title' => 'O que são REITs?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'REITs (Real Estate Investment Trusts) foram criados nos Estados Unidos em 1960 para permitir que pessoas comuns investissem em grandes imóveis. Hoje existem em diversos países.',
                            'São empresas que possuem, operam ou financiam imóveis geradores de renda. Nos EUA, precisam distribuir pelo menos 90% do lucro tributável aos acionistas, o que os torna conhecidos pela renda recorrente.',
                        ]],
                    ],
                ],
                [
                    'id' => 'como-funcionam', 'title' => 'Como funcionam e como investir?',
                    'blocks' => [
                        ['type' => 'cards', 'columns' => 3, 'items' => [
                            ['icon' => 'globe',  'title' => 'Diretamente no exterior', 'text' => 'Abrindo conta em uma corretora internacional e comprando as ações do REIT na bolsa americana, em dólar.'],
                            ['icon' => 'landmark', 'title' => 'Por BDRs', 'text' => 'Alguns REITs têm BDRs negociados na B3, comprados em reais pela corretora brasileira.'],
                            ['icon' => 'layers', 'title' => 'Por ETFs', 'text' => 'ETFs de REITs reúnem dezenas de fundos imobiliários internacionais em um único código.'],
                        ]],
                        ['type' => 'list', 'items' => [
                            'Assim como os FIIs, podem ser de imóveis físicos (equity REITs) ou de recebíveis e hipotecas (mortgage REITs).',
                            'São muito mais diversos em setores: data centers, torres de telecomunicação, logística, saúde, residencial e varejo.',
                            'Costumam pagar dividendos trimestralmente; alguns pagam todo mês.',
                        ]],
                    ],
                ],
                [
                    'id' => 'exemplos', 'title' => 'Exemplos',
                    'blocks' => [
                        ['type' => 'tickers', 'items' => [
                            ['code' => 'O',    'name' => 'Realty Income', 'sector' => 'Varejo', 'kind' => 'REIT (EUA)', 'note' => 'Imóveis comerciais alugados por contratos longos; paga dividendos mensais.'],
                            ['code' => 'PLD',  'name' => 'Prologis', 'sector' => 'Logística', 'kind' => 'REIT (EUA)', 'note' => 'Uma das maiores donas de galpões logísticos do mundo.'],
                            ['code' => 'AMT',  'name' => 'American Tower', 'sector' => 'Torres de telecom', 'kind' => 'REIT (EUA)', 'note' => 'Aluga espaço em torres para operadoras de telefonia.'],
                            ['code' => 'EQIX', 'name' => 'Equinix', 'sector' => 'Data centers', 'kind' => 'REIT (EUA)', 'note' => 'Opera data centers usados por empresas de tecnologia.'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Códigos das bolsas americanas, citados apenas como exemplos conhecidos. Não é recomendação.'],
                    ],
                ],
                [
                    'id' => 'fii-x-reit', 'title' => 'Diferenças em relação aos FIIs',
                    'blocks' => [
                        ['type' => 'tax', 'compare' => ['FIIs', 'REITs'], 'rows' => [
                            ['label' => 'Estrutura', 'value' => 'Fundo de investimento', 'value2' => 'Empresa (corporation ou trust)'],
                            ['label' => 'Distribuição mínima', 'value' => '95% do lucro caixa semestral', 'value2' => '90% do lucro tributável'],
                            ['label' => 'Frequência', 'value' => 'Geralmente mensal', 'value2' => 'Geralmente trimestral'],
                            ['label' => 'IR sobre rendimentos (PF)', 'value' => 'Isento, com requisitos', 'value2' => 'Tributado lá fora e no Brasil'],
                            ['label' => 'Moeda', 'value' => 'Real', 'value2' => 'Dólar (ou moeda local)'],
                        ]],
                    ],
                ],
                [
                    'id' => 'vantagens-riscos', 'title' => 'Vantagens e desvantagens',
                    'blocks' => [
                        ['type' => 'proscons',
                            'pros' => [
                                'Mercado imobiliário muito maior e mais diversificado que o brasileiro.',
                                'Setores que quase não existem nos FIIs, como data centers e torres.',
                                'Proteção cambial: parte do patrimônio em dólar.',
                            ],
                            'cons' => [
                                'Dividendos com retenção de 30% nos EUA, além do IR no Brasil.',
                                'Exige corretora internacional ou depende de BDRs e ETFs disponíveis.',
                                'Declaração de imposto mais complexa.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'riscos', 'title' => 'Riscos',
                    'blocks' => [
                        ['type' => 'risks', 'items' => [
                            ['title' => 'Risco cambial', 'text' => 'A valorização do real reduz o valor do investimento quando convertido.'],
                            ['title' => 'Risco de juros', 'text' => 'Juros americanos mais altos tendem a pressionar os preços dos REITs.'],
                            ['title' => 'Alavancagem', 'text' => 'Muitos REITs usam bastante dívida, o que amplia ganhos e perdas.'],
                        ]],
                    ],
                ],
                [
                    'id' => 'tributacao', 'title' => 'Tributação (investimento direto no exterior)',
                    'blocks' => [
                        ['type' => 'tax', 'rows' => [
                            ['label' => 'Dividendos: retenção nos EUA', 'value' => '30%', 'note' => 'Retido na fonte para investidores brasileiros, já que não há tratado para evitar a bitributação entre os dois países.'],
                            ['label' => 'Rendimentos e ganhos no Brasil', 'value' => '15%', 'note' => 'Apurados uma vez por ano, na declaração de ajuste anual (Lei 14.754/2023), com regras para compensar o imposto pago lá fora.'],
                        ]],
                        ['type' => 'callout', 'variant' => 'muted', 'text' => 'Ao investir por BDRs ou ETFs na B3, valem as regras desses produtos. Em caso de dúvida, consulte um contador.'],
                    ],
                ],
                [
                    'id' => 'perfil', 'title' => 'Para quem pode fazer sentido?',
                    'blocks' => [
                        ['type' => 'text', 'paragraphs' => [
                            'Para quem já conhece FIIs e quer diversificar internacionalmente no setor imobiliário, aceita a exposição ao dólar e está disposto a lidar com a tributação e a declaração mais complexas.',
                        ]],
                    ],
                ],
            ],
        ],
    ],
];
