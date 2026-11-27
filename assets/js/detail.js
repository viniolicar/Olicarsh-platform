/**
 * OLICARSH — Páginas de detalhe
 *  - Destaca no sumário lateral a seção que está sendo lida
 */
(function () {
  'use strict';

  /* ---------- Sumário da página de produto ---------- */
  const toc = document.querySelector('[data-toc]');
  if (toc && 'IntersectionObserver' in window) {
    const links = new Map([...toc.querySelectorAll('a')].map((a) => [a.getAttribute('href').slice(1), a]));
    const visible = new Set();

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => (entry.isIntersecting ? visible.add(entry.target.id) : visible.delete(entry.target.id)));
        // Ativa a primeira seção visível na ordem do documento
        const current = [...links.keys()].find((id) => visible.has(id));
        if (current) links.forEach((a, id) => a.classList.toggle('is-active', id === current));
      },
      { rootMargin: '-80px 0px -55% 0px' }
    );

    document.querySelectorAll('[data-section]').forEach((section) => observer.observe(section));
  }
})();
