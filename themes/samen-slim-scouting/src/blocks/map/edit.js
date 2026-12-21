/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __, sprintf } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	ExternalLink,
	Notice,
	PanelBody,
	Placeholder,
	RangeControl,
	TextControl,
} from '@wordpress/components';

// Nominatim allows at most one request per second.
let lastRequest = 0;

async function geocode( address ) {
	const wait = lastRequest + 1000 - Date.now();
	if ( wait > 0 ) {
		await new Promise( ( resolve ) => setTimeout( resolve, wait ) );
	}
	lastRequest = Date.now();

	const url =
		'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&accept-language=nl&q=' +
		encodeURIComponent( address );
	const response = await window.fetch( url );
	if ( ! response.ok ) {
		throw new Error( String( response.status ) );
	}
	const results = await response.json();
	return results[ 0 ] || null;
}

const round = ( value ) => Math.round( value * 1e6 ) / 1e6;

function toNumber( value ) {
	const number = parseFloat( String( value ).replace( ',', '.' ) );
	return Number.isFinite( number ) ? number : undefined;
}

export default function Edit( { attributes, setAttributes } ) {
	const { address, lat, lng, zoom } = attributes;
	const [ busy, setBusy ] = useState( false );
	const [ message, setMessage ] = useState( null );
	const blockProps = useBlockProps();
	const hasPoint = Number.isFinite( lat ) && Number.isFinite( lng );

	const search = async () => {
		setBusy( true );
		setMessage( null );
		try {
			const result = await geocode( address );
			if ( result ) {
				setAttributes( {
					lat: round( parseFloat( result.lat ) ),
					lng: round( parseFloat( result.lon ) ),
				} );
				setMessage( { status: 'success', text: result.display_name } );
			} else {
				setMessage( {
					status: 'warning',
					text: __(
						'Adres niet gevonden. Vul de coördinaten zelf in.',
						'samen-slim-scouting'
					),
				} );
			}
		} catch {
			setMessage( {
				status: 'error',
				text: __(
					'Zoeken lukte niet. Vul de coördinaten zelf in.',
					'samen-slim-scouting'
				),
			} );
		}
		setBusy( false );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Locatie', 'samen-slim-scouting' ) }>
					<TextControl
						label={ __( 'Adres', 'samen-slim-scouting' ) }
						value={ address }
						onChange={ ( value ) =>
							setAttributes( { address: value } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<div style={ { margin: '8px 0 16px' } }>
						<Button
							variant="secondary"
							onClick={ search }
							disabled={ busy || ! address.trim() }
							isBusy={ busy }
						>
							{ __( 'Zoek coördinaten', 'samen-slim-scouting' ) }
						</Button>
						<p className="components-base-control__help">
							{ __(
								'Zoekt het adres op bij Nominatim van OpenStreetMap (© OpenStreetMap-bijdragers), alleen als je op de knop klikt.',
								'samen-slim-scouting'
							) }
						</p>
						{ message && (
							<Notice
								status={ message.status }
								isDismissible={ false }
							>
								{ message.text }
							</Notice>
						) }
					</div>
					<TextControl
						label={ __(
							'Breedtegraad (lat)',
							'samen-slim-scouting'
						) }
						value={ Number.isFinite( lat ) ? String( lat ) : '' }
						onChange={ ( value ) =>
							setAttributes( { lat: toNumber( value ) } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<div style={ { height: 16 } } />
					<TextControl
						label={ __(
							'Lengtegraad (lng)',
							'samen-slim-scouting'
						) }
						value={ Number.isFinite( lng ) ? String( lng ) : '' }
						onChange={ ( value ) =>
							setAttributes( { lng: toNumber( value ) } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<div style={ { height: 16 } } />
					<RangeControl
						label={ __( 'Zoom', 'samen-slim-scouting' ) }
						value={ zoom }
						min={ 1 }
						max={ 19 }
						onChange={ ( value ) =>
							setAttributes( { zoom: value ?? 14 } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Placeholder
					icon="location"
					label={ __( 'Kaart', 'samen-slim-scouting' ) }
					instructions={
						hasPoint
							? sprintf(
									/* translators: 1: latitude, 2: longitude, 3: zoom level. */
									__(
										'Speld op %1$s, %2$s (zoom %3$d). De kaart verschijnt op de site.',
										'samen-slim-scouting'
									),
									lat,
									lng,
									zoom
								)
							: __(
									'Vul rechts een adres in en klik op Zoek coördinaten, of vul de coördinaten zelf in.',
									'samen-slim-scouting'
								)
					}
					style={ { minHeight: 400 } }
				>
					{ hasPoint && (
						<ExternalLink
							href={ `https://www.openstreetmap.org/?mlat=${ lat }&mlon=${ lng }#map=${ zoom }/${ lat }/${ lng }` }
						>
							{ __(
								'Bekijk op OpenStreetMap',
								'samen-slim-scouting'
							) }
						</ExternalLink>
					) }
				</Placeholder>
			</div>
		</>
	);
}
