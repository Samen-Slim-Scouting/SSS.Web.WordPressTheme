/**
 * Class check for a theme (brief 7.1, point 5).
 *
 * a. Collects the classes and IDs in the PHP templates and front-end JS and
 *    reports the ones without a CSS rule in the built theme.css, unless they
 *    are on the allowlist below (WordPress, plugin and markup-only names).
 * b. Lists CSS selectors that occur nowhere in the markup (informative).
 * c. Fails when an old (Dutch) name from docs/class-mapping.md is still used
 *    as a class or ID in the markup, JS or CSS.
 *
 * Usage: node tools/check-classes.mjs <theme-folder> [--verbose]
 * Exit code 1 on a failure from a or c.
 */
import { readFileSync, readdirSync, statSync, existsSync } from 'node:fs';
import { dirname, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const theme = resolve( process.argv[ 2 ] || '.' );
const verbose = process.argv.includes( '--verbose' );

// Names in the markup that need no CSS rule of their own: WordPress and
// plugin classes, and theme names that had no CSS in the original either.
const markupOnly = new Set( [
	// Theme names without own CSS (same as the original theme).
	'gb-standard', 'item', 'item-content', 'page', 'post', 'home', 'not-found',
	'search-results-page', 'odd', 'even', 'pages', 'notify', 'extra', 'menu-label',
	'nav-item', 'nav-link', 'no-bg', 'container-page', 'container-post',
	'container-archive', 'container-search-form', 'social-media', 'item-search-result',
	's', 'previous', 'next', 'page-number', 'widget', 'sidebar', 'footer',
	'theme-credit', 'site-title', 'grid', 'main', 'copyright', 'frm-search-button',
	'slide', 'breadcrumb_last', 'has-banner',
	// Map and calendar block hooks without CSS, as in the original theme.
	'container-gb-block', 'map', 'container-calendar', 'future', 'period',
	// Month calendar widget wrapper (calendar_wrap in the plugin).
	'calendar-wrap',
	// Font Awesome.
	'fa', 'fas', 'fab', 'fa-bars', 'fa-search', 'fa-phone', 'fa-envelope',
	'fa-exclamation-triangle',
	// WordPress.
	'alignleft', 'alignright', 'aligncenter', 'alignnone', 'screen-reader-text',
	'page-numbers', 'current', 'dots',
	// Widget output without own CSS (same as the original theme).
	'footer-links', 'footer-gallery',
	// Widget forms in the admin: WordPress admin classes and the gallery form hooks.
	'widefat', 'description', 'button', 'button-link', 'button-link-delete',
	'sss-gallery-field', 'sss-gallery-ids', 'sss-gallery-preview', 'sss-gallery-choose', 'sss-gallery-clear',
	// Admin notice and page of the migration plugin installer.
	'wrap', 'notice', 'notice-info', 'button-primary',
] );

// Classes and IDs set by PHP or JS at run time, so not visible as a static
// attribute. Keep this list in step with the code.
const dynamicNames = [
	'menu-top', 'menu-side', 'has-bg', 'no-bg', 'no-banner', 'odd', 'even',
	'has-banner', 'high', 'low', 'mobile', 'hide-mobile', 'previous', 'next', 'page-number', 'youtube', 'vimeo',
	'green-main', 'blue-main', 'yellow-main', 'red-main', 'orange-main', 'purple-main',
	'green-support', 'blue-support', 'yellow-support', 'red-support', 'orange-support', 'purple-support',
	'custom-background', 'menu-item-has-children', 'current-menu-item', 'current_page_item',
	'current-page-ancestor', 'current-post-ancestor', 'current-post-parent', 'current-menu-parent',
];

// Files that are not front-end markup.
const skipFiles = [ 'inc/settings-page.php', 'inc/settings.php', 'functions.php', 'src/js/editor.js', 'src/js/widgets.js' ];

/**
 * Lists files below a folder.
 *
 * @param {string} dir Folder.
 * @return {string[]} Paths.
 */
function walk( dir ) {
	if ( ! existsSync( dir ) ) {
		return [];
	}
	return readdirSync( dir ).flatMap( ( name ) => {
		const path = join( dir, name );
		if ( [ 'node_modules', 'build', 'vendor' ].includes( name ) ) {
			return [];
		}
		return statSync( path ).isDirectory() ? walk( path ) : [ path ];
	} );
}

/**
 * Collects class and ID names from markup in a PHP or JS file.
 *
 * @param {string} text File content.
 * @return {{classes: Set<string>, ids: Set<string>}} Names.
 */
function namesInMarkup( text ) {
	const classes = new Set();
	const ids = new Set();
	// Remove PHP blocks inside attributes, keep the static parts.
	const plain = text.replace( /<\?php[\s\S]*?\?>/g, ' ' );
	const sources = [ plain, text ];

	for ( const source of sources ) {
		for ( const match of source.matchAll( /class=\\?["']([^"'<]*)\\?["']/g ) ) {
			match[ 1 ]
				.split( /\s+/ )
				.filter( ( n ) => /^-?[_a-zA-Z][\w-]*$/.test( n ) )
				.forEach( ( n ) => classes.add( n ) );
		}
		for ( const match of source.matchAll( /\bid=\\?["']([^"'<]*)\\?["']/g ) ) {
			if ( /^-?[_a-zA-Z][\w-]*$/.test( match[ 1 ] ) ) {
				ids.add( match[ 1 ] );
			}
		}
	}
	for ( const match of text.matchAll( /classList\.(?:add|remove|toggle|contains)\(\s*'([\w-]+)'/g ) ) {
		classes.add( match[ 1 ] );
	}
	for ( const match of text.matchAll( /getElementById\(\s*'([\w-]+)'/g ) ) {
		ids.add( match[ 1 ] );
	}
	return { classes, ids };
}

/**
 * Collects class and ID names used in CSS selectors.
 *
 * @param {string} css Stylesheet.
 * @return {{classes: Set<string>, ids: Set<string>}} Names.
 */
function namesInCss( css ) {
	const classes = new Set();
	const ids = new Set();
	const noComments = css.replace( /\/\*[\s\S]*?\*\//g, '' );

	for ( const match of noComments.matchAll( /([^{}]+)\{/g ) ) {
		const selector = match[ 1 ].trim();
		if ( selector.startsWith( '@' ) || /^(from|to|\d+%)/.test( selector ) ) {
			continue;
		}
		const withoutStrings = selector.replace( /\[[^\]]*\]/g, '' ).replace( /"[^"]*"/g, '' );
		for ( const token of withoutStrings.matchAll( /([.#])(-?[_a-zA-Z][\w-]*)/g ) ) {
			( token[ 1 ] === '.' ? classes : ids ).add( token[ 2 ] );
		}
	}
	return { classes, ids };
}

/**
 * Reads the old names from docs/class-mapping.md, sections 1 and 2. Rows
 * where the old and new name are equal are skipped.
 *
 * @return {string[]} Old names.
 */
function oldNames() {
	const doc = readFileSync( join( root, 'docs', 'class-mapping.md' ), 'utf8' );
	const part = doc.split( /^## 3\./m )[ 0 ];
	const names = new Set();

	for ( const line of part.split( '\n' ) ) {
		const cells = line.split( '|' ).map( ( c ) => c.trim() );
		if ( cells.length < 4 || ! cells[ 1 ].includes( '`' ) ) {
			continue;
		}
		const olds = [ ...cells[ 1 ].matchAll( /`([^`]+)`/g ) ].map( ( m ) => m[ 1 ] );
		const news = [ ...cells[ 2 ].matchAll( /`([^`]+)`/g ) ].map( ( m ) => m[ 1 ] );
		for ( const old of olds ) {
			const name = old.replace( /\{[^}]*\}/, '' ).replace( /-$/, '' );
			if ( /^[\w-]+$/.test( name ) && ! news.includes( old ) ) {
				names.add( name );
			}
		}
	}
	return [ ...names ];
}

const files = walk( theme ).filter( ( f ) => /\.(php|js)$/.test( f ) );
const markup = { classes: new Set(), ids: new Set() };

for ( const file of files ) {
	const rel = relative( theme, file ).replace( /\\/g, '/' );
	if ( skipFiles.includes( rel ) || rel.startsWith( 'src/js/settings' ) ) {
		continue;
	}
	const found = namesInMarkup( readFileSync( file, 'utf8' ) );
	found.classes.forEach( ( n ) => markup.classes.add( n ) );
	found.ids.forEach( ( n ) => markup.ids.add( n ) );
}
dynamicNames.forEach( ( n ) => markup.classes.add( n ) );

const cssFile = join( theme, 'assets', 'build', 'css', 'theme.css' );
if ( ! existsSync( cssFile ) ) {
	console.error( 'theme.css not found; run the build first.' );
	process.exit( 1 );
}
const css = namesInCss( readFileSync( cssFile, 'utf8' ) );
const scssText = walk( join( theme, 'src', 'scss' ) )
	.map( ( f ) => readFileSync( f, 'utf8' ) )
	.join( '\n' );

let failed = false;

// a. Markup names without CSS.
const missing = [
	...[ ...markup.classes ].filter( ( n ) => ! css.classes.has( n ) && ! markupOnly.has( n ) && ! n.startsWith( 'menu-item' ) ).map( ( n ) => `.${ n }` ),
	...[ ...markup.ids ].filter( ( n ) => ! css.ids.has( n ) && ! markupOnly.has( n ) ).map( ( n ) => `#${ n }` ),
];
if ( missing.length ) {
	failed = true;
	console.error( `a. Names in the markup without a CSS rule: ${ missing.sort().join( ', ' ) }` );
} else {
	console.log( 'a. Every class and ID in the markup has a CSS rule or is on the allowlist.' );
}

// b. CSS names without markup (informative).
const unused = [
	...[ ...css.classes ].filter( ( n ) => ! markup.classes.has( n ) ).map( ( n ) => `.${ n }` ),
	...[ ...css.ids ].filter( ( n ) => ! markup.ids.has( n ) ).map( ( n ) => `#${ n }` ),
];
console.log( `b. CSS selectors not (yet) in the theme markup: ${ unused.length }${ verbose ? ` (${ unused.sort().join( ', ' ) })` : ' (use --verbose to list them)' }` );

// c. Old Dutch names.
const old = oldNames();
const oldInMarkup = old.filter( ( n ) => markup.classes.has( n ) || markup.ids.has( n ) );
const oldInCss = old.filter( ( n ) => css.classes.has( n ) || css.ids.has( n ) || new RegExp( `[.#]${ n }(?![\\w-])` ).test( scssText ) );
if ( oldInMarkup.length || oldInCss.length ) {
	failed = true;
	console.error( `c. Old names still in use: ${ [ ...new Set( [ ...oldInMarkup, ...oldInCss ] ) ].join( ', ' ) }` );
} else {
	console.log( `c. None of the ${ old.length } old names from docs/class-mapping.md is used.` );
}

process.exit( failed ? 1 : 0 );
