/**
 * OLICARSH — Gráfico de evolução patrimonial em SVG (sem dependências).
 * Desenha duas áreas: total investido e patrimônio, com eixo, grade e tooltip.
 *
 * Uso:
 *   const chart = Olicarsh.charts.growth(element, { compact: false });
 *   chart.update(series); // series = [{ month, invested, balance }, ...]
 */
(function (global) {
  'use strict';

  const Olicarsh = (global.Olicarsh = global.Olicarsh || {});
  const NS = 'http://www.w3.org/2000/svg';
  let uid = 0;

  function el(name, attrs) {
    const node = document.createElementNS(NS, name);
    for (const key in attrs) node.setAttribute(key, attrs[key]);
    return node;
  }

  /** Arredonda o máximo do eixo para um valor "bonito" divisível em `ticks` partes. */
  function niceScale(max, ticks) {
    if (max <= 0) return { max: ticks, step: 1 };
    const rough = max / ticks;
    const pow = Math.pow(10, Math.floor(Math.log10(rough)));
    const frac = rough / pow;
    const nice = frac <= 1 ? 1 : frac <= 2 ? 2 : frac <= 2.5 ? 2.5 : frac <= 5 ? 5 : 10;
    const step = nice * pow;
    return { max: step * ticks, step };
  }

  function growth(container, options = {}) {
    const opts = Object.assign({ compact: false, height: 260, ticks: 4 }, options);
    const fmt = Olicarsh.format;
    const id = 'g' + ++uid;
    let series = [];

    container.classList.add('chart');
    const tooltip = document.createElement('div');
    tooltip.className = 'chart__tooltip';
    tooltip.setAttribute('aria-hidden', 'true');

    function render() {
      container.querySelectorAll('svg').forEach((n) => n.remove());
      if (series.length < 2) return;

      const W = Math.max(container.clientWidth, 260);
      const H = opts.height;
      const pad = opts.compact
        ? { t: 8, r: 4, b: 22, l: 4 }
        : { t: 12, r: 8, b: 28, l: 64 };
      const iw = W - pad.l - pad.r;
      const ih = H - pad.t - pad.b;
      const n = series.length - 1;
      const scale = niceScale(Math.max(...series.map((p) => p.balance)), opts.ticks);

      const x = (i) => pad.l + (i / n) * iw;
      const y = (v) => pad.t + (1 - v / scale.max) * ih;

      const svg = el('svg', {
        viewBox: `0 0 ${W} ${H}`,
        role: 'img',
        'aria-label': 'Gráfico da evolução do patrimônio ao longo do tempo',
      });

      const defs = el('defs', {});
      const grad = el('linearGradient', { id: id + 'fill', x1: 0, y1: 0, x2: 0, y2: 1 });
      grad.append(el('stop', { offset: '0', 'stop-color': '#19C784', 'stop-opacity': '0.28' }));
      grad.append(el('stop', { offset: '1', 'stop-color': '#19C784', 'stop-opacity': '0' }));
      defs.append(grad);
      svg.append(defs);

      // Grade horizontal + rótulos do eixo Y
      for (let t = 0; t <= opts.ticks; t++) {
        const v = scale.step * t;
        const gy = y(v);
        svg.append(el('line', { x1: pad.l, x2: W - pad.r, y1: gy, y2: gy, class: 'chart__grid' }));
        if (!opts.compact) {
          const label = el('text', { x: pad.l - 10, y: gy + 4, 'text-anchor': 'end', class: 'chart__label' });
          label.textContent = fmt.brlCompact(v);
          svg.append(label);
        }
      }

      // Rótulos do eixo X (anos)
      const totalYears = n / 12;
      const yearStep = Math.max(1, Math.ceil(totalYears / (W < 480 ? 4 : 6)));
      for (let yr = 0; yr <= totalYears; yr += yearStep) {
        const label = el('text', { x: x(yr * 12), y: H - 6, 'text-anchor': yr === 0 ? 'start' : 'middle', class: 'chart__label' });
        label.textContent = yr === 0 ? 'Hoje' : yr + (yr === 1 ? ' ano' : ' anos');
        svg.append(label);
      }

      const line = (key) => series.map((p, i) => `${i ? 'L' : 'M'}${x(i).toFixed(1)},${y(p[key]).toFixed(1)}`).join('');
      const area = (key) => `${line(key)}L${x(n).toFixed(1)},${y(0)}L${x(0).toFixed(1)},${y(0)}Z`;

      svg.append(el('path', { d: area('balance'), fill: `url(#${id}fill)` }));
      svg.append(el('path', { d: area('invested'), class: 'chart__area-invested' }));
      svg.append(el('path', { d: line('invested'), class: 'chart__line-invested' }));
      svg.append(el('path', { d: line('balance'), class: 'chart__line-balance' }));

      // Interação
      const cursor = el('line', { y1: pad.t, y2: pad.t + ih, class: 'chart__cursor' });
      const dotB = el('circle', { r: 4.5, class: 'chart__dot' });
      const dotI = el('circle', { r: 3.5, class: 'chart__dot chart__dot--invested' });
      const hover = el('g', { class: 'chart__hover' });
      hover.append(cursor, dotI, dotB);
      svg.append(hover);

      const hit = el('rect', { x: pad.l, y: pad.t, width: iw, height: ih, fill: 'transparent' });
      svg.append(hit);

      function show(clientX) {
        const rect = svg.getBoundingClientRect();
        const px = ((clientX - rect.left) / rect.width) * W;
        const i = Math.round(Math.min(Math.max((px - pad.l) / iw, 0), 1) * n);
        const p = series[i];
        const cx = x(i);
        cursor.setAttribute('x1', cx);
        cursor.setAttribute('x2', cx);
        dotB.setAttribute('cx', cx);
        dotB.setAttribute('cy', y(p.balance));
        dotI.setAttribute('cx', cx);
        dotI.setAttribute('cy', y(p.invested));
        hover.classList.add('is-active');

        tooltip.innerHTML =
          `<span class="chart__tooltip-title">${i === 0 ? 'Início' : fmt.duration(p.month)}</span>` +
          `<span class="chart__tooltip-row"><i class="sw sw--balance"></i>Patrimônio <b>${fmt.brl(p.balance)}</b></span>` +
          `<span class="chart__tooltip-row"><i class="sw sw--invested"></i>Investido <b>${fmt.brl(p.invested)}</b></span>`;
        tooltip.classList.add('is-visible');
        const left = (cx / W) * rect.width;
        const tw = tooltip.offsetWidth;
        tooltip.style.left = Math.min(Math.max(left - tw / 2, 0), rect.width - tw) + 'px';
      }

      function hide() {
        hover.classList.remove('is-active');
        tooltip.classList.remove('is-visible');
      }

      hit.addEventListener('pointermove', (e) => show(e.clientX));
      hit.addEventListener('pointerdown', (e) => show(e.clientX));
      hit.addEventListener('pointerleave', hide);

      container.prepend(svg);
      if (!tooltip.isConnected) container.append(tooltip);
    }

    if ('ResizeObserver' in global) {
      let lastWidth = 0;
      new ResizeObserver(() => {
        if (container.clientWidth !== lastWidth) {
          lastWidth = container.clientWidth;
          render();
        }
      }).observe(container);
    } else {
      global.addEventListener('resize', render);
    }

    return {
      update(newSeries) {
        series = newSeries;
        render();
      },
    };
  }

  Olicarsh.charts = { growth };
})(window);
