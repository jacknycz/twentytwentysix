const initSections = ( animate, stagger ) => {
	const sections = document.querySelectorAll( '[data-motion-section]' );
	if ( ! sections.length ) {
		return;
	}

	const revealConfig = {
		duration: 0.85,
		easing: [ 0.2, 1, 0.3, 1 ],
	};

	const observer = new IntersectionObserver(
		( entries, observerInstance ) => {
			entries.forEach( ( entry ) => {
				if ( ! entry.isIntersecting ) {
					return;
				}

				const container = entry.target;
				const items = container.querySelectorAll( '[data-motion-item]' );
				const fadeOnly = container.dataset.motionFadeOnly === 'true';
				const sectionDelay = Number( container.dataset.motionDelay || 0 );
				const containerAnimation = fadeOnly
					? { opacity: [ 0, 1 ] }
					: { opacity: [ 0, 1 ], y: [ 36, 0 ] };

				animate(
					container,
					containerAnimation,
					{
						...revealConfig,
						delay: sectionDelay,
					}
				);

				if ( items.length ) {
					const itemDelay = Number( container.dataset.motionStagger ) || 0.08;
					const perItemDelay = ( index ) => sectionDelay + index * itemDelay;

					animate(
						items,
						{ opacity: [ 0, 1 ], y: [ 24, 0 ] },
						{
							duration: 0.75,
							easing: 'ease-out',
							delay: perItemDelay,
						}
					);
				}

				observerInstance.unobserve( container );
			} );
		},
		{ threshold: 0.2 }
	);

	sections.forEach( ( section ) => {
		const fadeOnly = section.dataset.motionFadeOnly === 'true';
		section.style.opacity = '0';

		if ( ! fadeOnly ) {
			section.style.transform = 'translateY(32px)';
			section.style.willChange = 'opacity, transform';
		} else {
			section.style.transform = '';
			section.style.willChange = 'opacity';
		}

		observer.observe( section );
	} );
};

const MOTION_CDN = 'https://cdn.jsdelivr.net/npm/motion@12.23.25/dist/motion.dev.js';

const loadMotionScript = () => new Promise( ( resolve, reject ) => {
	if ( window.Motion ) {
		resolve( window.Motion );
		return;
	}

	const script = document.createElement( 'script' );
	script.src = MOTION_CDN;
	script.async = true;

	script.onload = () => {
		if ( window.Motion ) {
			resolve( window.Motion );
			return;
		}

		reject( new Error( 'Motion global missing after script loaded' ) );
	};

	script.onerror = ( error ) => {
		reject( error );
	};

	document.head.appendChild( script );
} );

const startMotion = () => {
	console.debug( 'front-page-motion: loading Motion.js from CDN' );

	loadMotionScript()
		.then( ( Motion ) => {
			initSections( Motion.animate, Motion.stagger );
		} )
		.catch( ( error ) => {
			console.error( 'front-page-motion: Motion.js failed to load', error );
		} );
};

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', startMotion );
} else {
	startMotion();
}

