document.addEventListener('click', function (event) {
	const clickedBackdrop = event.target.classList.contains('goverlay') ||
		event.target.classList.contains('ginner-container');

	if (!clickedBackdrop) {
		return;
	}

	const closeButton = document.querySelector('.glightbox-container .gclose');
	if (closeButton) {
		closeButton.click();
	}
}, true);
