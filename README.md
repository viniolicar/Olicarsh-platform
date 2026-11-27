# Olicarsh

> Entenda o dinheiro. Construa seu futuro.

Plataforma de educação financeira: conteúdos didáticos sobre investimentos, simuladores e indicadores de mercado.
O Olicarsh **não é corretora**: não recebe dinheiro, não executa operações e não faz recomendações personalizadas.

**Stack:** HTML5 · CSS3 · JavaScript (vanilla) · PHP 8 · MySQL (a partir da Fase 3) · XAMPP

---

## Como executar

### Opção 1: XAMPP (Apache)
1. Copie a pasta do projeto para `C:\xampp\htdocs\olicarsh`.
2. Inicie o **Apache** no XAMPP Control Panel.
3. Acesse `http://localhost/olicarsh/`.

### Opção 2: servidor embutido do PHP (desenvolvimento)
```powershell
C:\xampp\php\php.exe -S localhost:8080 -t .
```
Acesse `http://localhost:8080`.

> As fontes (Inter e Manrope) vêm do Google Fonts. Sem internet, o site usa as fontes do sistema.

---

## Estrutura

```
olicarsh/
├── index.php                 Página inicial
├── renda-fixa.php            Renda Fixa: visão geral e ?produto=slug (8 produtos)
├── renda-variavel.php        Renda Variável: visão geral e ?categoria=slug (5 categorias)
├── criptomoedas.php          Seções seguintes (navegáveis; conteúdo na Fase 2)
├── calculadora.php
├── aprenda.php
├── mercado.php
│
├── config/app.php            Nome, slogan e itens de navegação
├── includes/
│   ├── bootstrap.php         Carregado no topo de toda página
│   ├── helpers.php           e() (anti-XSS), asset(), data(), partial()
│   ├── icons.php             Ícones SVG inline + marca do Olicarsh
│   ├── finance.php           IR regressivo e exemplos de renda fixa calculados no servidor
│   ├── components.php        section_head(), risk_meter(), tag(), level_tag()
│   ├── header.php / footer.php
│   └── partials/             Blocos reutilizáveis (content-block.php renderiza conteúdo a partir de dados)
├── pages/                    Templates de cada aba (overview, product, category)
├── data/                     Conteúdo em arrays PHP (vai para o MySQL na Fase 3)
│
└── assets/
    ├── css/
    │   ├── style.css         Tokens de design, reset, tipografia e layout
    │   ├── components.css    Botões, cards, header, footer, formulários, tabelas, cabeçalho de hub
    │   ├── detail.css        Páginas de detalhe: ficha rápida, sumário, seções e blocos de conteúdo
    │   ├── pages/            Estilos exclusivos de cada aba (home, renda-fixa, renda-variavel)
    │   └── responsive.css    Breakpoints globais (1200 · 1120 · 1080 · 960 · 720 · 520)
    ├── js/
    │   ├── main.js           Menu móvel, cabeçalho e animações de entrada
    │   ├── finance.js        Cálculos financeiros e formatação pt-BR (sem DOM)
    │   ├── charts.js         Gráfico de evolução patrimonial em SVG
    │   ├── home.js           Simuladores da página inicial
    │   ├── renda-fixa.js     Filtros do catálogo de renda fixa
    │   └── detail.js         Sumário lateral das páginas de detalhe
    └── img/brand/            Favicon e logo original
```

### Como criar uma nova página
```php
<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = ['id' => 'renda-fixa', 'title' => 'Renda Fixa', 'styles' => ['css/pages/renda-fixa.css']];
require __DIR__ . '/includes/header.php';
?>
<!-- conteúdo -->
<?php require __DIR__ . '/includes/footer.php'; ?>
```
O `id` precisa existir em `config/app.php` para o item do menu ficar destacado.

---

## Identidade visual

| Token | Cor | Uso |
|---|---|---|
| `--c-deep` | `#071C16` | Fundo principal |
| `--c-emerald` | `#19C784` | Destaques, botões, indicadores positivos |
| `--c-mint` | `#8DE4B5` | Verde suave |
| `--c-ice` | `#F2F7F4` | Texto principal |
| `--c-surface` | `#17251F` | Cards e superfícies |
| `--c-muted` | `#8A9A91` | Texto secundário |

Tipografia: **Manrope** em títulos e na marca, **Inter** no texto. Números usam algarismos tabulares (`.num`).

---

## Princípios de dados

- **Nenhuma cotação é inventada.** Enquanto a integração com Banco Central, IBGE, B3 e CoinGecko não existir,
  os indicadores mostram "Integração pendente".
- Toda simulação mostra suas hipóteses. O simulador da página inicial calcula juros compostos **brutos**:
  taxa anual convertida em mensal equivalente `(1+a)^(1/12) − 1` e aportes no fim de cada mês.

---

## Roadmap

- [x] **Fase 1:** identidade visual, estrutura, navegação, componentes e página inicial
- [ ] **Fase 2:** ~~Renda Fixa~~ → ~~Renda Variável~~ (concluídas) → Criptomoedas → Calculadora → Aprenda → Mercado
- [ ] **Fase 3:** MySQL, autenticação, favoritos, histórico, carteira simulada, metas e APIs de mercado

---

## Versão estática (GitHub Pages)

O GitHub Pages não executa PHP. Para gerar a versão em HTML na pasta `docs/`:

```powershell
C:
mpp\php\php.exe tools/build-static.php
```

No GitHub: Settings → Pages → Branch `main`, pasta `/docs`.
