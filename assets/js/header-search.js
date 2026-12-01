/** Enhance the native form; submission continues to work without JavaScript. */
(() => {
  document.querySelectorAll('.stayora-header-search-toggle').forEach((search) => {
    const input = search.querySelector('input[type="search"]');
    const toggle = search.querySelector('summary');
    if (!input || !toggle) return;
    search.addEventListener('toggle', () => {
      if (search.open) input.focus();
    });
    search.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape' || !search.open) return;
      event.preventDefault();
      search.open = false;
      toggle.focus();
    });
    document.addEventListener('click', (event) => {
      if (!search.contains(event.target)) search.open = false;
    });
    search.addEventListener('focusout', (event) => {
      if (event.relatedTarget && !search.contains(event.relatedTarget)) search.open = false;
    });
  });
})();
