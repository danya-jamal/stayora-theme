(() => {
	'use strict';
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	document.querySelectorAll('.stayora-post-gallery-shell').forEach((gallery) => {
		const images = JSON.parse(gallery.dataset.postGalleryImages || '[]');
		const dialog = gallery.querySelector('.stayora-post-lightbox');
		if (!images.length || !dialog || typeof dialog.showModal !== 'function') return;
		const lightboxDots = Array.from(dialog.querySelectorAll('.stayora-lightbox-dots button'));
		const fullImage = dialog.querySelector('.stayora-post-lightbox-media img');
		const expand = gallery.querySelector('.stayora-single-expand');
		const nativeDots = () => Array.from(gallery.querySelectorAll('.stayora-post-gallery .splide__pagination__page'));
		let current = 0;
		let imageAnimation;

		const updateFullImage = () => {
			fullImage.src = images[current].url;
			fullImage.alt = images[current].alt;
		};
		const select = (index, navigateMain = false) => {
			const previous = current;
			current = (index + images.length) % images.length;
			if (navigateMain) nativeDots()[current]?.click();
			expand.href = images[current].url;
			lightboxDots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
			if (dialog.open && previous !== current) {
				imageAnimation?.cancel();
				updateFullImage();
				if (!reducedMotion.matches) {
					imageAnimation = fullImage.animate([
						{ opacity: 0.5, transform: `translateX(${current > previous ? 20 : -20}px)` },
						{ opacity: 1, transform: 'translateX(0)' },
					], { duration: 280, easing: 'ease-out' });
				}
			}
		};
		// Kadence can initialize Splide lazily after this script has run.
		const observeNativeSlider = () => {
			const active = nativeDots().findIndex((dot) => dot.classList.contains('is-active'));
			if (active >= 0 && active !== current) select(active);
		};
		new MutationObserver(observeNativeSlider).observe(gallery.querySelector('.stayora-post-gallery'), {
			subtree: true, childList: true, attributes: true, attributeFilter: ['class'],
		});
		lightboxDots.forEach((dot, index) => dot.addEventListener('click', () => select(index, true)));
		dialog.addEventListener('keydown', (event) => {
			if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
			event.preventDefault();
			select(event.key === 'Home' ? 0 : event.key === 'End' ? images.length - 1 : current + (event.key === 'ArrowRight' ? 1 : -1), true);
			lightboxDots[current].focus();
		});
		gallery.addEventListener('click', (event) => {
			const link = event.target.closest('.stayora-single-expand, .kb-gallery-item-link');
			if (!link || !gallery.contains(link)) return;
			event.preventDefault();
			if (link.classList.contains('kb-gallery-item-link')) {
				const index = images.findIndex((image) => image.url === link.href);
				if (index >= 0) select(index);
			}
			updateFullImage();
			dialog.showModal();
			document.body.classList.add('stayora-image-open');
		});
		dialog.querySelector('.stayora-post-lightbox-close').addEventListener('click', () => dialog.close());
		dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
		dialog.addEventListener('close', () => {
			imageAnimation?.cancel();
			document.body.classList.remove('stayora-image-open');
			expand.focus({ preventScroll: true });
		});
		select(0);
		observeNativeSlider();
	});
})();
