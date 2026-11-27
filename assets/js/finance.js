/**
 * OLICARSH — Núcleo de cálculos financeiros e formatação.
 * Funções puras, sem dependência de DOM, reutilizáveis pela página inicial
 * e pela Calculadora completa (Fase 2).
 */
(function (global) {
  'use strict';

  const Olicarsh = (global.Olicarsh = global.Olicarsh || {});

  /* ---------- Cálculos ---------- */
  const finance = {
    /**
     * Converte taxa anual efetiva em taxa mensal equivalente.
     * Ex.: 10% a.a. -> (1,10)^(1/12) - 1 ≈ 0,7974% a.m.
     */
    annualToMonthly(annualRate) {
      return Math.pow(1 + annualRate, 1 / 12) - 1;
    },

    /**
     * Juros compostos com aportes mensais.
     * Hipóteses: capitalização mensal pela taxa equivalente; aporte feito ao FINAL de cada mês;
     * valores brutos (sem IR, IOF ou taxas).
     *
     * @param {object} p
     * @param {number} p.initial     Valor inicial (R$)
     * @param {number} p.monthly     Aporte mensal (R$)
     * @param {number} p.annualRate  Taxa anual efetiva em decimal (0.10 = 10%)
     * @param {number} p.months      Prazo em meses
     * @returns {{series: Array<{month:number, invested:number, balance:number}>, invested:number, balance:number, interest:number, monthlyRate:number}}
     */
    compound({ initial, monthly, annualRate, months }) {
      const i = finance.annualToMonthly(annualRate);
      let balance = initial;
      let invested = initial;
      const series = [{ month: 0, invested, balance }];

      for (let m = 1; m <= months; m++) {
        balance = balance * (1 + i) + monthly;
        invested += monthly;
        series.push({ month: m, invested, balance });
      }

      return { series, invested, balance, interest: balance - invested, monthlyRate: i };
    },
  };

  /* ---------- Formatação (pt-BR) ---------- */
  const brlFormatter = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
  const numFormatter = new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 2 });

  const format = {
    brl: (v) => brlFormatter.format(v),

    /** Moeda compacta para eixos de gráfico: R$ 12 mil, R$ 1,2 mi. */
    brlCompact(v) {
      const abs = Math.abs(v);
      if (abs >= 1e6) return 'R$ ' + numFormatter.format(+(v / 1e6).toFixed(1)) + ' mi';
      if (abs >= 1e3) return 'R$ ' + numFormatter.format(Math.round(v / 1e3)) + ' mil';
      return 'R$ ' + numFormatter.format(Math.round(v));
    },

    number: (v, digits = 2) =>
      new Intl.NumberFormat('pt-BR', { minimumFractionDigits: digits, maximumFractionDigits: digits }).format(v),

    percent: (v, digits = 1) => format.number(v * 100, digits) + '%',

    /** Lê número digitado no padrão brasileiro ("1.234,56") ou internacional ("1234.56"). */
    parse(text) {
      if (typeof text === 'number') return text;
      let s = String(text).replace(/[^\d,.-]/g, '');
      if (s.includes(',')) s = s.replace(/\./g, '').replace(',', '.');
      const n = parseFloat(s);
      return Number.isFinite(n) ? n : NaN;
    },

    /** Prazo em meses para texto: "1 ano e 6 meses". */
    duration(months) {
      const y = Math.floor(months / 12);
      const m = months % 12;
      const parts = [];
      if (y) parts.push(y + (y === 1 ? ' ano' : ' anos'));
      if (m) parts.push(m + (m === 1 ? ' mês' : ' meses'));
      return parts.join(' e ') || '0 meses';
    },
  };

  Olicarsh.finance = finance;
  Olicarsh.format = format;
})(window);
