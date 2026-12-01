(() => {
 'use strict';
 document.querySelectorAll('.stayora-room-gallery').forEach(gallery => {
  const track = gallery.querySelector('.stayora-room-gallery-track');
  const photos = Array.from(track.children);
  const nav = gallery.querySelector('.stayora-room-gallery-dots');
  if (!nav) return;
  const dots = Array.from(nav.children);
  nav.hidden = false;
  // Clamp destinations so the final dot remains reachable with several photos visible.
  const destination = index => Math.min(photos[index].offsetLeft - photos[0].offsetLeft, track.scrollWidth - track.clientWidth);
  let selected = 0;
  const mark = index => {
   selected = index;
   dots.forEach((dot, i) => dot.setAttribute('aria-current', String(index === i)));
  };
  const update = () => {
   if (Math.abs(destination(selected) - track.scrollLeft) < 2) return;
   const index = photos.reduce((best, photo, i) => Math.abs(destination(i) - track.scrollLeft) < Math.abs(destination(best) - track.scrollLeft) ? i : best, 0);
   mark(index);
  };
  const show = index => {
   mark(index);
   track.scrollTo({left:destination(index), behavior:matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
  };
  dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
  gallery.addEventListener('keydown', event => {
   if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
   event.preventDefault();
   const index = event.key === 'Home' ? 0 : event.key === 'End' ? photos.length - 1 : (selected + (event.key === 'ArrowRight' ? 1 : -1) + photos.length) % photos.length;
   show(index);
   if (nav.contains(document.activeElement)) dots[index].focus();
  });
  // Synchronize after scrolling settles; intermediate smooth-scroll frames must not reset selection.
  let scrollTimer;
  track.addEventListener('scroll', () => { clearTimeout(scrollTimer); scrollTimer = setTimeout(update, 120); }, {passive:true});
  new ResizeObserver(() => { nav.hidden = track.scrollWidth <= track.clientWidth; update(); }).observe(track);
  mark(0);
 });
})();
