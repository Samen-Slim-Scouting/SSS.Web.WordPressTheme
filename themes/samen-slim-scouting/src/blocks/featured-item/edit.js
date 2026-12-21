/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __ } from '@wordpress/i18n';
import {
	InnerBlocks,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, PanelBody } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { ButtonControls, ButtonPreview } from '../shared/button-controls';

const TEXT_TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __( 'Tekst…', 'samen-slim-scouting' ) },
	],
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, imageId, button } = attributes;
	const blockProps = useBlockProps( { className: 'featured-item' } );
	const imageUrl = useSelect(
		( select ) =>
			imageId ? select( coreStore ).getMedia( imageId )?.source_url : '',
		[ imageId ]
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Beeld', 'samen-slim-scouting' ) }>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							value={ imageId }
							onSelect={ ( item ) =>
								setAttributes( { imageId: item.id } )
							}
							render={ ( { open } ) => (
								<Button variant="secondary" onClick={ open }>
									{ imageId
										? __(
												'Ander beeld',
												'samen-slim-scouting'
											)
										: __(
												'Kies beeld',
												'samen-slim-scouting'
											) }
								</Button>
							) }
						/>
					</MediaUploadCheck>
					{ !! imageId && (
						<Button
							variant="link"
							isDestructive
							onClick={ () => setAttributes( { imageId: 0 } ) }
							style={ { marginLeft: 12 } }
						>
							{ __( 'Verwijder beeld', 'samen-slim-scouting' ) }
						</Button>
					) }
				</PanelBody>
				<ButtonControls
					id={ `sss-featured-item-button-${ clientId }` }
					showColor={ false }
					help={ __(
						'De knop krijgt altijd de steunkleur van de site. Met een link wordt ook de kop een link.',
						'samen-slim-scouting'
					) }
					value={ button }
					onChange={ ( value ) => setAttributes( { button: value } ) }
				/>
			</InspectorControls>
			<div { ...blockProps }>
				<RichText
					tagName="h5"
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
					allowedFormats={ [] }
					placeholder={ __( 'Kop', 'samen-slim-scouting' ) }
				/>
				<div
					className="image"
					style={
						imageUrl
							? { backgroundImage: `url(${ imageUrl })` }
							: undefined
					}
				/>
				<div className="text">
					<InnerBlocks
						allowedBlocks={ [ 'core/paragraph', 'core/list' ] }
						template={ TEXT_TEMPLATE }
					/>
				</div>
				<div>
					<ButtonPreview button={ button } />
				</div>
			</div>
		</>
	);
}
