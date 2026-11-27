<?php
/**
 * Funções utilitárias globais.
 */

declare(strict_types=1);

/** Escapa texto para saída HTML segura (proteção contra XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * URL de um arquivo em /assets com versão baseada na data de modificação,
 * para que o navegador baixe a versão nova sempre que o arquivo mudar.
 */
function asset(string $path): string
{
    $file = ROOT_PATH . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return 'assets/' . ltrim($path, '/') . '?v=' . $version;
}

/** Carrega um arquivo de dados de /data (arrays PHP que serão migrados para o MySQL na Fase 3). */
function data(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = ROOT_PATH . '/data/' . basename($name) . '.php';
        $cache[$name] = is_file($file) ? require $file : [];
    }
    return $cache[$name];
}

/** Renderiza um partial de /includes/partials passando variáveis locais. */
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require ROOT_PATH . '/includes/partials/' . basename($name) . '.php';
}

/** Formata número no padrão brasileiro. */
function number_br(float $value, int $decimals = 2): string
{
    return number_format($value, $decimals, ',', '.');
}
