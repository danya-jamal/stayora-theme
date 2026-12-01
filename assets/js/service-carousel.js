(() => {
	'use strict';

	const showSlide = (carousel, requestedIndex) => {
		const slides = Array.from(carousel.querySelectorAll('[data-service-slide]'));
		if (!slides.length) {
			return;
		}

		const index = (requestedIndex + slides.length) % slides.length;
		slides.forEach((slide, slideIndex) => {
			const active = slideIndex === index;
			slide.classList.toggle('is-active', active);
			slide.setAttribute('aria-hidden', active ? 'false' : 'true');
			slide.inert = !active;
			const copy = slide.querySelector('.stayora-home-service-copy');
			if (copy) copy.hidden = !active;
		});
	};

	const navigate = (button, direction) => {
		const carousel = button.closest('[data-stayora-service-carousel]');
		if (!carousel) {
			return;
		}

		const slides = Array.from(carousel.querySelectorAll('[data-service-slide]'));
		const current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
		showSlide(carousel, current + direction);
	};

	/* Delegation also handles block markup refreshed after initialization. */
	document.addEventListener('click', (event) => {
		const button = event.target instanceof Element ? event.target.closest('[data-service-previous], [data-service-next]') : null;
		if (!button) {
			return;
		}

		navigate(button, button.matches('[data-service-next]') ? 1 : -1);
	});

	document.querySelectorAll('[data-stayora-service-carousel]').forEach((carousel) => {
		carousel.querySelectorAll('[data-service-slide]').forEach(slide => {
			const active = slide.classList.contains('is-active');
			slide.inert = !active;
			const copy = slide.querySelector('.stayora-home-service-copy');
			if (copy) copy.hidden = !active;
		});
		if (carousel.querySelectorAll('[data-service-slide]').length < 2) {
			carousel.querySelector('.stayora-service-carousel__controls')?.remove();
		}
	});
})();
