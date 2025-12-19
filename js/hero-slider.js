document.addEventListener('DOMContentLoaded', function () {
	const heroRoot = document.querySelector('[data-hero-root]');
	const slides = document.querySelectorAll('[data-hero-slide]');
	const prevBtn = document.querySelector('[data-hero-prev]');
	const nextBtn = document.querySelector('[data-hero-next]');

	if (!slides.length || !prevBtn || !nextBtn) {
		return;
	}

	// Fade in the entire hero on load.
	if (heroRoot) {
		heroRoot.classList.add('transition-opacity', 'duration-1000', 'ease-out');
		// Use rAF to ensure the initial opacity-0 is applied before toggling.
		requestAnimationFrame(() => {
			heroRoot.classList.remove('opacity-0');
			heroRoot.classList.add('opacity-100');
		});
	}

	let current = 0;
	let autoplayTimer = null;
	const AUTOPLAY_DELAY = 3000; // 3 seconds

	const stopVideosInSlide = (slideEl) => {
		const vids = slideEl.querySelectorAll('video');
		vids.forEach((vid) => {
			try {
				vid.pause();
				vid.currentTime = 0;
			} catch (e) {
				// ignore
			}
		});
	};

	const startVideosInSlide = (slideEl) => {
		const vids = slideEl.querySelectorAll('video');
		vids.forEach((vid) => {
			try {
				// Reset to beginning and play the active slide's videos.
				vid.currentTime = 0;
				const playPromise = vid.play();
				if (playPromise && typeof playPromise.catch === 'function') {
					playPromise.catch(() => {
						// Autoplay might be blocked; silently ignore.
					});
				}
			} catch (e) {
				// ignore
			}
		});
	};

	const setActiveSlide = (nextIndex) => {
		const previousIndex = current;

		// Hide previous slide.
		slides[previousIndex].classList.remove('opacity-100');
		slides[previousIndex].classList.add('opacity-0', 'pointer-events-none');

		// Show next slide.
		slides[nextIndex].classList.remove('opacity-0', 'pointer-events-none');
		slides[nextIndex].classList.add('opacity-100');

		// Start/rewind videos on the next slide immediately.
		startVideosInSlide(slides[nextIndex]);

		// After a short delay, pause and rewind the previous slide's videos so the fade
		// doesn't visibly jump.
		setTimeout(() => {
			stopVideosInSlide(slides[previousIndex]);
		}, 1000); // 1 second delay

		current = nextIndex;
	};

	const showSlide = (index) => {
		const total = slides.length;
		const nextIndex = (index + total) % total;
		setActiveSlide(nextIndex);
	};

	const restartAutoplay = () => {
		if (autoplayTimer) {
			clearInterval(autoplayTimer);
		}
		autoplayTimer = setInterval(() => {
			showSlide(current + 1);
		}, AUTOPLAY_DELAY);
	};

	prevBtn.addEventListener('click', function () {
		showSlide(current - 1);
		restartAutoplay();
	});

	nextBtn.addEventListener('click', function () {
		showSlide(current + 1);
		restartAutoplay();
	});

	// Start autoplay on load and ensure the initial slide's video(s) are synced.
	startVideosInSlide(slides[current]);
	restartAutoplay();
});


