(() => {
  'use strict';
  document.querySelectorAll('.stayora-about-intro, .stayora-home-welcome').forEach((intro) => {
    const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
    // Blend the source leaf poses without the prototype's extra stationary left1 copy.
    let decoration;
    let resizeObserver;
    let resizeFallback;
    const syncLeaves = () => {
      if (!intro) return;
      if (preference.matches) {
        decoration?.remove();
        decoration = null;
        resizeObserver?.disconnect();
        if (resizeFallback) window.removeEventListener('resize', resizeFallback);
        intro.classList.remove('has-leaf-motion');
        return;
      }
      if (decoration) return;
      decoration = document.createElement('div');
      decoration.className = 'stayora-leaves';
      decoration.setAttribute('aria-hidden', 'true');
      const scene = document.createElement('div');
      scene.className = 'stayora-leaves-scene';
      ['right1', 'left1', 'right2', 'left2', 'left3', 'right3'].forEach((name) => {
        const leaf = document.createElement('span');
        leaf.className = `stayora-leaf stayora-leaf--${name.startsWith('left') ? 'left' : 'right'} stayora-leaf--${name}`;
        scene.append(leaf);
      });
      decoration.append(scene);
      intro.prepend(decoration);
      // Fit the original 1440px About artboard, whose blush instance is 1441px wide.
      const resize = () => decoration?.style.setProperty('--stayora-leaf-scale', String(intro.clientWidth / 1440));
      resize();
      if ('ResizeObserver' in window) {
        resizeObserver = new ResizeObserver(resize);
        resizeObserver.observe(intro);
      } else {
        resizeFallback = resize;
        window.addEventListener('resize', resizeFallback, { passive: true });
      }
      intro.classList.add('has-leaf-motion');
      syncVisibility();
    };
    const syncVisibility = () => decoration?.classList.toggle('is-paused', document.hidden);
    syncLeaves();
    preference.addEventListener('change', syncLeaves);
    document.addEventListener('visibilitychange', syncVisibility);
  });
})();
