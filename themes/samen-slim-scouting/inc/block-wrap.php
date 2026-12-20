<?php
/**
 * Wraps top-level core blocks in "gb-standard container no-padding".
 *
 * The original theme wrapped every block, nested ones included; the width
 * of all content comes from this wrapper. This version wraps only blocks
 * at the top level (post content and widget areas), so nested blocks and
 * list items are not wrapped again. See docs/markup-parity.md.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marks blocks without a parent block as top level.
 *
 * @param mixed         $parsed_block Parsed block.
 * @param mixed         $source_block Source block (unused).
 * @param WP_Block|null $parent_block Parent block, or null.
 * @return mixed
 */
function sss_mark_top_level_block( $parsed_block, $source_block = null, $parent_block = null ) {
	if ( ! is_array( $parsed_block ) ) {
		return $parsed_block;
	}

	$parsed_block['sssTopLevel'] = null === $parent_block;

	return $parsed_block;
}
add_filter( 'render_block_data', 'sss_mark_top_level_block', 10, 3 );

/**
 * Wraps the output of a top-level block that is not one of the theme's
 * own blocks. Output of two characters or less (the line breaks between
 * blocks) is left alone, like in the original theme.
 *
 * @param mixed $block_content Rendered block.
 * @param mixed $block         Parsed block.
 * @return mixed
 */
function sss_wrap_block( $block_content, $block ) {
	if ( ! is_string( $block_content ) || ! is_array( $block ) || empty( $block['sssTopLevel'] ) ) {
		return $block_content;
	}

	$name = is_string( $block['blockName'] ?? null ) ? $block['blockName'] : '';

	// Own blocks bring their own container. A reusable block renders its
	// inner blocks at the top level, and those get wrapped themselves.
	if ( str_starts_with( $name, 'sss/' ) || 'core/block' === $name ) {
		return $block_content;
	}

	if ( strlen( $block_content ) <= 2 ) {
		return $block_content;
	}

	return '<div class="gb-standard container no-padding">' . $block_content . '</div>';
}
add_filter( 'render_block', 'sss_wrap_block', 10, 2 );
