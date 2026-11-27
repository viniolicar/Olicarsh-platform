<?php
/**
 * Cálculos financeiros no servidor (usados em conteúdos com exemplos numéricos).
 * A mesma lógica existe em assets/js/finance.js para as ferramentas interativas.
 */

declare(strict_types=1);

/** Alíquota de IR pela tabela regressiva, conforme o número de dias corridos. */
function ir_rate_for_days(int $days, array $table): float
{
    foreach ($table as $row) {
        if ($row['max_days'] === null || $days <= $row['max_days']) {
            return (float) $row['rate'];
        }
    }
    return (float) end($table)['rate'];
}

/**
 * Resolve um exemplo prático de renda fixa (aplicação única, sem aportes).
 * Taxa anual efetiva composta pelo período: bruto = P × ((1 + taxa)^(dias/365) − 1).
 * Se 'rate_parts' existir (IPCA + taxa real), a taxa nominal é (1 + ipca) × (1 + real) − 1.
 */
function fixed_income_example(array $ex, array $irTable): array
{
    $rate = isset($ex['rate_parts'])
        ? (1 + $ex['rate_parts']['ipca']) * (1 + $ex['rate_parts']['real']) - 1
        : (float) $ex['rate'];

    $principal = (float) $ex['principal'];
    $years     = $ex['days'] / 365;
    $gross     = $principal * ((1 + $rate) ** $years - 1);
    $irRate    = $ex['tax'] === 'isento' ? 0.0 : ir_rate_for_days((int) $ex['days'], $irTable);
    $ir        = $gross * $irRate;
    $net       = $gross - $ir;

    return [
        'principal' => $principal,
        'rate'      => $rate,
        'days'      => (int) $ex['days'],
        'years'     => $years,
        'gross'     => $gross,
        'ir_rate'   => $irRate,
        'ir'        => $ir,
        'net'       => $net,
        'final'     => $principal + $net,
    ];
}

/** Moeda no padrão brasileiro: R$ 1.234,56 */
function brl(float $value): string
{
    return 'R$ ' . number_br($value, 2);
}

/** Percentual no padrão brasileiro: 17,5% */
function pct(float $value, int $decimals = 1): string
{
    $formatted = number_br($value * 100, $decimals);
    // remove zeros finais da parte decimal (15,0% → 15%; 9,20% → 9,2%)
    if (str_contains($formatted, ',')) {
        $formatted = rtrim(rtrim($formatted, '0'), ',');
    }
    return $formatted . '%';
}

/** Prazo em dias para texto amigável. */
function days_label(int $days): string
{
    if ($days % 365 === 0) {
        $y = intdiv($days, 365);
        return $y . ($y === 1 ? ' ano' : ' anos');
    }
    return $days . ' dias';
}
