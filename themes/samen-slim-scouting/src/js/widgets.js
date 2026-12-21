/**
 * Gallery widget form: choose the images with the media library. Works in
 * the block widget editor, the classic widgets screen and the Customizer,
 * which all re-render the form, so the handlers are delegated. Changing
 * the hidden field fires a change event, so the widget is saved.
 */

const labels = window.sssWidgets || {};

function renderPreview( field, images ) {
	const list = field.querySelector( '.sss-gallery-preview' );
	list.replaceChildren(
		...images.map( ( image ) => {
			const item = document.createElement( 'li' );
			const img = document.createElement( 'img' );
			img.src = image.sizes?.thumbnail?.url || image.url;
			img.alt = '';
			img.style.cssText =
				'display:block;width:64px;height:64px;object-fit:cover;';
			item.appendChild( img );
			return item;
		} )
	);
	field.querySelector( '.sss-gallery-clear' ).hidden = ! images.length;
}

function save( field, ids ) {
	const input = field.querySelector( '.sss-gallery-ids' );
	input.value = ids.join( ',' );
	input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
}

function choose( field ) {
	if ( ! window.wp || ! window.wp.media ) {
		return;
	}
	const current = field
		.querySelector( '.sss-gallery-ids' )
		.value.split( ',' )
		.map( Number )
		.filter( Boolean );
	const frame = window.wp.media( {
		title: labels.chooseImages,
		button: { text: labels.useImages },
		library: { type: 'image' },
		multiple: 'add',
	} );

	frame.on( 'open', () => {
		const selection = frame.state().get( 'selection' );
		current.forEach( ( id ) => {
			const attachment = window.wp.media.attachment( id );
			attachment.fetch();
			selection.add( attachment );
		} );
	} );

	frame.on( 'select', () => {
		const images = frame
			.state()
			.get( 'selection' )
			.map( ( attachment ) => attachment.toJSON() );
		renderPreview( field, images );
		save(
			field,
			images.map( ( image ) => image.id )
		);
	} );

	frame.open();
}

document.addEventListener( 'click', ( event ) => {
	const button = event.target.closest(
		'.sss-gallery-choose, .sss-gallery-clear'
	);
	const field = button && button.closest( '.sss-gallery-field' );
	if ( ! field ) {
		return;
	}
	event.preventDefault();
	if ( button.classList.contains( 'sss-gallery-choose' ) ) {
		choose( field );
	} else {
		renderPreview( field, [] );
		save( field, [] );
	}
} );
