/**
 * Menu button: opens and closes the main menu, like the original theme
 * (classes "mobile" and "hide-mobile"), without jQuery. Also works with
 * the keyboard and closes with Escape.
 */
const button = document.getElementById( 'mobile-menu' );
const menu = document.getElementById( 'main-menu' );

/**
 * Sets the menu state.
 *
 * @param {boolean} open Whether the menu should be open.
 */
function setOpen( open ) {
	button.classList.toggle( 'mobile', open );
	menu.classList.toggle( 'mobile', open );
	menu.classList.toggle( 'hide-mobile', ! open );
	button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
}

if ( button && menu ) {
	button.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		setOpen( ! menu.classList.contains( 'mobile' ) );
	} );

	// The button is a link with role="button"; Space should work too.
	button.addEventListener( 'keydown', ( event ) => {
		if ( event.key === ' ' ) {
			event.preventDefault();
			setOpen( ! menu.classList.contains( 'mobile' ) );
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && menu.classList.contains( 'mobile' ) ) {
			setOpen( false );
			button.focus();
		}
	} );
}
