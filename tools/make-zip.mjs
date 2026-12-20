/**
 * Builds an installable zip of a theme in dist/, with the theme folder as
 * the top folder. Reproducible: files are sorted and get a fixed date.
 * Development files (sources, package files, tests, tools) stay out.
 *
 * Usage: node tools/make-zip.mjs <theme-folder> [zip-name]
 */
import { createWriteStream, mkdirSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { basename, dirname, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import yazl from 'yazl';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const theme = resolve( process.argv[ 2 ] || '.' );
const slug = basename( theme );
const zipName = process.argv[ 3 ] || `${ slug }.zip`;
const fixedDate = new Date( '2026-01-01T00:00:00Z' );

const excludedFolders = new Set( [ 'node_modules', 'src', 'tests', 'tools', '.git', 'docs' ] );
const excludedFiles = new Set( [ 'package.json', 'package-lock.json', '.gitignore', '.DS_Store', 'Thumbs.db' ] );

/**
 * Lists the files that go into the zip.
 *
 * @param {string} dir Folder.
 * @return {string[]} Paths.
 */
function walk( dir ) {
	return readdirSync( dir )
		.sort()
		.flatMap( ( name ) => {
			const path = join( dir, name );
			if ( statSync( path ).isDirectory() ) {
				return excludedFolders.has( name ) ? [] : walk( path );
			}
			return excludedFiles.has( name ) || name.endsWith( '.map' ) ? [] : [ path ];
		} );
}

const files = walk( theme );
const required = [ 'style.css', 'functions.php', 'index.php', 'assets/build/css/theme.css', 'assets/build/js/menu.js' ];
const names = files.map( ( f ) => relative( theme, f ).replace( /\\/g, '/' ) );
const missing = required.filter( ( r ) => ! names.includes( r ) );
if ( missing.length ) {
	console.error( `Missing in the theme (run the build first?): ${ missing.join( ', ' ) }` );
	process.exit( 1 );
}

mkdirSync( join( root, 'dist' ), { recursive: true } );
const target = join( root, 'dist', zipName );
const zip = new yazl.ZipFile();

for ( const file of files ) {
	const name = `${ slug }/${ relative( theme, file ).replace( /\\/g, '/' ) }`;
	zip.addBuffer( readFileSync( file ), name, { mtime: fixedDate, mode: 0o100644 } );
}

zip.outputStream.pipe( createWriteStream( target ) ).on( 'close', () => {
	console.log( `${ relative( root, target ) }: ${ files.length } files` );
} );
zip.end();
