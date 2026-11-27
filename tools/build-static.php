<?php
/**
 * Gera a versão estática (HTML) do site na pasta /docs, para o GitHub Pages.
 * Uso: C:\xampp\php\php.exe tools/build-static.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);

// Modo filho: renderiza uma única página e imprime o HTML.
if (isset($argv[1]) && $argv[1] === '--render') {
    parse_str($argv[3] ?? '', $_GET);
    chdir($root);
    require $root . '/' . $argv[2];
    exit;
}

$out = $root . '/docs';

// Lista de páginas: [arquivo, query, saída]
$pages = [];
foreach (['index', 'renda-fixa', 'renda-variavel', 'criptomoedas', 'calculadora', 'aprenda', 'mercado'] as $p) {
    $pages[] = ["$p.php", '', "$p.html"];
}
foreach (array_keys((require $root . '/data/renda-fixa.php')['products']) as $s) {
    $pages[] = ['renda-fixa.php', "produto=$s", "renda-fixa-$s.html"];
}
foreach (array_keys((require $root . '/data/renda-variavel.php')['categories']) as $s) {
    $pages[] = ['renda-variavel.php', "categoria=$s", "renda-variavel-$s.html"];
}

// Converte links .php em .html
function rewrite_links(string $html): string
{
    return preg_replace_callback('/href="([^"#?]+)\.php(\?[^"#]*)?(#[^"]*)?"/', function ($m) {
        $name = $m[1];
        if (!empty($m[2]) && preg_match('/^\?(?:produto|categoria)=([a-z0-9-]+)$/', $m[2], $q)) {
            $name .= '-' . $q[1];
        }
        return 'href="' . $name . '.html' . ($m[3] ?? '') . '"';
    }, $html);
}

// Copia uma pasta recursivamente
function copy_dir(string $from, string $to): void
{
    @mkdir($to, 0777, true);
    foreach (scandir($from) as $item) {
        if ($item === '.' || $item === '..') continue;
        $src = "$from/$item";
        is_dir($src) ? copy_dir($src, "$to/$item") : copy($src, "$to/$item");
    }
}

// Limpa e recria /docs
if (is_dir($out)) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname()); }
}
copy_dir($root . '/assets', $out . '/assets');
file_put_contents($out . '/.nojekyll', '');

foreach ($pages as [$file, $query, $target]) {
    $cmd  = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --render ' . escapeshellarg($file) . ' ' . escapeshellarg($query);
    $html = shell_exec($cmd);
    if (!$html || stripos($html, '</html>') === false) {
        fwrite(STDERR, "ERRO ao gerar $target\n");
        exit(1);
    }
    file_put_contents("$out/$target", rewrite_links($html));
    echo "ok  $target\n";
}

echo "\nPronto: " . count($pages) . " páginas em /docs\n";
