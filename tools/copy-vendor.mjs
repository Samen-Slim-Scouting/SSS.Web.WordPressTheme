/**
 * Copies self-hosted third-party files from node_modules into a theme's
 * assets/build/ folder: the Poppins and Roboto Slab fonts (OFL) and Font
 * Awesome Free 5 (CSS: MIT, fonts: OFL) and Leaflet (BSD-2-Clause). Only the
 * files the theme uses.
 *
 * Usage: node tools/copy-vendor.mjs <theme-folder>
 */
import { copyFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const modules = join( root, 'node_modules' );
const theme = resolve( process.argv[ 2 ] || '.' );
const build = join( theme, 'assets', 'build' );

const fonts = [
	...[ '200', '300', '400', '700' ].map(
		( w ) => `@fontsource/poppins/files/poppins-latin-${ w }-normal.woff2`
	),
	'@fontsource/poppins/files/poppins-latin-600-italic.woff2',
	...[ '200', '300', '400', '600', '700' ].map(
		( w ) =>
			`@fontsource/roboto-slab/files/roboto-slab-latin-${ w }-normal.woff2`
	),
];

mkdirSync( join( build, 'fonts' ), { recursive: true } );
for ( const file of fonts ) {
	copyFileSync( join( modules, file ), join( build, 'fonts', file.split( '/' ).pop() ) );
}
for ( const file of [ '@fontsource/poppins/LICENSE', '@fontsource/roboto-slab/LICENSE' ] ) {
	const name = file.split( '/' )[ 1 ];
	copyFileSync( join( modules, file ), join( build, 'fonts', `LICENSE-${ name }.txt` ) );
}

// Font Awesome: core, solid and brands in one file, woff2 only.
const fa = join( modules, '@fortawesome', 'fontawesome-free' );
mkdirSync( join( build, 'fontawesome', 'css' ), { recursive: true } );
mkdirSync( join( build, 'fontawesome', 'webfonts' ), { recursive: true } );
const css = [ 'fontawesome', 'solid', 'brands' ]
	.map( ( name ) => readFileSync( join( fa, 'css', `${ name }.min.css` ), 'utf8' ) )
	.join( '\n' )
	// Only woff2 is shipped; drop the eot, ttf, woff and svg fallbacks.
	.replace(
		/src:url\(\.\.\/webfonts\/([a-z0-9-]+)\.eot\);src:[^;}]+/g,
		'src:url(../webfonts/$1.woff2) format("woff2")'
	);
writeFileSync( join( build, 'fontawesome', 'css', 'fontawesome.css' ), css );
for ( const name of [ 'fa-solid-900.woff2', 'fa-brands-400.woff2' ] ) {
	copyFileSync( join( fa, 'webfonts', name ), join( build, 'fontawesome', 'webfonts', name ) );
}
copyFileSync( join( fa, 'LICENSE.txt' ), join( build, 'fontawesome', 'LICENSE.txt' ) );

// Leaflet for the map block: script, styles and licence. The theme uses its
// own marker image, so Leaflet's images are not copied.
const leaflet = join( modules, 'leaflet' );
mkdirSync( join( build, 'leaflet' ), { recursive: true } );
for ( const name of [ 'leaflet.js', 'leaflet.css' ] ) {
	copyFileSync( join( leaflet, 'dist', name ), join( build, 'leaflet', name ) );
}
copyFileSync( join( leaflet, 'LICENSE' ), join( build, 'leaflet', 'LICENSE.txt' ) );

console.log( `Vendor files copied to ${ build }` );
