/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Disabled,
	PanelBody,
	RangeControl,
	TextControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { previewClass } from '../shared/button-controls';

export default function Edit( { attributes, setAttributes } ) {
	const { title, count } = attributes;
	const blockProps = useBlockProps( { className: previewClass() } );
	const defaultTitle = __( 'Komende activiteiten', 'samen-slim-scouting' );

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Instellingen', 'samen-slim-scouting' ) }
				>
					<TextControl
						label={ __( 'Kop', 'samen-slim-scouting' ) }
						help={ __(
							'Leeg laten voor de standaardkop.',
							'samen-slim-scouting'
						) }
						placeholder={ defaultTitle }
						value={ title }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<RangeControl
						label={ __(
							'Aantal activiteiten',
							'samen-slim-scouting'
						) }
						help={ __(
							'Alleen kalenderitems met een datum vanaf vandaag, de eerstvolgende bovenaan.',
							'samen-slim-scouting'
						) }
						value={ count }
						min={ 1 }
						max={ 20 }
						onChange={ ( value ) =>
							setAttributes( { count: Number( value ) || 5 } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="sss/calendar"
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
