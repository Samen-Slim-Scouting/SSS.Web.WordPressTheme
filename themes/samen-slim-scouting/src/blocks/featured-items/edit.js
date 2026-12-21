/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- the @wordpress packages are externals that WordPress provides at run time. */
import { __ } from '@wordpress/i18n';
import {
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { previewClass } from '../shared/button-controls';

const TEMPLATE = [ [ 'sss/featured-item' ] ];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'container no-padding' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: `gb-featured-items ${ previewClass() }` },
		{
			allowedBlocks: [ 'sss/featured-item' ],
			template: TEMPLATE,
			orientation: 'horizontal',
			// Only one block type is allowed: the + adds an item directly.
			directInsert: true,
		}
	);

	return (
		<div { ...blockProps }>
			<div className="row no-gutters">
				<div className="col">
					<RichText
						tagName="h4"
						value={ attributes.title }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
						allowedFormats={ [] }
						placeholder={ __(
							'Kop (optioneel)',
							'samen-slim-scouting'
						) }
					/>
					<div { ...innerBlocksProps } />
				</div>
			</div>
		</div>
	);
}
