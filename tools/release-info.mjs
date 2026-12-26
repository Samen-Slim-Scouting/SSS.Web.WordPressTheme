/**
 * Release check for the GitHub workflow (and for use by hand): reads the
 * version of the theme and of the migration plugin from every place it is
 * kept, fails when the places differ or when the changelog has no section
 * for the theme version, and writes the release notes. The notes end with
 * a hidden line with the required WordPress and PHP versions of the theme,
 * which the updater of the theme reads (inc/updater.php).
 *
 * Usage: node tools/release-info.mjs [--notes=<file>]
 * Prints "version=x.y.z" and "plugin=x.y.z"; in GitHub Actions these lines
 * also go to $GITHUB_OUTPUT.
 */
import { appendFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const theme = join( root, 'themes', 'samen-slim-scouting' );
const plugin = join( root, 'plugins', 'samen-slim-scouting-migration' );
const read = ( file ) => readFileSync( file, 'utf8' );
const find = ( text, pattern ) => ( text.match( pattern ) || [] )[ 1 ] || '';
const errors = [];

/**
 * Checks that every place holds the same version.
 *
 * @param {string}                 name    Name for the messages.
 * @param {Record<string, string>} places  Place => version found there.
 * @param {RegExp}                 pattern Form of the version; x.y.z by default.
 * @return {string} The version.
 */
function same( name, places, pattern = /^\d+\.\d+\.\d+$/ ) {
	const versions = new Set( Object.values( places ) );
	const version = Object.values( places )[ 0 ];
	if ( versions.size !== 1 || ! pattern.test( version ) ) {
		errors.push( `${ name }: versions differ or have the wrong form: ${ JSON.stringify( places ) }` );
	}
	return version;
}

const version = same( 'theme', {
	'style.css': find( read( join( theme, 'style.css' ) ), /^Version:\s*(\S+)/m ),
	'readme.txt': find( read( join( theme, 'readme.txt' ) ), /^Stable tag:\s*(\S+)/m ),
	'inc/assets.php': find( read( join( theme, 'inc', 'assets.php' ) ), /'(\d+\.\d+\.\d+)'/ ),
	'package.json': JSON.parse( read( join( theme, 'package.json' ) ) ).version,
} );

// The required WordPress and PHP versions (x.y) of the theme.
const style = read( join( theme, 'style.css' ) );
const readme = read( join( theme, 'readme.txt' ) );
const functions = read( join( theme, 'functions.php' ) );
const requiresWp = same(
	'required WordPress version',
	{
		'style.css': find( style, /^Requires at least:\s*(\S+)/m ),
		'readme.txt': find( readme, /^Requires at least:\s*(\S+)/m ),
		'functions.php': find( functions, /SSS_MIN_WP',\s*'([^']+)'/ ),
	},
	/^\d+\.\d+$/
);
const requiresPhp = same(
	'required PHP version',
	{
		'style.css': find( style, /^Requires PHP:\s*(\S+)/m ),
		'readme.txt': find( readme, /^Requires PHP:\s*(\S+)/m ),
		'functions.php': find( functions, /SSS_MIN_PHP',\s*'([^']+)'/ ),
	},
	/^\d+\.\d+$/
);

const main = read( join( plugin, 'samen-slim-scouting-migration.php' ) );
const pluginVersion = same( 'plugin', {
	header: find( main, /^ \* Version:\s*(\S+)/m ),
	SSS_MIGRATION_VERSION: find( main, /SSS_MIGRATION_VERSION',\s*'([^']+)'/ ),
	'readme.txt': find( read( join( plugin, 'readme.txt' ) ), /^Stable tag:\s*(\S+)/m ),
	'package.json': JSON.parse( read( join( plugin, 'package.json' ) ) ).version,
} );

// The section of the theme version in the changelog: from its heading to
// the next heading of the same level.
const changelog = read( join( theme, 'CHANGELOG.md' ) ).replace( /\r\n/g, '\n' );
const start = changelog.search( new RegExp( `^## ${ version.replace( /\./g, '\\.' ) }\\b`, 'm' ) );
let notes = '';
if ( start < 0 ) {
	errors.push( `CHANGELOG.md has no heading "## ${ version }"` );
} else {
	const rest = changelog.slice( start );
	const next = rest.slice( 3 ).search( /^## /m );
	notes = ( next < 0 ? rest : rest.slice( 0, next + 3 ) ).replace( /^## .*\n/, '' ).trim();
}

if ( errors.length ) {
	errors.forEach( ( error ) => console.error( error ) );
	process.exit( 1 );
}

const notesArg = process.argv.find( ( a ) => a.startsWith( '--notes=' ) );
if ( notesArg ) {
	const file = resolve( notesArg.slice( 8 ) );
	mkdirSync( dirname( file ), { recursive: true } );
	writeFileSync( file, `${ notes }\n\nOverstap-plugin: ${ pluginVersion } (bijlage samen-slim-scouting-migration.zip; sites die de plugin al hebben, werken hem met de hand bij).\n\n<!-- sss-requires wp=${ requiresWp } php=${ requiresPhp } -->\n` );
}

const output = `version=${ version }\nplugin=${ pluginVersion }\n`;
process.stdout.write( output );
if ( process.env.GITHUB_OUTPUT ) {
	appendFileSync( process.env.GITHUB_OUTPUT, output );
}
