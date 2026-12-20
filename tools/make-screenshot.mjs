/**
 * Renders a theme's src/screenshot/screenshot.html to screenshot.png
 * (1200 x 900) with Playwright. Uses Microsoft Edge or Chrome when one is
 * installed, so no browser download is needed.
 *
 * Usage: node tools/make-screenshot.mjs <theme-folder>
 */
import { join, resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { chromium } from 'playwright';

const theme = resolve( process.argv[ 2 ] || '.' );
const page = pathToFileURL( join( theme, 'src', 'screenshot', 'screenshot.html' ) ).href;

let browser;
for ( const channel of [ 'msedge', 'chrome', undefined ] ) {
	try {
		browser = await chromium.launch( channel ? { channel } : {} );
		break;
	} catch {
		// Try the next browser.
	}
}
if ( ! browser ) {
	console.error( 'No browser found for Playwright.' );
	process.exit( 1 );
}

const tab = await browser.newPage( { viewport: { width: 1200, height: 900 } } );
await tab.goto( page );
await tab.evaluate( () => document.fonts.ready );
await tab.screenshot( { path: join( theme, 'screenshot.png' ) } );
await browser.close();
console.log( 'screenshot.png written' );
