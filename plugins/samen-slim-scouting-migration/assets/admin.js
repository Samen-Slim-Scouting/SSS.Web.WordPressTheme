/**
 * Buttons of the migration wizard: preview, run and restore a step, via
 * admin-ajax.php. Texts come from wp_localize_script (sssMigration.text).
 */
/* global sssMigration */
( function () {
	const t = sssMigration.text;

	/**
	 * Posts to admin-ajax.php.
	 *
	 * @param {string} action Action name.
	 * @param {Object} data   Fields; arrays become name[] fields.
	 * @return {Promise<Object>} Response data.
	 */
	async function post( action, data ) {
		const body = new FormData();
		body.append( 'action', action );
		body.append( 'nonce', sssMigration.nonce );
		Object.entries( data ).forEach( ( [ key, value ] ) => {
			if ( Array.isArray( value ) ) {
				value.forEach( ( item ) => body.append( `${ key }[]`, item ) );
			} else {
				body.append( key, value );
			}
		} );
		const response = await fetch( sssMigration.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body,
		} );
		const json = await response.json().catch( () => null );
		if ( ! json || ! json.success ) {
			throw new Error(
				( json && json.data && json.data.message ) ||
					response.statusText
			);
		}
		return json.data;
	}

	/**
	 * Adds an element with text.
	 *
	 * @param {Element} parent Parent.
	 * @param {string}  tag    Tag name.
	 * @param {string}  text   Text.
	 * @return {Element} The element.
	 */
	function add( parent, tag, text = '' ) {
		const element = document.createElement( tag );
		element.textContent = text;
		parent.appendChild( element );
		return element;
	}

	/**
	 * Adds a list of texts.
	 *
	 * @param {Element}  parent    Parent.
	 * @param {string[]} items     Texts.
	 * @param {string}   className Class of the list.
	 */
	function list( parent, items, className ) {
		if ( ! items.length ) {
			return;
		}
		const ul = add( parent, 'ul' );
		ul.className = className;
		items.forEach( ( item ) => add( ul, 'li', item ) );
	}

	/**
	 * Shows the result of a preview or run.
	 *
	 * @param {Element} output Output element.
	 * @param {Object}  result Result.
	 */
	function showResult( output, result ) {
		output.textContent = '';
		add( output, 'p', result.dry ? t.preview : t.done ).className =
			'sss-migration-status';
		if (
			! result.changed &&
			! result.skipped &&
			! result.warnings.length
		) {
			add( output, 'p', t.nothing );
			return;
		}
		const counts = add( output, 'p' );
		add( counts, 'strong', `${ t.changed }: ` );
		counts.append( String( result.changed ) );
		if ( result.skipped ) {
			counts.append( ' · ' );
			add( counts, 'strong', `${ t.skipped }: ` );
			counts.append( String( result.skipped ) );
		}
		list( output, result.items, 'sss-migration-items' );
		if ( result.warnings.length ) {
			add( add( output, 'p' ), 'strong', `${ t.warnings }:` );
			list( output, result.warnings, 'sss-migration-warnings' );
		}
	}

	/**
	 * Shows an error.
	 *
	 * @param {Element} output Output element.
	 * @param {Error}   error  Error.
	 */
	function showError( output, error ) {
		output.textContent = '';
		add( output, 'p', `${ t.error } ${ error.message }` ).className =
			'sss-migration-error';
	}

	/**
	 * Shows a busy text with a spinner.
	 *
	 * @param {Element} output Output element.
	 * @param {string}  text   Text.
	 */
	function showBusy( output, text ) {
		output.textContent = '';
		const status = add( output, 'p' );
		status.className = 'sss-migration-busy';
		add( status, 'span' ).className = 'sss-migration-spinner';
		status.append( text );
	}

	/**
	 * Disables the buttons of a card while a request runs.
	 *
	 * @param {Element} card Card.
	 * @param {boolean} busy Busy.
	 */
	function setBusy( card, busy ) {
		card.querySelectorAll( 'button' ).forEach( ( button ) => {
			button.disabled = busy;
		} );
		card.classList.toggle( 'is-busy', busy );
	}

	/**
	 * Runs a step; a step in parts (with "next" in its result) is called
	 * again until it is done, and the results are added up.
	 *
	 * @param {Element}      card      Step card.
	 * @param {boolean}      run       Run instead of preview.
	 * @param {Element|null} overwrite Overwrite checkbox.
	 * @param {Element}      output    Output element.
	 * @return {Promise<Object>} The total result.
	 */
	async function runParts( card, run, overwrite, output ) {
		let total = null;
		let after = 0;
		do {
			const part = await post( 'sss_migration_run', {
				step: card.dataset.step,
				run: run ? 1 : '',
				overwrite: overwrite && overwrite.checked ? 1 : '',
				after,
			} );
			if ( total ) {
				total.changed += part.changed;
				total.skipped += part.skipped;
				total.items = total.items.concat( part.items );
				total.warnings = total.warnings.concat( part.warnings );
			} else {
				total = part;
			}
			after = part.next || 0;
			if ( after ) {
				showBusy(
					output,
					t.progress.replace(
						'%d',
						String( total.changed + total.skipped )
					)
				);
			}
		} while ( after );
		return total;
	}

	/**
	 * Preview or run of a step.
	 *
	 * @param {Element} card Step card.
	 * @param {boolean} run  Run instead of preview.
	 */
	async function step( card, run ) {
		// eslint-disable-next-line no-alert -- a run changes the site, so ask first.
		if ( run && ! window.confirm( t.confirmRun ) ) {
			return;
		}
		const output = card.querySelector( '.sss-migration-output' );
		const overwrite = card.querySelector( '.sss-migration-overwrite' );
		setBusy( card, true );
		showBusy( output, t.busy );
		try {
			const result = await runParts( card, run, overwrite, output );
			showResult( output, result );
			if ( run ) {
				add( output, 'p', t.reload );
				window.setTimeout( () => window.location.reload(), 1500 );
			}
		} catch ( error ) {
			showError( output, error );
		}
		setBusy( card, false );
	}

	/**
	 * Restores one step or all steps; first lists the pages that were
	 * edited after the migration, so the user can choose.
	 *
	 * @param {Element} button Restore button.
	 */
	async function restore( button ) {
		const id = button.dataset.step;
		// eslint-disable-next-line no-alert -- a restore changes the site, so ask first.
		if ( ! window.confirm( 'all' === id ? t.confirmAll : t.confirmUndo ) ) {
			return;
		}
		const card = button.closest( '.sss-migration-card' );
		const output = card.querySelector( '.sss-migration-output' );
		setBusy( card, true );
		showBusy( output, t.busy );
		try {
			const check = await post( 'sss_migration_restore_check', {
				step: id,
			} );
			if ( check.conflicts.length ) {
				output.textContent = '';
				add( output, 'p', t.conflicts );
				const ul = add( output, 'ul' );
				check.conflicts.forEach( ( item ) => {
					const label = add( add( ul, 'li' ), 'label' );
					const box = document.createElement( 'input' );
					box.type = 'checkbox';
					box.value = item.id;
					label.append( box, ' ' );
					const link = add( label, 'a', item.title );
					link.href = item.link;
				} );
				const go = add( output, 'button', t.restoreGo );
				go.type = 'button';
				go.className = 'button button-primary';
				setBusy( card, false );
				go.addEventListener( 'click', () =>
					doRestore(
						card,
						output,
						id,
						[ ...ul.querySelectorAll( 'input:checked' ) ].map(
							( box ) => box.value
						)
					)
				);
				return;
			}
			await doRestore( card, output, id, [] );
		} catch ( error ) {
			showError( output, error );
			setBusy( card, false );
		}
	}

	/**
	 * Runs the restore.
	 *
	 * @param {Element}  card      Card.
	 * @param {Element}  output    Output element.
	 * @param {string}   id        Step ID or "all".
	 * @param {string[]} overwrite Post IDs that may be overwritten.
	 */
	async function doRestore( card, output, id, overwrite ) {
		setBusy( card, true );
		showBusy( output, t.busy );
		try {
			const result = await post( 'sss_migration_restore', {
				step: id,
				overwrite,
			} );
			output.textContent = '';
			add( output, 'p', `${ t.restored } ${ result.restored }` );
			if ( result.skipped.length ) {
				add( output, 'p', t.keptEdited );
				list( output, result.skipped, 'sss-migration-items' );
			}
			add( output, 'p', t.reload );
			window.setTimeout( () => window.location.reload(), 2000 );
		} catch ( error ) {
			showError( output, error );
		}
		setBusy( card, false );
	}

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( 'button' );
		if ( ! button || ! button.closest( '.sss-migration' ) ) {
			return;
		}
		const card = button.closest( '.sss-migration-step' );
		if ( button.classList.contains( 'sss-migration-preview' ) ) {
			step( card, false );
		} else if ( button.classList.contains( 'sss-migration-run' ) ) {
			step( card, true );
		} else if ( button.classList.contains( 'sss-migration-restore' ) ) {
			restore( button );
		}
	} );

	document.addEventListener( 'submit', ( event ) => {
		// A form, or the button that sends it, can ask for a confirmation.
		const source =
			event.submitter && event.submitter.dataset.confirm
				? event.submitter
				: event.target.closest( 'form[data-confirm]' );
		// eslint-disable-next-line no-alert -- these forms delete or replace data.
		if ( source && ! window.confirm( source.dataset.confirm ) ) {
			event.preventDefault();
			return;
		}
		// The page reloads after the post; until then show a spinner and
		// block a second post. The button stays enabled, because a disabled
		// submitter would drop its name and value from the post. A download
		// does not reload the page, so it gets no spinner.
		const form = event.target;
		if (
			form.querySelector(
				'input[name="action"][value="sss_migration_download"]'
			)
		) {
			return;
		}
		if ( form.classList.contains( 'is-busy' ) ) {
			event.preventDefault();
			return;
		}
		form.classList.add( 'is-busy' );
		const spinner = document.createElement( 'span' );
		spinner.className = 'sss-migration-spinner';
		( event.submitter || form.querySelector( '[type="submit"]' ) ).after(
			spinner
		);
	} );
} )();
