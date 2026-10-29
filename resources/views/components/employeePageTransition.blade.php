<style>
  @view-transition { navigation: auto; }
  ::view-transition-old(root) { animation: employee-page-out 180ms ease both; }
  ::view-transition-new(root) { animation: employee-page-in 260ms ease both; }
  @keyframes employee-page-out { to { opacity: 0; transform: translateY(-6px); } }
  @keyframes employee-page-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
  [data-employee-insert][aria-busy="true"] { cursor: progress; }
  [data-employee-insert][aria-busy="true"] i { animation: employee-insert-spin 800ms linear infinite; }
  @keyframes employee-insert-spin { to { transform: rotate(360deg); } }
  @media (prefers-reduced-motion: reduce) {
    ::view-transition-old(root), ::view-transition-new(root),
    [data-employee-insert][aria-busy="true"] i { animation: none !important; }
  }
</style>
<script>
  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-employee-insert]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (link.getAttribute('aria-busy') === 'true') { event.preventDefault(); return; }
    link.setAttribute('aria-busy', 'true');
    link.querySelector('i').className = 'fa-solid fa-spinner text-[10px]';
    link.querySelector('[data-insert-label]').textContent = 'Opening…';
  });
  window.addEventListener('pageshow', () => {
    document.querySelectorAll('[data-employee-insert]').forEach((link) => {
      link.removeAttribute('aria-busy');
      link.querySelector('i').className = 'fa-solid fa-plus text-[10px]';
      link.querySelector('[data-insert-label]').textContent = 'Insert';
    });
  });
</script>
