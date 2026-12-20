/**
 * Settings page: image fields with the media library and the social
 * media rows. Plain JavaScript; wp.media is loaded by wp_enqueue_media().
 */

const labels = window.sssSettings || {};

document.querySelectorAll( '.sss-media-field' ).forEach( ( field ) => {
	const input = field.querySelector( 'input[type="hidden"]' );
	const preview = field.querySelector( '.sss-media-preview' );
	const remove = field.querySelector( '.sss-media-remove' );
	let frame = null;

	field
		.querySelector( '.sss-media-choose' )
		.addEventListener( 'click', () => {
			if ( ! window.wp || ! window.wp.media ) {
				return;
			}

			if ( ! frame ) {
				frame = window.wp.media( {
					title: labels.chooseImage,
					button: { text: labels.useImage },
					library: { type: 'image' },
					multiple: false,
				} );

				frame.on( 'select', () => {
					const image = frame
						.state()
						.get( 'selection' )
						.first()
						.toJSON();
					const size = image.sizes && image.sizes.medium;

					input.value = String( image.id );
					preview.src = size ? size.url : image.url;
					preview.hidden = false;
					remove.hidden = false;
				} );
			}

			frame.open();
		} );

	remove.addEventListener( 'click', () => {
		input.value = '0';
		preview.removeAttribute( 'src' );
		preview.hidden = true;
		remove.hidden = true;
	} );
} );

const socialList = document.querySelector( '.sss-social-links' );
const socialTemplate = document.querySelector( '.sss-social-template' );
const socialAdd = document.querySelector( '.sss-social-add' );

if ( socialList && socialTemplate && socialAdd ) {
	let next = Date.now();

	socialAdd.addEventListener( 'click', () => {
		const html = socialTemplate.innerHTML.replace(
			/__INDEX__/g,
			String( next++ )
		);
		socialList.insertAdjacentHTML( 'beforeend', html );
		socialList.lastElementChild?.querySelector( 'input' )?.focus();
	} );

	socialList.addEventListener( 'click', ( event ) => {
		const target = event.target;
		if ( target.classList.contains( 'sss-social-remove' ) ) {
			target.closest( '.sss-social-row' )?.remove();
		}
	} );
}
