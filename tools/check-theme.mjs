/**
 * Static package checks for a theme (brief 7.1, points 4, 8 and 9), and the
 * class check.
 *
 * - forbidden terms (AGENTS.md section 8) and references to reference/;
 * - every require/include of a theme file points to an existing file;
 * - one text domain, equal to the folder name and the style.css header;
 * - file names contain only letters, digits, spaces and . _ -;
 * - every block.json parses and its files exist;
 * - the style.css header has the required fields;
 * - languages/<slug>.pot exists, for the same text domain;
 * - the class check (tools/check-classes.mjs).
 *
 * Usage: node tools/check-theme.mjs <theme-folder>
 */
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { basename, dirname, join, relative, resolve } from 'node:path';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const tools = dirname( fileURLToPath( import.meta.url ) );
const theme = resolve( process.argv[ 2 ] || '.' );
const slug = basename( theme );
const errors = [];

/**
 * Lists files below a folder, without dependency folders.
 *
 * @param {string}  dir        Folder.
 * @param {boolean} withBuild Include assets/build.
 * @return {string[]} Paths.
 */
function walk( dir, withBuild = false ) {
	return readdirSync( dir ).flatMap( ( name ) => {
		const path = join( dir, name );
		if ( name === 'node_modules' || name === 'vendor' || ( ! withBuild && name === 'build' ) ) {
			return [];
		}
		return statSync( path ).isDirectory() ? walk( path, withBuild ) : [ path ];
	} );
}

const rel = ( file ) => relative( theme, file ).replace( /\\/g, '/' );
const files = walk( theme );
const code = files.filter( ( f ) => /\.(php|js|mjs|scss|css|json)$/.test( f ) && basename( f ) !== 'package-lock.json' );

// Forbidden terms.
const forbidden = [ 'get_field', 'acf_', 'Timber', 'Twig', 'Puc_', 'tgmpa', 'yoast_', 'wpseo_', 'bitbucket', 'consumer_key', 'consumer_secret', 'reference/', 'scoutingnl_', 'support.scouting.nl', 'AIza' ];
for ( const file of code ) {
	// WP_Widget::get_field_id() and get_field_name() are WordPress core, not ACF.
	const text = readFileSync( file, 'utf8' ).replace( /->get_field_(?:id|name)\s*\(/g, '' );
	for ( const term of forbidden ) {
		if ( text.toLowerCase().includes( term.toLowerCase() ) ) {
			errors.push( `Forbidden term "${ term }" in ${ rel( file ) }` );
		}
	}
}

// The migration plugin owns the prefix sss_migration_; the theme may not
// declare functions or constants with it, as both load at the same time.
for ( const file of files.filter( ( f ) => f.endsWith( '.php' ) ) ) {
	const text = readFileSync( file, 'utf8' );
	if ( /\bfunction\s+sss_migration_|\bconst\s+SSS_MIGRATION_|define\(\s*'SSS_MIGRATION_/i.test( text ) ) {
		errors.push( `Name with the plugin prefix sss_migration_ declared in ${ rel( file ) }` );
	}
}

// Includes.
for ( const file of files.filter( ( f ) => f.endsWith( '.php' ) ) ) {
	const text = readFileSync( file, 'utf8' );
	for ( const match of text.matchAll( /(?:require|include)(?:_once)?\s*\(?\s*__DIR__\s*\.\s*'([^']+)'/g ) ) {
		if ( ! existsSync( join( dirname( file ), match[ 1 ] ) ) ) {
			errors.push( `Missing include ${ match[ 1 ] } in ${ rel( file ) }` );
		}
	}
	for ( const match of text.matchAll( /get_template_part\(\s*'([^']+)'/g ) ) {
		const part = join( theme, `${ match[ 1 ] }.php` );
		const variants = existsSync( dirname( part ) ) ? readdirSync( dirname( part ) ).filter( ( n ) => n.startsWith( basename( match[ 1 ] ) ) ) : [];
		if ( ! existsSync( part ) && ! variants.length ) {
			errors.push( `Missing template part ${ match[ 1 ] } in ${ rel( file ) }` );
		}
	}
}

// Text domain.
const style = existsSync( join( theme, 'style.css' ) ) ? readFileSync( join( theme, 'style.css' ), 'utf8' ) : '';
const header = ( field ) => ( style.match( new RegExp( `^${ field }:\\s*(.+)$`, 'm' ) ) || [] )[ 1 ]?.trim();
for ( const field of [ 'Theme Name', 'Version', 'Requires at least', 'Requires PHP', 'Text Domain', 'License', 'Author' ] ) {
	if ( ! header( field ) ) {
		errors.push( `style.css header misses "${ field }"` );
	}
}
if ( header( 'Text Domain' ) !== slug ) {
	errors.push( `Text Domain "${ header( 'Text Domain' ) }" is not the folder name "${ slug }"` );
}
for ( const file of files.filter( ( f ) => f.endsWith( '.php' ) ) ) {
	const text = readFileSync( file, 'utf8' );
	for ( const match of text.matchAll( /\b(?:__|_e|_x|_n|esc_html__|esc_html_e|esc_attr__|esc_attr_e|esc_html_x|esc_attr_x|_nx)\([^;]*?'([a-z0-9-]+)'\s*\)/g ) ) {
		if ( match[ 1 ] !== slug && /-/.test( match[ 1 ] ) && match[ 1 ].includes( 'scouting' ) ) {
			errors.push( `Other text domain "${ match[ 1 ] }" in ${ rel( file ) }` );
		}
	}
}

// Translation template.
const pot = join( theme, 'languages', `${ slug }.pot` );
if ( ! existsSync( pot ) ) {
	errors.push( `Missing languages/${ slug }.pot (composer pot)` );
} else if ( ! readFileSync( pot, 'utf8' ).includes( `"X-Domain: ${ slug }\\n"` ) ) {
	errors.push( `languages/${ slug }.pot has another text domain` );
}

// File names (also the built files, they go into the zip).
for ( const file of walk( theme, true ) ) {
	if ( ! /^[A-Za-z0-9 ._-]+$/.test( basename( file ) ) ) {
		errors.push( `File name with special characters: ${ rel( file ) }` );
	}
}

// block.json files.
for ( const file of files.filter( ( f ) => basename( f ) === 'block.json' ) ) {
	let block;
	try {
		block = JSON.parse( readFileSync( file, 'utf8' ) );
	} catch ( error ) {
		errors.push( `Invalid JSON in ${ rel( file ) }: ${ error.message }` );
		continue;
	}
	if ( block.apiVersion !== 3 ) {
		errors.push( `${ rel( file ) }: apiVersion must be 3` );
	}
	if ( ! String( block.name || '' ).startsWith( 'sss/' ) ) {
		errors.push( `${ rel( file ) }: name must start with sss/` );
	}
	if ( block.textdomain !== slug ) {
		errors.push( `${ rel( file ) }: textdomain must be ${ slug }` );
	}
	for ( const key of [ 'render', 'editorScript', 'script', 'viewScript', 'style', 'editorStyle' ] ) {
		for ( const value of [].concat( block[ key ] || [] ) ) {
			if ( value.startsWith( 'file:' ) && ! existsSync( join( dirname( file ), value.slice( 5 ) ) ) ) {
				errors.push( `${ rel( file ) }: ${ key } points to a missing file ${ value }` );
			}
		}
	}
}

for ( const error of errors ) {
	console.error( error );
}
console.log( errors.length ? `${ errors.length } problem(s) found.` : 'Package checks passed.' );

const classes = spawnSync( process.execPath, [ join( tools, 'check-classes.mjs' ), theme ], { stdio: 'inherit' } );

process.exit( errors.length || classes.status ? 1 : 0 );
