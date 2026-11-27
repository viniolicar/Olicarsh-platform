/**
 * OLICARSH — Renda Fixa
 *  - Filtros do catálogo (combinação "E" entre grupos; filtros refletidos na URL)
 *  (o sumário das páginas de produto fica em detail.js)
 */
(function () {
  'use strict';

  /* ---------- Filtros ---------- */
  const filtersEl = document.querySelector('[data-filters]');
  if (filtersEl) {
    const cards = [...document.querySelectorAll('[data-product]')];
    const chips = [...filtersEl.querySelectorAll('[data-filter]')];
    const countEl = document.querySelector('[data-count]');
    const countLabel = document.querySelector('[data-count-label]');
    const emptyEl = document.querySelector('[data-empty]');
    const resetBtns = document.querySelectorAll('[data-filters-reset]');
    const groups = [...new Set(chips.map((c) => c.dataset.filter))];
    const state = Object.fromEntries(groups.map((g) => [g, '']));

    // Estado inicial a partir da URL (?issuer=banco&tax=isento), apenas valores válidos
    const params = new URLSearchParams(location.search);
    groups.forEach((g) => {
      const v = params.get(g);
      if (v && chips.some((c) => c.dataset.filter === g && c.dataset.value === v)) state[g] = v;
    });

    function matches(card) {
      return groups.every((g) => {
        if (!state[g]) return true;
        const values = (card.dataset[g] || '').split(' ');
        return values.includes(state[g]);
      });
    }

    function syncUrl() {
      const url = new URL(location.href);
      groups.forEach((g) => (state[g] ? url.searchParams.set(g, state[g]) : url.searchParams.delete(g)));
      history.replaceState(null, '', url.pathname + url.search + url.hash);
    }

    function render() {
      let visible = 0;
      cards.forEach((card) => {
        const show = matches(card);
        card.hidden = !show;
        if (show) visible++;
      });
      chips.forEach((chip) => {
        const active = state[chip.dataset.filter] === chip.dataset.value;
        chip.classList.toggle('is-active', active);
        chip.setAttribute('aria-pressed', String(active));
      });
      countEl.textContent = visible;
      countLabel.textContent = visible === 1 ? 'produto' : 'produtos';
      emptyEl.hidden = visible > 0;
      const filtered = groups.some((g) => state[g]);
      resetBtns.forEach((btn) => {
        if (!btn.closest('[data-empty]')) btn.hidden = !filtered;
      });
    }

    chips.forEach((chip) =>
      chip.addEventListener('click', () => {
        state[chip.dataset.filter] = chip.dataset.value;
        render();
        syncUrl();
      })
    );

    resetBtns.forEach((btn) =>
      btn.addEventListener('click', () => {
        groups.forEach((g) => (state[g] = ''));
        render();
        syncUrl();
      })
    );

    render();
  }

})();
