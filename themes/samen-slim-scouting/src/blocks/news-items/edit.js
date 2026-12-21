/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __, sprintf } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	ComboboxControl,
	Disabled,
	PanelBody,
	Placeholder,
	SelectControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import ServerSideRender from '@wordpress/server-side-render';
import { previewClass } from '../shared/button-controls';

const label = ( post ) =>
	'publish' === post.status
		? title( post )
		: sprintf(
				/* translators: %s: title of a page or post that is not published. */
				__( '%s (niet gepubliceerd)', 'samen-slim-scouting' ),
				title( post )
			);

const title = ( post ) =>
	decodeEntities( post?.title?.rendered || '' ) ||
	__( '(geen titel)', 'samen-slim-scouting' );

function PostList( { postIds, onChange } ) {
	const [ search, setSearch ] = useState( '' );
	const { chosen, found } = useSelect(
		( select ) => {
			const core = select( coreStore );
			return {
				chosen: postIds.length
					? core.getEntityRecords( 'postType', 'post', {
							include: postIds,
							per_page: postIds.length,
							status: 'any',
						} ) || []
					: [],
				found:
					core.getEntityRecords( 'postType', 'post', {
						search,
						per_page: 20,
						status: 'publish',
					} ) || [],
			};
		},
		[ postIds, search ]
	);
	const byId = Object.fromEntries( chosen.map( ( p ) => [ p.id, p ] ) );
	const move = ( from, to ) => {
		const next = [ ...postIds ];
		next.splice( to, 0, next.splice( from, 1 )[ 0 ] );
		onChange( next );
	};

	return (
		<>
			<ComboboxControl
				label={ __( 'Bericht toevoegen', 'samen-slim-scouting' ) }
				help={ __(
					'Typ om te zoeken. Alleen gepubliceerde berichten worden getoond.',
					'samen-slim-scouting'
				) }
				value={ null }
				options={ found
					.filter( ( p ) => ! postIds.includes( p.id ) )
					.map( ( p ) => ( { value: p.id, label: title( p ) } ) ) }
				onFilterValueChange={ setSearch }
				onChange={ ( id ) => id && onChange( [ ...postIds, id ] ) }
				__nextHasNoMarginBottom
				__next40pxDefaultSize
			/>
			<ol style={ { margin: '16px 0 0', paddingLeft: 20 } }>
				{ postIds.map( ( id, index ) => (
					<li key={ id } style={ { marginBottom: 8 } }>
						<div>
							{ byId[ id ] ? label( byId[ id ] ) : `#${ id }` }
						</div>
						<Button
							size="small"
							icon="arrow-up-alt2"
							label={ __( 'Omhoog', 'samen-slim-scouting' ) }
							disabled={ index === 0 }
							onClick={ () => move( index, index - 1 ) }
						/>
						<Button
							size="small"
							icon="arrow-down-alt2"
							label={ __( 'Omlaag', 'samen-slim-scouting' ) }
							disabled={ index === postIds.length - 1 }
							onClick={ () => move( index, index + 1 ) }
						/>
						<Button
							size="small"
							icon="no-alt"
							isDestructive
							label={ __( 'Verwijderen', 'samen-slim-scouting' ) }
							onClick={ () =>
								onChange( postIds.filter( ( x ) => x !== id ) )
							}
						/>
					</li>
				) ) }
			</ol>
		</>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { categoryId, postIds } = attributes;
	const blockProps = useBlockProps( { className: previewClass() } );
	const categories = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'taxonomy', 'category', {
				per_page: -1,
			} ) || [],
		[]
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Categorie', 'samen-slim-scouting' ) }>
					<SelectControl
						label={ __( 'Categorie', 'samen-slim-scouting' ) }
						help={ __(
							'De naam staat boven de berichten en linkt naar het archief van de categorie.',
							'samen-slim-scouting'
						) }
						value={ categoryId }
						options={ [
							{
								value: 0,
								label: __( '— Geen —', 'samen-slim-scouting' ),
							},
							...categories.map( ( c ) => ( {
								value: c.id,
								label: decodeEntities( c.name ),
							} ) ),
						] }
						onChange={ ( value ) =>
							setAttributes( { categoryId: Number( value ) } )
						}
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
				</PanelBody>
				<PanelBody title={ __( 'Berichten', 'samen-slim-scouting' ) }>
					<PostList
						postIds={ postIds }
						onChange={ ( value ) =>
							setAttributes( { postIds: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ categoryId || postIds.length ? (
					<Disabled>
						<ServerSideRender
							block="sss/news-items"
							attributes={ attributes }
						/>
					</Disabled>
				) : (
					<Placeholder
						icon="excerpt-view"
						label={ __( 'Nieuws items', 'samen-slim-scouting' ) }
						instructions={ __(
							'Kies rechts een categorie en de berichten.',
							'samen-slim-scouting'
						) }
					/>
				) }
			</div>
		</>
	);
}
