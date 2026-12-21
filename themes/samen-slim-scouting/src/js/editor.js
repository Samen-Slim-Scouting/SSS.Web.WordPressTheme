/**
 * Block editor panels for the banner (posts and pages, not the template
 * "Homepagina"), the slider (pages with the template "Homepagina") and the
 * event date (calendar items). The values are the post meta sss_banner,
 * sss_slider (inc/meta.php) and sss_event_date (inc/events.php).
 */
/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useSelect, useDispatch } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import { store as coreStore } from '@wordpress/core-data';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	BaseControl,
	Button,
	DatePicker,
	Flex,
	FlexItem,
	RadioControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

const HOMEPAGE_TEMPLATE = 'page-templates/homepage.php';

const BANNER_DEFAULTS = { show: false, imageId: 0, heading: '', type: 'low' };
// Space between the fields of a panel.
const FIELDS_STYLE = { display: 'grid', gap: 16, marginTop: 16 };

const SLIDER_DEFAULTS = {
	show: false,
	type: 'slider',
	slides: [],
	videoHeading: '',
};

function useMetaValue( key, defaults ) {
	const value = useSelect(
		( select ) =>
			select( editorStore ).getEditedPostAttribute( 'meta' )?.[ key ],
		[ key ]
	);
	const { editPost } = useDispatch( editorStore );
	const current = { ...defaults, ...( value || {} ) };
	const update = ( changes ) =>
		editPost( { meta: { [ key ]: { ...current, ...changes } } } );
	return [ current, update ];
}

function ImageField( { id, label, imageId, onChange } ) {
	const media = useSelect(
		( select ) =>
			imageId ? select( coreStore ).getMedia( imageId ) : null,
		[ imageId ]
	);
	const preview =
		media?.media_details?.sizes?.medium?.source_url || media?.source_url;

	return (
		<BaseControl id={ id } label={ label } __nextHasNoMarginBottom>
			{ preview && (
				<img
					src={ preview }
					alt=""
					style={ {
						display: 'block',
						maxWidth: '100%',
						marginBottom: 8,
					} }
				/>
			) }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ imageId }
					onSelect={ ( item ) => onChange( item.id ) }
					render={ ( { open } ) => (
						<Button id={ id } variant="secondary" onClick={ open }>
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
			{ imageId > 0 && (
				<Button
					variant="link"
					isDestructive
					onClick={ () => onChange( 0 ) }
					style={ { marginLeft: 8 } }
				>
					{ __( 'Verwijderen', 'samen-slim-scouting' ) }
				</Button>
			) }
		</BaseControl>
	);
}

function BannerPanel() {
	const [ banner, update ] = useMetaValue( 'sss_banner', BANNER_DEFAULTS );

	return (
		<PluginDocumentSettingPanel
			name="sss-banner"
			title={ __( 'Banner', 'samen-slim-scouting' ) }
		>
			<ToggleControl
				label={ __( 'Banner tonen', 'samen-slim-scouting' ) }
				checked={ banner.show }
				onChange={ ( show ) => update( { show } ) }
				__nextHasNoMarginBottom
			/>
			{ banner.show && (
				<div style={ FIELDS_STYLE }>
					<ImageField
						id="sss-banner-image"
						label={ __(
							'Achtergrondbeeld',
							'samen-slim-scouting'
						) }
						imageId={ banner.imageId }
						onChange={ ( imageId ) => update( { imageId } ) }
					/>
					<p className="description">
						{ __(
							'Zonder eigen beeld gebruikt het thema het standaard bannerbeeld uit de Site-instellingen.',
							'samen-slim-scouting'
						) }
					</p>
					<TextControl
						label={ __( 'Kop', 'samen-slim-scouting' ) }
						value={ banner.heading }
						onChange={ ( heading ) => update( { heading } ) }
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<RadioControl
						label={ __( 'Type', 'samen-slim-scouting' ) }
						selected={ banner.type }
						options={ [
							{
								label: __( 'Hoog', 'samen-slim-scouting' ),
								value: 'high',
							},
							{
								label: __( 'Laag', 'samen-slim-scouting' ),
								value: 'low',
							},
						] }
						onChange={ ( type ) => update( { type } ) }
					/>
				</div>
			) }
		</PluginDocumentSettingPanel>
	);
}

function SliderPanel() {
	const [ slider, update ] = useMetaValue( 'sss_slider', SLIDER_DEFAULTS );
	const slides = slider.slides || [];

	const setSlide = ( index, changes ) =>
		update( {
			slides: slides.map( ( slide, i ) =>
				i === index ? { ...slide, ...changes } : slide
			),
		} );
	const moveSlide = ( index, offset ) => {
		const target = index + offset;
		if ( target < 0 || target >= slides.length ) {
			return;
		}
		const next = [ ...slides ];
		[ next[ index ], next[ target ] ] = [ next[ target ], next[ index ] ];
		update( { slides: next } );
	};

	return (
		<PluginDocumentSettingPanel
			name="sss-slider"
			title={ __( 'Slider', 'samen-slim-scouting' ) }
		>
			<ToggleControl
				label={ __( 'Slider tonen', 'samen-slim-scouting' ) }
				checked={ slider.show }
				onChange={ ( show ) => update( { show } ) }
				__nextHasNoMarginBottom
			/>
			{ slider.show && (
				<div style={ FIELDS_STYLE }>
					<RadioControl
						label={ __( 'Type', 'samen-slim-scouting' ) }
						selected={ slider.type }
						options={ [
							{
								label: __( 'Slider', 'samen-slim-scouting' ),
								value: 'slider',
							},
							{
								label: __( 'Video', 'samen-slim-scouting' ),
								value: 'video',
							},
						] }
						onChange={ ( type ) => update( { type } ) }
					/>
					{ slider.type === 'video' && (
						<TextControl
							label={ __( 'Kop', 'samen-slim-scouting' ) }
							value={ slider.videoHeading }
							onChange={ ( videoHeading ) =>
								update( { videoHeading } )
							}
							__nextHasNoMarginBottom
							__next40pxDefaultSize
						/>
					) }
					{ slider.type === 'slider' &&
						slides.map( ( slide, index ) => (
							<div
								key={ index }
								style={ {
									borderTop: '1px solid #ddd',
									paddingTop: 12,
									marginTop: 12,
								} }
							>
								<ImageField
									id={ `sss-slide-image-${ index }` }
									label={ sprintf(
										/* translators: %d: number of the slide. */
										__( 'Slide %d', 'samen-slim-scouting' ),
										index + 1
									) }
									imageId={ slide.imageId }
									onChange={ ( imageId ) =>
										setSlide( index, { imageId } )
									}
								/>
								<TextControl
									label={ __( 'Kop', 'samen-slim-scouting' ) }
									value={ slide.heading }
									onChange={ ( heading ) =>
										setSlide( index, { heading } )
									}
									__nextHasNoMarginBottom
									__next40pxDefaultSize
								/>
								<Flex
									justify="flex-start"
									style={ { marginTop: 8 } }
								>
									<FlexItem>
										<Button
											size="small"
											variant="tertiary"
											disabled={ index === 0 }
											onClick={ () =>
												moveSlide( index, -1 )
											}
										>
											{ __(
												'Omhoog',
												'samen-slim-scouting'
											) }
										</Button>
									</FlexItem>
									<FlexItem>
										<Button
											size="small"
											variant="tertiary"
											disabled={
												index === slides.length - 1
											}
											onClick={ () =>
												moveSlide( index, 1 )
											}
										>
											{ __(
												'Omlaag',
												'samen-slim-scouting'
											) }
										</Button>
									</FlexItem>
									<FlexItem>
										<Button
											size="small"
											variant="tertiary"
											isDestructive
											onClick={ () =>
												update( {
													slides: slides.filter(
														( s, i ) => i !== index
													),
												} )
											}
										>
											{ __(
												'Slide verwijderen',
												'samen-slim-scouting'
											) }
										</Button>
									</FlexItem>
								</Flex>
							</div>
						) ) }
					{ slider.type === 'slider' && (
						<Button
							variant="secondary"
							style={ { marginTop: 12 } }
							onClick={ () =>
								update( {
									slides: [
										...slides,
										{ imageId: 0, heading: '' },
									],
								} )
							}
						>
							{ __( 'Slide toevoegen', 'samen-slim-scouting' ) }
						</Button>
					) }
				</div>
			) }
		</PluginDocumentSettingPanel>
	);
}

// Ymd (post meta) to and from the ISO date of the date picker.
const toIso = ( ymd ) =>
	/^\d{8}$/.test( ymd )
		? `${ ymd.slice( 0, 4 ) }-${ ymd.slice( 4, 6 ) }-${ ymd.slice( 6, 8 ) }T00:00:00`
		: null;
const toYmd = ( iso ) => ( iso || '' ).slice( 0, 10 ).replace( /-/g, '' );
const toLabel = ( ymd ) =>
	`${ ymd.slice( 6, 8 ) }.${ ymd.slice( 4, 6 ) }.${ ymd.slice( 0, 4 ) }`;

// Panel id: the plugin name and the panel name.
const EVENT_PANEL = 'sss-page-head/sss-event-date';

function EventDatePanel() {
	const value = useSelect(
		( select ) =>
			select( editorStore ).getEditedPostAttribute( 'meta' )
				?.sss_event_date || '',
		[]
	);
	const { editPost } = useDispatch( editorStore );
	const update = ( ymd ) => editPost( { meta: { sss_event_date: ymd } } );
	const iso = toIso( value );
	const isOpen = useSelect(
		( select ) => select( editorStore ).isEditorPanelOpened( EVENT_PANEL ),
		[]
	);
	const { toggleEditorPanelOpened } = useDispatch( editorStore );

	// Without a date the panel opens once, so it is not overlooked.
	useEffect( () => {
		if ( ! iso && ! isOpen ) {
			toggleEditorPanelOpened( EVENT_PANEL );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps -- only when the editor opens.
	}, [] );

	return (
		<PluginDocumentSettingPanel
			name="sss-event-date"
			title={ __( 'Datum activiteit', 'samen-slim-scouting' ) }
		>
			<p>
				{ iso
					? sprintf(
							/* translators: %s: event date, for example 14.07.2027. */
							__(
								'Datum van de activiteit: %s',
								'samen-slim-scouting'
							),
							toLabel( value )
						)
					: __(
							'Nog geen datum gekozen. Zonder datum staat het item niet in de kalender.',
							'samen-slim-scouting'
						) }
			</p>
			<DatePicker
				currentDate={ iso }
				onChange={ ( date ) => update( toYmd( date ) ) }
				startOfWeek={ 1 }
			/>
			{ iso && (
				<Button
					variant="secondary"
					style={ { marginTop: 12 } }
					onClick={ () => update( '' ) }
				>
					{ __( 'Datum wissen', 'samen-slim-scouting' ) }
				</Button>
			) }
		</PluginDocumentSettingPanel>
	);
}

function Panels() {
	const { postType, template } = useSelect( ( select ) => {
		const editor = select( editorStore );
		return {
			postType: editor.getCurrentPostType(),
			template: editor.getEditedPostAttribute( 'template' ),
		};
	}, [] );

	if ( postType === 'sss_event' ) {
		return <EventDatePanel />;
	}
	if ( postType === 'post' ) {
		return <BannerPanel />;
	}
	if ( postType === 'page' ) {
		return template === HOMEPAGE_TEMPLATE ? (
			<SliderPanel />
		) : (
			<BannerPanel />
		);
	}
	return null;
}

registerPlugin( 'sss-page-head', { render: Panels } );
