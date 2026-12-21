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
import { Button, PanelBody, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import {
	ButtonControls,
	ButtonPreview,
	previewClass,
} from '../shared/button-controls';

// Same order and labels as the original theme.
const ICONS = [
	[ 'axe', __( 'bijl', 'samen-slim-scouting' ) ],
	[ 'buoy', __( 'boei', 'samen-slim-scouting' ) ],
	[ 'gps', __( 'gps', 'samen-slim-scouting' ) ],
	[ 'carabiners', __( 'haken', 'samen-slim-scouting' ) ],
	[ 'wood', __( 'hout', 'samen-slim-scouting' ) ],
	[ 'compass', __( 'kompas', 'samen-slim-scouting' ) ],
	[ 'lamp', __( 'lamp', 'samen-slim-scouting' ) ],
	[ 'rope', __( 'touw', 'samen-slim-scouting' ) ],
	[ 'flashlight', __( 'zaklamp', 'samen-slim-scouting' ) ],
	[ 'pocket-knife', __( 'zakmes', 'samen-slim-scouting' ) ],
];

const TEXT_TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __( 'Tekst…', 'samen-slim-scouting' ) },
	],
];

function iconUrl( icon ) {
	return `${ window.sssTheme?.url || '' }/assets/img/style/${ icon }.png`;
}

function IconPicker( { value, onChange } ) {
	return (
		<div
			role="radiogroup"
			aria-label={ __( 'Afbeelding', 'samen-slim-scouting' ) }
			style={ {
				display: 'grid',
				gap: 8,
				gridTemplateColumns: 'repeat(3, 1fr)',
			} }
		>
			{ ICONS.map( ( [ icon, label ] ) => (
				<Button
					key={ icon }
					role="radio"
					aria-checked={ value === icon }
					isPressed={ value === icon }
					onClick={ () => onChange( icon ) }
					style={ {
						flexDirection: 'column',
						height: 'auto',
						padding: 4,
					} }
				>
					<img
						src={ iconUrl( icon ) }
						alt=""
						style={ { height: 48, objectFit: 'contain' } }
					/>
					<span>{ label }</span>
				</Button>
			) ) }
			<Button
				role="radio"
				aria-checked={ value === '' }
				isPressed={ value === '' }
				onClick={ () => onChange( '' ) }
			>
				{ __( 'Geen', 'samen-slim-scouting' ) }
			</Button>
		</div>
	);
}

function ImagePreview( { attributes } ) {
	const { useCustomImage, imageId, icon } = attributes;
	const media = useSelect(
		( select ) =>
			useCustomImage && imageId
				? select( coreStore ).getMedia( imageId )
				: null,
		[ useCustomImage, imageId ]
	);

	if ( useCustomImage ) {
		return media?.source_url ? (
			<img alt="" className="img-fluid" src={ media.source_url } />
		) : null;
	}
	return icon ? (
		<img alt="" className="img-fluid" src={ iconUrl( icon ) } />
	) : null;
}

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { useCustomImage, imageId, icon, title, button } = attributes;
	const blockProps = useBlockProps( {
		className: `gb-callout ${ previewClass() }`,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Afbeelding', 'samen-slim-scouting' ) }>
					<ToggleControl
						label={ __( 'Eigen beeld', 'samen-slim-scouting' ) }
						help={
							useCustomImage
								? __(
										'Een afbeelding uit de mediabibliotheek.',
										'samen-slim-scouting'
									)
								: __(
										'Een van de afbeeldingen van het thema.',
										'samen-slim-scouting'
									)
						}
						checked={ useCustomImage }
						onChange={ ( value ) =>
							setAttributes( { useCustomImage: value } )
						}
						__nextHasNoMarginBottom
					/>
					<div style={ { marginTop: 16 } }>
						{ useCustomImage ? (
							<MediaUploadCheck>
								<MediaUpload
									allowedTypes={ [ 'image' ] }
									value={ imageId }
									onSelect={ ( item ) =>
										setAttributes( { imageId: item.id } )
									}
									render={ ( { open } ) => (
										<Button
											variant="secondary"
											onClick={ open }
										>
											{ imageId
												? __(
														'Andere afbeelding',
														'samen-slim-scouting'
													)
												: __(
														'Kies afbeelding',
														'samen-slim-scouting'
													) }
										</Button>
									) }
								/>
							</MediaUploadCheck>
						) : (
							<IconPicker
								value={ icon }
								onChange={ ( value ) =>
									setAttributes( { icon: value } )
								}
							/>
						) }
					</div>
				</PanelBody>
				<ButtonControls
					id={ `sss-callout-button-${ clientId }` }
					colorHelp={ __(
						'Kies een andere kleur dan de hoofdkleur van de site, anders valt de knop weg tegen de achtergrond.',
						'samen-slim-scouting'
					) }
					value={ button }
					onChange={ ( value ) => setAttributes( { button: value } ) }
				/>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="container no-padding">
					<div className="row no-gutters">
						<div className="col">
							<div className="callout">
								<div className="image">
									<ImagePreview attributes={ attributes } />
								</div>
								<div className="content">
									<RichText
										tagName="h5"
										value={ title }
										onChange={ ( value ) =>
											setAttributes( { title: value } )
										}
										allowedFormats={ [] }
										placeholder={ __(
											'Titel',
											'samen-slim-scouting'
										) }
									/>
									<InnerBlocks
										allowedBlocks={ [
											'core/paragraph',
											'core/list',
										] }
										template={ TEXT_TEMPLATE }
									/>
									<ButtonPreview button={ button } />
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</>
	);
}
