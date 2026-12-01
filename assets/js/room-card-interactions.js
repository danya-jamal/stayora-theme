(() => {
	'use strict';

	const cards = Array.from(document.querySelectorAll('.stayora-home-room-card'));
	const touchMode = window.matchMedia('(hover: none), (pointer: coarse)');

	if (!cards.length) {
		return;
	}

	const setExpanded = (card, expanded) => {
		card.classList.toggle('is-revealed', expanded);
		card.setAttribute('aria-expanded', expanded ? 'true' : 'false');
	};

	const closeOtherCards = (current) => {
		cards.forEach((card) => {
			if (card !== current) {
				setExpanded(card, false);
			}
		});
	};

	cards.forEach((card) => {
		card.querySelectorAll('.stayora-room-card-feature p, .stayora-home-room-card-copy > p').forEach((text) => {
			const fullText = text.textContent.trim();
			if (fullText) text.title = fullText;
		});

		const details = card.querySelector('.stayora-home-room-card-details');
		if (details) {
			const measureReveal = () => {
				const gap = parseFloat(getComputedStyle(details).marginTop) || 0;
				card.style.setProperty('--stayora-room-reveal-distance', `${details.offsetHeight + gap}px`);
			};
			new ResizeObserver(measureReveal).observe(details);
			measureReveal();
		}
		card.tabIndex = 0;
		card.setAttribute('aria-expanded', 'false');

		card.addEventListener('click', (event) => {
			if (!touchMode.matches || event.target.closest('a, button')) {
				return;
			}

			const expanded = !card.classList.contains('is-revealed');
			closeOtherCards(card);
			setExpanded(card, expanded);
		});

		card.addEventListener('keydown', (event) => {
			if (event.target !== card) return;
			if ('Escape' === event.key) {
				setExpanded(card, false);
				return;
			}

			if ('Enter' !== event.key && ' ' !== event.key) {
				return;
			}

			event.preventDefault();
			const expanded = !card.classList.contains('is-revealed');
			closeOtherCards(card);
			setExpanded(card, expanded);
		});
	});

	document.addEventListener('click', (event) => {
		if (touchMode.matches && !event.target.closest('.stayora-home-room-card')) {
			cards.forEach((card) => setExpanded(card, false));
		}
	});

	touchMode.addEventListener('change', () => {
		cards.forEach((card) => setExpanded(card, false));
	});
})();
