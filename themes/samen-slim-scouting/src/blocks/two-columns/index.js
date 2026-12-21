/* eslint-disable import/no-unresolved -- the @wordpress packages are externals that WordPress provides at run time. */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	// Dynamic block: render.php builds the markup; only the text of the right column (inner
	// blocks) is saved in the post.
	save: () => <InnerBlocks.Content />,
} );
