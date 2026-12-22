/**
 * Static package checks for a plugin (AGENTS.md sections 8 and 9).
 *
 * - forbidden terms. A plugin folder that is excepted in AGENTS.md (the
 *   migration plugin) may name the old theme and its plugins as data, but
 *   may not call their functions or classes;
 * - every require/include points to an existing file;
 * - the plugin header has the required fields and the text domain is the
 *   folder name; no other text domain is used;
 * - languages/<slug>.pot exists, for the same text domain;
 * - file names contain only letters, digits, spaces and . _ -.
 *
 * Usage: node tools/check-plugin.mjs <plugin-folder>
 */
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { basename, dirname, join, relative, resolve } from 'node:path';

const plugin = resolve( process.argv[ 2 ] || '.' );
const slug = basename( plugin );
const errors = [];

// Folders allowed to name the old theme and its plugins as data (AGENTS.md).
const dataExceptions = new Set( [ 'samen-slim-scouting-migration' ] );

/**
 * Lists files below a folder, without dependency folders.
 *
 * @param {string} dir Folder.
 * @return {string[]} Paths.
 */
function walk( dir ) {
	return readdirSync( dir ).flatMap( ( name ) => {
		const path = join( dir, name );
		if ( name === 'node_modules' || name === 'vendor' ) {
			return [];
		}
		return statSync( path ).isDirectory() ? walk( path ) : [ path ];
	} );
}

const rel = ( file ) => relative( plugin, file ).replace( /\\/g, '/' );
const files = walk( plugin );
const code = files.filter( ( f ) => /\.(php|js|mjs|css|json)$/.test( f ) && basename( f ) !== 'package-lock.json' );

// Forbidden terms. Calls are always forbidden; names only outside the exception.
const forbiddenCalls = [
	/\bget_field\s*\(/,
	/\bget_fields\s*\(/,
	/\bacf_[a-z_]+\s*\(/i,
	/\bnew\s+\\?Timber/,
	/\bTimber(?:\\|::)/,
	/\bTwig/,
	/\bPuc_/,
	/\btgmpa/i,
	/\byoast_[a-z_]+\s*\(/i,
	/\bwpseo_[a-z_]+\s*\(/i,
];
const forbiddenAlways = [ 'bitbucket', 'consumer_key', 'consumer_secret', 'reference/', 'support.scouting.nl', 'AIza' ];
const forbiddenNames = [ 'acf_', 'Timber', 'scoutingnl_', 'yoast_', 'wpseo_' ];
for ( const file of code ) {
	const text = readFileSync( file, 'utf8' ).replace( /->get_field_(?:id|name)\s*\(/g, '' );
	for ( const pattern of forbiddenCalls ) {
		if ( pattern.test( text ) ) {
			errors.push( `Forbidden call ${ pattern } in ${ rel( file ) }` );
		}
	}
	for ( const term of forbiddenAlways ) {
		if ( text.toLowerCase().includes( term.toLowerCase() ) ) {
			errors.push( `Forbidden term "${ term }" in ${ rel( file ) }` );
		}
	}
	if ( ! dataExceptions.has( slug ) ) {
		for ( const term of forbiddenNames ) {
			if ( text.toLowerCase().includes( term.toLowerCase() ) ) {
				errors.push( `Forbidden term "${ term }" in ${ rel( file ) }` );
			}
		}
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
}

// Header and text domain.
const main = join( plugin, `${ slug }.php` );
const head = existsSync( main ) ? readFileSync( main, 'utf8' ) : '';
const header = ( field ) => ( head.match( new RegExp( `^\\s*\\*?\\s*${ field }:\\s*(.+)$`, 'm' ) ) || [] )[ 1 ]?.trim();
if ( ! head ) {
	errors.push( `Missing main file ${ slug }.php` );
}
for ( const field of [ 'Plugin Name', 'Version', 'Requires at least', 'Requires PHP', 'Text Domain', 'License', 'Author' ] ) {
	if ( head && ! header( field ) ) {
		errors.push( `Plugin header misses "${ field }"` );
	}
}
if ( head && header( 'Text Domain' ) !== slug ) {
	errors.push( `Text Domain "${ header( 'Text Domain' ) }" is not the folder name "${ slug }"` );
}
for ( const file of files.filter( ( f ) => f.endsWith( '.php' ) ) ) {
	const text = readFileSync( file, 'utf8' );
	for ( const match of text.matchAll( /\b(?:__|_e|_x|_n|esc_html__|esc_html_e|esc_attr__|esc_attr_e|esc_html_x|esc_attr_x|_nx)\([^;]*?'([a-z0-9-]+)'\s*\)/g ) ) {
		if ( match[ 1 ] !== slug && match[ 1 ].includes( 'scouting' ) ) {
			errors.push( `Other text domain "${ match[ 1 ] }" in ${ rel( file ) }` );
		}
	}
}
for ( const file of [ 'uninstall.php', 'readme.txt', 'LICENSE' ] ) {
	if ( ! existsSync( join( plugin, file ) ) ) {
		errors.push( `Missing ${ file }` );
	}
}

// Translation template.
const pot = join( plugin, 'languages', `${ slug }.pot` );
if ( ! existsSync( pot ) ) {
	errors.push( `Missing languages/${ slug }.pot (composer pot:migration)` );
} else if ( ! readFileSync( pot, 'utf8' ).includes( `"X-Domain: ${ slug }\\n"` ) ) {
	errors.push( `languages/${ slug }.pot has another text domain` );
}

// File names.
for ( const file of files ) {
	if ( ! /^[A-Za-z0-9 ._-]+$/.test( basename( file ) ) ) {
		errors.push( `File name with special characters: ${ rel( file ) }` );
	}
}

for ( const error of errors ) {
	console.error( error );
}
console.log( errors.length ? `${ errors.length } problem(s) found.` : 'Plugin checks passed.' );
process.exit( errors.length ? 1 : 0 );
