(() => {
	'use strict';
	if (typeof Swiper === 'undefined') return;
	const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

	document.querySelectorAll('.stayora-event-gallery.swiper').forEach((gallery) => {
		const isArchive = gallery.classList.contains('stayora-event-programme-gallery');
		const swiper = new Swiper(gallery, {
			loop: !isArchive,
			speed: motionPreference.matches ? 0 : 300,
			autoplay: isArchive || motionPreference.matches ? false : { delay: 5000, pauseOnMouseEnter: true, disableOnInteraction: false },
			pagination: {
				el: gallery.querySelector('.swiper-pagination'),
				clickable: true,
				bulletElement: 'button',
				renderBullet: (index, className) => {
					const button = document.createElement('button');
					button.type = 'button';
					button.className = className;
					button.setAttribute('aria-label', (gallery.dataset.imageLabel || 'Show image %d').replace('%d', String(index + 1)));
					return button.outerHTML;
				},
			},
			a11y: { enabled: true },
		});
		if (!isArchive) return;
		const updateSlides = () => {
			swiper.slides.forEach((slide, index) => {
				const inactive = index !== swiper.activeIndex;
				slide.setAttribute('aria-hidden', String(inactive));
				slide.inert = inactive;
			});
		};
		gallery.addEventListener('keydown', (event) => {
			if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
			event.preventDefault();
			const next = (event.key === 'ArrowRight') !== Boolean(swiper.rtlTranslate);
			if (next) swiper.slideNext();
			else swiper.slidePrev();
		});
		swiper.on('slideChange', updateSlides);
		updateSlides();
		motionPreference.addEventListener('change', () => {
			swiper.params.speed = motionPreference.matches ? 0 : 300;
		});
	});
})();
