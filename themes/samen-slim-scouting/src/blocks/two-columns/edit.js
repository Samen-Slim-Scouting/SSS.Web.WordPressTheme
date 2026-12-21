/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __ } from '@wordpress/i18n';
import {
	InnerBlocks,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	PlainText,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, PanelBody } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import {
	ButtonControls,
	ButtonPreview,
	previewClass,
} from '../shared/button-controls';

const TEXT_TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __( 'Tekst…', 'samen-slim-scouting' ) },
	],
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const {
		imageId,
		leftTitle,
		leftText,
		leftButton,
		rightTitle,
		rightButton,
	} = attributes;
	const blockProps = useBlockProps( { className: 'container no-padding' } );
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
					id={ `sss-two-columns-left-${ clientId }` }
					title={ __( 'Knop links', 'samen-slim-scouting' ) }
					showColor={ false }
					help={ __(
						'Deze knop krijgt altijd de steunkleur van de site.',
						'samen-slim-scouting'
					) }
					value={ leftButton }
					onChange={ ( value ) =>
						setAttributes( { leftButton: value } )
					}
				/>
				<ButtonControls
					id={ `sss-two-columns-right-${ clientId }` }
					title={ __( 'Knop rechts', 'samen-slim-scouting' ) }
					value={ rightButton }
					onChange={ ( value ) =>
						setAttributes( { rightButton: value } )
					}
				/>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="row no-gutters">
					<div className="col">
						<div className={ `gb-two-columns ${ previewClass() }` }>
							<div className="col-headerimage">
								<div
									className="image"
									style={
										imageUrl
											? {
													backgroundImage: `url(${ imageUrl })`,
												}
											: undefined
									}
								>
									<RichText
										tagName="h4"
										value={ leftTitle }
										onChange={ ( value ) =>
											setAttributes( {
												leftTitle: value,
											} )
										}
										allowedFormats={ [] }
										placeholder={ __(
											'Kop',
											'samen-slim-scouting'
										) }
									/>
								</div>
								<div className="text">
									<PlainText
										value={ leftText }
										onChange={ ( value ) =>
											setAttributes( { leftText: value } )
										}
										placeholder={ __(
											'Tekst…',
											'samen-slim-scouting'
										) }
										aria-label={ __(
											'Tekst links',
											'samen-slim-scouting'
										) }
									/>
								</div>
								<div className="button-wrapper">
									<ButtonPreview button={ leftButton } />
								</div>
							</div>
							<div className="col-wysiwyg">
								<RichText
									tagName="h4"
									value={ rightTitle }
									onChange={ ( value ) =>
										setAttributes( { rightTitle: value } )
									}
									allowedFormats={ [] }
									placeholder={ __(
										'Kop',
										'samen-slim-scouting'
									) }
								/>
								<div className="content">
									<InnerBlocks
										allowedBlocks={ [
											'core/paragraph',
											'core/heading',
											'core/list',
										] }
										template={ TEXT_TEMPLATE }
									/>
								</div>
								<div className="button-wrapper">
									<ButtonPreview button={ rightButton } />
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</>
	);
}
