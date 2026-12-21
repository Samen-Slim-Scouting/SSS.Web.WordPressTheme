/**
 * Inspector controls for the button of a block: text, link and colour
 * (blue, green or black), as the button field group of the original theme.
 */
/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __ } from '@wordpress/i18n';
import { URLInput } from '@wordpress/block-editor';
import {
	BaseControl,
	PanelBody,
	RadioControl,
	TextControl,
} from '@wordpress/components';

export const BUTTON_DEFAULTS = { text: '', url: '', color: 'blue' };

export function ButtonControls( { value, onChange, id } ) {
	const button = { ...BUTTON_DEFAULTS, ...( value || {} ) };
	const set = ( changes ) => onChange( { ...button, ...changes } );

	return (
		<PanelBody title={ __( 'Knop', 'samen-slim-scouting' ) }>
			<TextControl
				label={ __( 'Tekst', 'samen-slim-scouting' ) }
				value={ button.text }
				onChange={ ( text ) => set( { text } ) }
				__nextHasNoMarginBottom
				__next40pxDefaultSize
			/>
			<BaseControl
				id={ id }
				label={ __( 'Link', 'samen-slim-scouting' ) }
				help={ __(
					'Zonder link wordt de knop niet getoond.',
					'samen-slim-scouting'
				) }
				__nextHasNoMarginBottom
			>
				<URLInput
					id={ id }
					className="sss-url-input"
					value={ button.url }
					onChange={ ( url ) => set( { url } ) }
					__nextHasNoMarginBottom
				/>
			</BaseControl>
			<RadioControl
				label={ __( 'Kleur', 'samen-slim-scouting' ) }
				help={ __(
					'Kies een andere kleur dan de hoofdkleur van de site, anders valt de knop weg tegen de achtergrond.',
					'samen-slim-scouting'
				) }
				selected={ button.color }
				options={ [
					{
						label: __( 'Blauw', 'samen-slim-scouting' ),
						value: 'blue',
					},
					{
						label: __( 'Groen', 'samen-slim-scouting' ),
						value: 'green',
					},
					{
						label: __( 'Zwart', 'samen-slim-scouting' ),
						value: 'black',
					},
				] }
				onChange={ ( color ) => set( { color } ) }
			/>
		</PanelBody>
	);
}

/**
 * Preview of the button in the editor, with the same markup as render.php.
 *
 * @param {Object} props        Props.
 * @param {Object} props.button Button attribute.
 */
export function ButtonPreview( { button } ) {
	const value = { ...BUTTON_DEFAULTS, ...( button || {} ) };
	if ( ! value.url ) {
		return null;
	}
	return <span className={ `btn ${ value.color }` }>{ value.text }</span>;
}

/**
 * Class that gives a block preview the main colour, since the editor
 * canvas has no colour class on its body (see the Sass of the blocks).
 */
export function previewClass() {
	const color = window.sssTheme?.mainColor || 'green-main';
	return `sss-preview-${ color }`;
}
