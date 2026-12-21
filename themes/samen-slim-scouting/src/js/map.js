/**
 * Map block on the front end: turns every .gb-map into a Leaflet map with
 * the OpenStreetMap tiles and a red pin, as the original Google map
 * (no scroll wheel zoom, no zoom buttons). A map loads when it comes into
 * view, so the tiles are only fetched when needed.
 */
/* global L */
( function () {
	const settings = window.sssMap || {};
	const reduceMotion =
		window.matchMedia &&
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function init( element ) {
		const lat = parseFloat( element.dataset.lat );
		const lng = parseFloat( element.dataset.lng );

		if (
			typeof L === 'undefined' ||
			! Number.isFinite( lat ) ||
			! Number.isFinite( lng )
		) {
			return;
		}

		const zoom = parseInt( element.dataset.zoom, 10 );
		const map = L.map( element, {
			scrollWheelZoom: false,
			zoomControl: false,
			zoomAnimation: ! reduceMotion,
			fadeAnimation: ! reduceMotion,
			markerZoomAnimation: ! reduceMotion,
		} ).setView( [ lat, lng ], Number.isFinite( zoom ) ? zoom : 14 );

		map.attributionControl.setPrefix(
			'<a href="https://leafletjs.com">Leaflet</a>'
		);
		L.tileLayer( settings.tileUrl, {
			attribution: settings.attribution,
			maxZoom: 19,
		} ).addTo( map );
		L.marker( [ lat, lng ], {
			icon: L.icon( {
				iconUrl: settings.pin,
				iconSize: [ 27, 43 ],
				iconAnchor: [ 13.5, 43 ],
			} ),
			keyboard: false,
			alt: '',
		} ).addTo( map );
	}

	const maps = document.querySelectorAll( '.gb-map' );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		maps.forEach( init );
		return;
	}

	const observer = new window.IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					init( entry.target );
				}
			} );
		},
		{ rootMargin: '200px' }
	);
	maps.forEach( ( element ) => observer.observe( element ) );
} )();
