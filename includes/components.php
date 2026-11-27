<?php
/**
 * Componentes de interface reutilizáveis (funções que retornam HTML).
 * Toda saída de texto passa por e() para evitar XSS.
 */

declare(strict_types=1);

/** Cabeçalho padrão de seção: sobretítulo, título e texto de apoio. */
function section_head(string $eyebrow, string $title, string $lead = '', string $align = 'left'): string
{
    $html  = '<header class="section-head section-head--' . e($align) . '">';
    $html .= '<span class="eyebrow">' . e($eyebrow) . '</span>';
    $html .= '<h2 class="section-title">' . e($title) . '</h2>';
    if ($lead !== '') {
        $html .= '<p class="section-lead">' . e($lead) . '</p>';
    }
    return $html . '</header>';
}

/** Medidor de risco de 1 a 5. */
function risk_meter(int $level): string
{
    static $labels = [1 => 'Muito baixo', 2 => 'Baixo', 3 => 'Médio', 4 => 'Alto', 5 => 'Muito alto'];
    $level = max(1, min(5, $level));

    $bars = '';
    for ($i = 1; $i <= 5; $i++) {
        $bars .= '<span class="risk__bar' . ($i <= $level ? ' is-on' : '') . '"></span>';
    }

    return '<span class="risk risk--' . $level . '" title="Risco: ' . e($labels[$level]) . '">'
        . '<span class="risk__bars" aria-hidden="true">' . $bars . '</span>'
        . '<span class="risk__label">' . e($labels[$level]) . '</span>'
        . '</span>';
}

/** Etiqueta pequena. Variantes: default, accent, muted, warning. */
function tag(string $text, string $variant = 'default'): string
{
    return '<span class="tag tag--' . e($variant) . '">' . e($text) . '</span>';
}

/** Indicador de nível de conteúdo educativo. */
function level_tag(string $level): string
{
    $map = ['Iniciante' => 'accent', 'Intermediário' => 'default', 'Avançado' => 'warning'];
    return tag($level, $map[$level] ?? 'default');
}
