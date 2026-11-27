/**
 * OLICARSH — Página inicial
 *  - Prévia ilustrativa de juros compostos no hero
 *  - Simulador de juros compostos em destaque
 * Depende de finance.js e charts.js.
 */
(function () {
  'use strict';

  const { finance, format, charts } = window.Olicarsh;

  /** Preenche elementos [data-out="chave"] dentro de `scope`. */
  function fill(scope, values) {
    for (const key in values) {
      scope.querySelectorAll(`[data-out="${key}"]`).forEach((node) => (node.textContent = values[key]));
    }
  }

  /* ---------- Prévia do hero (parâmetros fixos e declarados no HTML) ---------- */
  const hero = document.querySelector('[data-hero-sim]');
  if (hero) {
    const d = hero.dataset;
    const result = finance.compound({
      initial: +d.initial,
      monthly: +d.monthly,
      annualRate: +d.rate,
      months: +d.years * 12,
    });
    fill(hero.closest('.hero__visual') || hero, {
      balance: format.brl(result.balance),
      invested: format.brl(result.invested),
      interest: format.brl(result.interest),
      share: format.percent(result.interest / result.balance, 0),
    });
    charts.growth(hero.querySelector('[data-chart]'), { compact: true, height: 200, ticks: 3 }).update(result.series);
  }

  /* ---------- Simulador em destaque ---------- */
  const form = document.querySelector('[data-mini-calc]');
  if (!form) return;

  const chart = charts.growth(form.querySelector('[data-chart]'), { height: 260 });
  const resultBox = form.querySelector('[data-results]');
  const yearsInput = form.elements.years;
  const yearsLabel = form.querySelector('[data-out="years"]');

  // Limites de validação para cada campo
  const rules = {
    initial: { min: 0, max: 100000000, message: 'Informe um valor entre R$ 0 e R$ 100 milhões.' },
    monthly: { min: 0, max: 10000000, message: 'Informe um aporte entre R$ 0 e R$ 10 milhões.' },
    rate:    { min: 0, max: 50, message: 'Informe uma taxa entre 0% e 50% ao ano.' },
  };

  function readField(name) {
    const input = form.elements[name];
    const value = format.parse(input.value);
    const rule = rules[name];
    const valid = Number.isFinite(value) && value >= rule.min && value <= rule.max;
    const field = input.closest('.field');
    field.classList.toggle('is-invalid', !valid);
    field.querySelector('.field__error').textContent = valid ? '' : rule.message;
    return valid ? value : null;
  }

  function updateRangeFill() {
    const pct = ((yearsInput.value - yearsInput.min) / (yearsInput.max - yearsInput.min)) * 100;
    yearsInput.style.setProperty('--fill', pct + '%');
    const y = +yearsInput.value;
    yearsLabel.textContent = y + (y === 1 ? ' ano' : ' anos');
  }

  function calculate() {
    updateRangeFill();
    const initial = readField('initial');
    const monthly = readField('monthly');
    const rate = readField('rate');
    const years = +yearsInput.value;

    const hasValues = initial !== null && monthly !== null && rate !== null;
    const hasMoney = hasValues && initial + monthly > 0;
    resultBox.classList.toggle('is-empty', !hasMoney);
    if (!hasMoney) {
      fill(form, { balance: '—', invested: '—', interest: '—', share: '—', monthlyRate: '' });
      chart.update([]);
      return;
    }

    const r = finance.compound({ initial, monthly, annualRate: rate / 100, months: years * 12 });
    fill(form, {
      balance: format.brl(r.balance),
      invested: format.brl(r.invested),
      interest: format.brl(r.interest),
      share: r.balance > 0 ? format.percent(r.interest / r.balance, 1) : '—',
      monthlyRate: format.number(r.monthlyRate * 100, 4) + '% a.m.',
    });
    chart.update(r.series);
  }

  // Formata moeda ao sair do campo, mantendo o valor digitado legível
  form.querySelectorAll('[data-money]').forEach((input) => {
    input.addEventListener('blur', () => {
      const v = format.parse(input.value);
      if (Number.isFinite(v)) input.value = format.number(v, 2);
    });
  });

  form.addEventListener('input', calculate);
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    calculate();
  });
  calculate();
})();
