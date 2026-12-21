/**
 * Front-page slider and video, without dependencies.
 *
 * Slider: same behaviour as the bxSlider settings of scoutingnl 2020 —
 * horizontal, one slide at a time, endless, no arrows or pager, moves on
 * its own when there is more than one slide (pause 5000 ms, move 1500 ms).
 * New: a pause button (visible on keyboard focus), pausing while the
 * pointer or focus is on the slider, and no movement at all when the
 * visitor prefers reduced motion.
 */

const PAUSE = 5000;
const SPEED = 1500;
const reducedMotion = window.matchMedia(
	'(prefers-reduced-motion: reduce)'
).matches;

function setupPauseButton( button, onToggle ) {
	if ( ! button ) {
		return;
	}
	const labels = {
		pause: button.textContent,
		play: button.dataset.playLabel || button.textContent,
	};
	button.addEventListener( 'click', () => {
		const paused = button.getAttribute( 'aria-pressed' ) !== 'true';
		button.setAttribute( 'aria-pressed', String( paused ) );
		button.textContent = paused ? labels.play : labels.pause;
		onToggle( paused );
	} );
}

function initSlider( container ) {
	const list = container.querySelector( '#slider' );
	const slides = list ? list.children : [];
	const count = slides.length;

	if ( count < 2 ) {
		return;
	}

	if ( reducedMotion ) {
		const button = container.querySelector( '.sss-pause' );
		if ( button ) {
			button.hidden = true;
		}
		return;
	}

	// A copy of the first slide at the end makes the loop seamless.
	const clone = slides[ 0 ].cloneNode( true );
	clone.setAttribute( 'aria-hidden', 'true' );
	list.appendChild( clone );

	let index = 0;
	let timer = null;
	let stoppedByUser = false;
	let hovered = false;

	const show = ( animate ) => {
		list.style.transition = animate
			? `transform ${ SPEED }ms ease-in-out`
			: 'none';
		list.style.transform = `translateX(-${ index * 100 }%)`;
	};

	const schedule = () => {
		clearTimeout( timer );
		if ( ! stoppedByUser && ! hovered ) {
			timer = setTimeout( () => {
				index += 1;
				show( true );
			}, PAUSE );
		}
	};

	list.addEventListener( 'transitionend', () => {
		if ( index >= count ) {
			index = 0;
			show( false );
		}
		schedule();
	} );

	const hold = ( value ) => {
		hovered = value;
		schedule();
	};
	container.addEventListener( 'mouseenter', () => hold( true ) );
	container.addEventListener( 'mouseleave', () => hold( false ) );
	container.addEventListener( 'focusin', () => hold( true ) );
	container.addEventListener( 'focusout', () => hold( false ) );

	setupPauseButton( container.querySelector( '.sss-pause' ), ( paused ) => {
		stoppedByUser = paused;
		schedule();
	} );

	schedule();
}

function initVideo( container ) {
	const video = container.querySelector( 'video' );
	if ( ! video ) {
		return;
	}
	const button = container.querySelector( '.sss-pause' );
	setupPauseButton( button, ( paused ) => {
		if ( paused ) {
			video.pause();
		} else {
			video.play();
		}
	} );
	if ( reducedMotion ) {
		video.removeAttribute( 'autoplay' );
		video.pause();
		if ( button ) {
			button.setAttribute( 'aria-pressed', 'true' );
			button.textContent = button.dataset.playLabel || button.textContent;
		}
	}
}

const sliderContainer = document.getElementById( 'container-slider' );
if ( sliderContainer ) {
	initSlider( sliderContainer );
}

const videoContainer = document.getElementById( 'container-video' );
if ( videoContainer ) {
	initVideo( videoContainer );
}
