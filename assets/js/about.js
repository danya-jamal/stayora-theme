(() => {
  const page = document.querySelector('.stayora-about-page');
  if (!page) return;
  const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (preference.matches || !('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      if (!isIntersecting) return;
      target.classList.add('is-visible');
      observer.unobserve(target);
    });
  }, { threshold: 0.08 });
  page.querySelectorAll('.stayora-about-intro-layout > :nth-child(2)').forEach((element) => {
    element.classList.add('stayora-reveal');
    observer.observe(element);
  });
  // Observe the section's stable layout, rather than the translated photos.
  const intro = page.querySelector('.stayora-about-intro');
  const photos = intro?.querySelectorAll('.stayora-about-intro-left, .stayora-about-intro-right');
  const photoObserver = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting, intersectionRatio }) => {
      if (!isIntersecting || intersectionRatio < 0.25) return;
      target.classList.add('is-photo-visible');
      photoObserver.unobserve(target);
    });
  }, { threshold: 0.25 });
  if (intro && photos.length === 2) {
    intro.classList.add('has-photo-entrance');
    photoObserver.observe(intro);
  }
  const story = page.querySelector('.stayora-about-story');
  const storyObserver = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting, intersectionRatio }) => {
      if (!isIntersecting || intersectionRatio < 0.25) return;
      target.classList.add('is-story-visible');
      storyObserver.unobserve(target);
    });
  }, { threshold: 0.25 });
  if (story) {
    story.classList.add('has-story-entrance');
    storyObserver.observe(story);
  }
  const valueRows = page.querySelectorAll('.stayora-about-value-row');
  const valueObserver = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting, intersectionRatio }) => {
      if (!isIntersecting || intersectionRatio < 0.25) return;
      target.classList.add('is-value-visible');
      valueObserver.unobserve(target);
    });
  }, { threshold: 0.25 });
  valueRows.forEach((row) => {
    row.classList.add('has-value-entrance');
    // Observe the unmasked image column so mobile rows wait for the image itself.
    const column = row.querySelector('figure')?.parentElement;
    if (column) {
      column.classList.add('stayora-value-image');
      valueObserver.observe(column);
    }
  });
  preference.addEventListener('change', () => {
    if (!preference.matches) return;
    observer.disconnect();
    photoObserver.disconnect();
    storyObserver.disconnect();
    valueObserver.disconnect();
    page.querySelectorAll('.stayora-value-image').forEach((image) => image.classList.add('is-value-visible'));
    story?.classList.add('is-story-visible');
    intro?.classList.add('is-photo-visible');
    page.querySelectorAll('.stayora-reveal').forEach((element) => element.classList.add('is-visible'));
  });
})();
