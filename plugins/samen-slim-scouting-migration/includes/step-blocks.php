<?php
/**
 * Step 6: the ACF blocks of the old theme in the content (acf/*) become the
 * blocks of the new theme (sss/*). Runs in batches of posts.
 *
 * Only the comments of the acf/* blocks are replaced; the rest of the
 * content stays byte for byte the same. ACF keeps the fields of a block in
 * its "data" attribute: from ACF 5.9 flat, by meta name ("callout_titel")
 * with the field key next to it ("_callout_titel"); before that nested, by
 * field key. Both are read. Design: docs/voorstel-fase-6.md, step 6.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- the properties of the PHP DOM classes are camelCase.

/**
 * Posts per request.
 */
const SSS_MIGRATION_BLOCK_BATCH = 20;

/**
 * Comment of an acf/* block: name (1), attributes (2), "/" of a
 * self-closing block (3), and the inner part of a block that is not
 * self-closing (4). Serialized attributes cannot hold "--" or ">", so the
 * comment ends at the first "-->".
 */
const SSS_MIGRATION_ACF_BLOCK = '~<!--\s+wp:acf/([a-z0-9-]+)(\s.*?)?(/)?-->(?(3)|(.*?)<!--\s+/wp:acf/\1\s+-->)~s';

/**
 * Post types with block content of the old theme. Calendar items may
 * already have the new type after step 5.
 *
 * @return string[]
 */
function sss_migration_block_post_types(): array {
	return array( 'post', 'page', SSS_MIGRATION_OLD_EVENT_TYPE, SSS_MIGRATION_NEW_EVENT_TYPE, 'wp_block' );
}

/**
 * The next posts with an acf/* block, after the given ID.
 *
 * @param int $after Last post ID of the previous batch.
 * @param int $limit Number of posts.
 * @return int[]
 */
function sss_migration_block_posts( int $after, int $limit ): array {
	global $wpdb;

	$types = sss_migration_block_post_types();
	$in    = implode( ', ', array_fill( 0, count( $types ), '%s' ) );

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- one-off migration query; $in holds only placeholders, filled from the array.
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE ID > %d AND post_content LIKE %s AND post_type IN ({$in}) AND post_status NOT IN ('trash', 'auto-draft') ORDER BY ID LIMIT %d",
			array_merge( array( $after, '%' . $wpdb->esc_like( '<!-- wp:acf/' ) . '%' ), $types, array( $limit ) )
		)
	);
	// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

	return array_map( 'intval', is_array( $ids ) ? $ids : array() );
}

/**
 * A scope in the data of an ACF block: the whole block, a group or a
 * repeater row.
 *
 * @param array<string, mixed> $data   Block data.
 * @param bool                 $nested Data by field key (before ACF 5.9).
 * @param string               $prefix Meta name prefix of the scope (flat data).
 * @return array{data: array, nested: bool, prefix: string}
 */
function sss_migration_acf_scope( array $data, bool $nested, string $prefix = '' ): array {
	return array(
		'data'   => $data,
		'nested' => $nested,
		'prefix' => $prefix,
	);
}

/**
 * Whether a stored field key belongs to a field; a cloned field has the key
 * of the clone in front of its own key.
 *
 * @param mixed  $ref Stored key.
 * @param string $key Field key.
 */
function sss_migration_acf_key_matches( $ref, string $key ): bool {
	return is_string( $ref ) && ( $ref === $key || str_ends_with( $ref, '_' . $key ) );
}

/**
 * A value in nested data: the first entry with the field key, at any depth.
 *
 * @param array<string, mixed> $data Data.
 * @param string               $key  Field key.
 * @return mixed Null when missing.
 */
function sss_migration_acf_find( array $data, string $key ) {
	foreach ( $data as $name => $value ) {
		if ( sss_migration_acf_key_matches( (string) $name, $key ) ) {
			return $value;
		}
	}
	foreach ( $data as $value ) {
		if ( is_array( $value ) ) {
			$found = sss_migration_acf_find( $value, $key );
			if ( null !== $found ) {
				return $found;
			}
		}
	}

	return null;
}

/**
 * A field value: by field key, else by meta name.
 *
 * @param array    $scope Scope.
 * @param string   $key   Field key.
 * @param string[] $names Meta names relative to the scope, most likely first.
 * @return mixed Null when missing.
 */
function sss_migration_acf_value( array $scope, string $key, array $names ) {
	$data = $scope['data'];

	if ( $scope['nested'] ) {
		$value = sss_migration_acf_find( $data, $key );
		if ( null !== $value ) {
			return $value;
		}
	} else {
		foreach ( $data as $name => $value ) {
			$name = (string) $name;
			if ( '' !== $name && '_' !== $name[0] && str_starts_with( $name, $scope['prefix'] ) && sss_migration_acf_key_matches( $data[ '_' . $name ] ?? null, $key ) ) {
				return $value;
			}
		}
	}

	foreach ( $names as $name ) {
		if ( array_key_exists( $scope['prefix'] . $name, $data ) ) {
			return $data[ $scope['prefix'] . $name ];
		}
	}

	return null;
}

/**
 * A text field.
 *
 * @param array    $scope Scope.
 * @param string   $key   Field key.
 * @param string[] $names Meta names.
 */
function sss_migration_acf_text( array $scope, string $key, array $names ): string {
	$value = sss_migration_acf_value( $scope, $key, $names );

	return is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';
}

/**
 * A group field as a scope.
 *
 * @param array  $scope Scope.
 * @param string $key   Field key.
 * @param string $name  Meta name.
 */
function sss_migration_acf_group( array $scope, string $key, string $name ): array {
	if ( $scope['nested'] ) {
		$value = sss_migration_acf_find( $scope['data'], $key );

		return sss_migration_acf_scope( is_array( $value ) ? $value : array(), true );
	}

	return sss_migration_acf_scope( $scope['data'], false, $scope['prefix'] . $name . '_' );
}

/**
 * The rows of a repeater field as scopes (at most 50).
 *
 * @param array  $scope Scope.
 * @param string $key   Field key.
 * @param string $name  Meta name.
 * @return array[]
 */
function sss_migration_acf_rows( array $scope, string $key, string $name ): array {
	$value = sss_migration_acf_value( $scope, $key, array( $name ) );
	$rows  = array();

	if ( $scope['nested'] ) {
		foreach ( is_array( $value ) ? $value : array() as $row ) {
			if ( is_array( $row ) ) {
				$rows[] = sss_migration_acf_scope( $row, true );
			}
		}
	} else {
		$count = is_numeric( $value ) ? min( 50, absint( $value ) ) : 0;
		for ( $i = 0; $i < $count; $i++ ) {
			$rows[] = sss_migration_acf_scope( $scope['data'], false, $scope['prefix'] . $name . '_' . $i . '_' );
		}
	}

	return array_slice( $rows, 0, 50 );
}

/**
 * The button of the old theme (field group Knop) in a scope.
 *
 * @param array    $scope    Scope.
 * @param string[] $prefixes Meta name prefixes of the button fields, most likely first.
 * @return array{text: string, url: string, color: string}
 */
function sss_migration_acf_button( array $scope, array $prefixes ): array {
	$names = static fn( string $field ) => array_map( static fn( $prefix ) => $prefix . $field, $prefixes );
	$link  = sss_migration_acf_value( $scope, 'field_5f3102fac77ba', $names( 'url' ) );
	$url   = is_array( $link ) ? ( $link['url'] ?? '' ) : $link;
	$color = sss_migration_acf_text( $scope, 'field_5f310320c77bb', $names( 'kleur' ) );
	$map   = array(
		'blauw' => 'blue',
		'groen' => 'green',
		'zwart' => 'black',
	);

	return array(
		'text'  => sss_migration_acf_text( $scope, 'field_5f3102e5c77b9', $names( 'tekst' ) ),
		'url'   => is_string( $url ) ? esc_url_raw( trim( $url ) ) : '',
		'color' => $map[ $color ] ?? 'blue',
	);
}

/**
 * An image field as an attachment ID; notes an image that no longer exists.
 *
 * @param array    $scope Scope.
 * @param string   $key   Field key.
 * @param string[] $names Meta names.
 * @param string[] $notes Notes for the report.
 */
function sss_migration_acf_image( array $scope, string $key, array $names, array &$notes ): int {
	$value = sss_migration_acf_value( $scope, $key, $names );
	if ( is_array( $value ) ) {
		$value = $value['ID'] ?? ( $value['id'] ?? 0 );
	}
	$id = sss_migration_image_id( $value );

	if ( ! $id && is_numeric( $value ) && absint( $value ) ) {
		$notes[] = __( 'Een afbeelding bestaat niet meer; kies een nieuwe in de editor.', 'samen-slim-scouting-migration' );
	}

	return $id;
}

/**
 * Serializes a block.
 *
 * @param string   $name   Block name.
 * @param array    $attrs  Attributes.
 * @param string[] $inner  Serialized inner blocks.
 * @param string   $before HTML before the inner blocks.
 * @param string   $after  HTML after the inner blocks.
 */
function sss_migration_serialize( string $name, array $attrs, array $inner = array(), string $before = '', string $after = '' ): string {
	$name    = preg_replace( '~^core/~', '', $name );
	$opening = '<!-- wp:' . $name . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' );
	if ( ! $inner && '' === $before && '' === $after ) {
		return $opening . ' /-->';
	}

	return $opening . ' -->' . $before . implode( '', $inner ) . $after . '<!-- /wp:' . $name . ' -->';
}

/**
 * Inner HTML of a DOM node.
 *
 * @param DOMNode $node Node.
 */
function sss_migration_inner_html( DOMNode $node ): string {
	$html = '';
	foreach ( $node->childNodes as $child ) {
		$html .= $node->ownerDocument->saveHTML( $child );
	}

	return $html;
}

/**
 * Whether an element has attributes.
 *
 * @param DOMElement $element Element.
 */
function sss_migration_has_attributes( DOMElement $element ): bool {
	return $element->attributes && $element->attributes->length > 0;
}

/**
 * A paragraph block; a text-align style becomes the alignment of the block.
 *
 * @param DOMElement|null $element Paragraph element, or null for loose inline content.
 * @param string          $html    Inner HTML.
 * @return string|null Null when the paragraph has other attributes.
 */
function sss_migration_paragraph( ?DOMElement $element, string $html ): ?string {
	$attrs = array();
	if ( $element && sss_migration_has_attributes( $element ) ) {
		$style = trim( $element->getAttribute( 'style' ) );
		if ( 1 !== $element->attributes->length || ! preg_match( '~^text-align:\s*(left|center|right);?$~', $style, $match ) ) {
			return null;
		}
		$attrs['align'] = $match[1];
	}
	$class = $attrs ? ' class="has-text-align-' . $attrs['align'] . '"' : '';

	return sss_migration_serialize( 'core/paragraph', $attrs, array(), "\n<p{$class}>" . $html . "</p>\n" );
}

/**
 * A list block, with nested lists; null when the list has markup that the
 * list block cannot hold.
 *
 * @param DOMElement $element ul or ol element.
 */
function sss_migration_list( DOMElement $element ): ?string {
	if ( sss_migration_has_attributes( $element ) ) {
		return null;
	}

	$items = array();
	foreach ( $element->childNodes as $child ) {
		if ( $child instanceof DOMText && '' === trim( $child->textContent ) ) {
			continue;
		}
		if ( ! $child instanceof DOMElement || 'li' !== $child->nodeName || sss_migration_has_attributes( $child ) ) {
			return null;
		}

		$text   = '';
		$nested = array();
		foreach ( $child->childNodes as $node ) {
			if ( $node instanceof DOMElement && in_array( $node->nodeName, array( 'ul', 'ol' ), true ) ) {
				$block = sss_migration_list( $node );
				if ( null === $block ) {
					return null;
				}
				$nested[] = $block;
			} elseif ( $node instanceof DOMElement && in_array( $node->nodeName, array( 'p', 'div', 'table', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote' ), true ) ) {
				return null;
			} elseif ( $nested && '' !== trim( $node->textContent ) ) {
				return null;
			} elseif ( ! $nested ) {
				$text .= $element->ownerDocument->saveHTML( $node );
			}
		}

		$items[] = $nested
			? sss_migration_serialize( 'core/list-item', array(), $nested, "\n<li>" . rtrim( $text ), "</li>\n" )
			: sss_migration_serialize( 'core/list-item', array(), array(), "\n<li>" . trim( $text ) . "</li>\n" );
	}

	$tag   = $element->nodeName;
	$attrs = 'ol' === $tag ? array( 'ordered' => true ) : array();

	return sss_migration_serialize( 'core/list', $attrs, $items, "\n<{$tag} class=\"wp-block-list\">", "</{$tag}>\n" );
}

/**
 * HTML of a wysiwyg field as paragraph, list and (when allowed) heading
 * blocks. Other markup becomes a Custom HTML block with the same HTML, and
 * a note for the report: nothing is lost.
 *
 * @param string   $html     HTML as ACF stored it (without paragraphs: ACF adds them when it shows the field).
 * @param bool     $headings Whether headings are allowed.
 * @param string[] $notes    Notes for the report.
 * @return string[] Serialized blocks.
 */
function sss_migration_html_blocks( string $html, bool $headings, array &$notes ): array {
	$html = trim( wpautop( $html ) );
	if ( '' === $html ) {
		return array();
	}

	$custom = static fn( string $code ) => sss_migration_serialize( 'core/html', array(), array(), "\n" . trim( $code ) . "\n" );

	if ( ! class_exists( 'DOMDocument' ) ) {
		$notes[] = __( 'De tekst staat in een blok Eigen HTML, want de PHP-uitbreiding dom ontbreekt; controleer het in de editor.', 'samen-slim-scouting-migration' );
		return array( $custom( $html ) );
	}

	$document = new DOMDocument();
	$previous = libxml_use_internal_errors( true );
	$document->loadHTML( '<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	$root = $document->getElementsByTagName( 'div' )->item( 0 );
	if ( ! $root ) {
		$notes[] = __( 'De tekst staat in een blok Eigen HTML; controleer het in de editor.', 'samen-slim-scouting-migration' );
		return array( $custom( $html ) );
	}

	$blocks = array();
	$inline = '';
	$other  = false;
	$flush  = static function () use ( &$blocks, &$inline ) {
		if ( '' !== trim( $inline ) ) {
			$blocks[] = sss_migration_paragraph( null, trim( $inline ) );
		}
		$inline = '';
	};

	foreach ( $root->childNodes as $node ) {
		$name = $node instanceof DOMElement ? $node->nodeName : '';

		if ( '' === $name || in_array( $name, array( 'a', 'strong', 'em', 'b', 'i', 'u', 'span', 'img', 'br', 'sub', 'sup', 'code' ), true ) ) {
			if ( ! $node instanceof DOMComment ) {
				$inline .= $document->saveHTML( $node );
			}
			continue;
		}
		$flush();

		$block = null;
		if ( 'p' === $name ) {
			$block = sss_migration_paragraph( $node, sss_migration_inner_html( $node ) );
		} elseif ( 'ul' === $name || 'ol' === $name ) {
			$block = sss_migration_list( $node );
		} elseif ( $headings && preg_match( '~^h([1-6])$~', $name, $match ) && ! sss_migration_has_attributes( $node ) ) {
			$level = (int) $match[1];
			$block = sss_migration_serialize( 'core/heading', 2 === $level ? array() : array( 'level' => $level ), array(), "\n<h{$level} class=\"wp-block-heading\">" . sss_migration_inner_html( $node ) . "</h{$level}>\n" );
		}

		if ( null === $block ) {
			$block = $custom( $document->saveHTML( $node ) );
			$other = true;
		}
		$blocks[] = $block;
	}
	$flush();

	if ( $other ) {
		$notes[] = __( 'Een deel van de tekst staat in een blok Eigen HTML; controleer het in de editor.', 'samen-slim-scouting-migration' );
	}

	return $blocks;
}

/**
 * Inner content of a block with inner blocks: one per line.
 *
 * @param string   $name  Block name.
 * @param array    $attrs Attributes.
 * @param string[] $inner Serialized inner blocks.
 */
function sss_migration_parent_block( string $name, array $attrs, array $inner ): string {
	if ( ! $inner ) {
		return sss_migration_serialize( $name, $attrs );
	}
	$parts = array();
	foreach ( $inner as $block ) {
		$parts[] = "\n" . $block;
	}

	return sss_migration_serialize( $name, $attrs, $parts, '', "\n" );
}

/**
 * Converts acf/featured-block to sss/featured-items with sss/featured-item.
 *
 * @param array    $scope Data scope.
 * @param string[] $notes Notes.
 */
function sss_migration_convert_featured( array $scope, array &$notes ): string {
	$items = array();
	foreach ( sss_migration_acf_rows( $scope, 'field_5f7d549e5cee5', 'featured_items' ) as $row ) {
		$text    = sss_migration_acf_value( $row, 'field_5f7d55415cee8', array( 'tekst' ) );
		$items[] = sss_migration_parent_block(
			'sss/featured-item',
			array(
				'title'   => sss_migration_acf_text( $row, 'field_5f7d54c45cee7', array( 'kop' ) ),
				'imageId' => sss_migration_acf_image( $row, 'field_5f7d54b95cee6', array( 'beeld' ), $notes ),
				'button'  => sss_migration_acf_button( $row, array( 'knop_' ) ),
			),
			sss_migration_html_blocks( is_string( $text ) ? $text : '', false, $notes )
		);
	}

	return sss_migration_parent_block( 'sss/featured-items', array( 'title' => sss_migration_acf_text( $scope, 'field_5f7d54945cee4', array( 'kop' ) ) ), $items );
}

/**
 * Converts acf/news-block to sss/news-items.
 *
 * @param array $scope Data scope.
 */
function sss_migration_convert_news( array $scope ): string {
	$terms = sss_migration_acf_value( $scope, 'field_5f7d72478576f', array( 'titel' ) );
	$posts = sss_migration_acf_value( $scope, 'field_5f7d73b90e87c', array( 'news_items' ) );
	$term  = 0;

	foreach ( (array) $terms as $value ) {
		$value = is_array( $value ) ? ( $value['term_id'] ?? 0 ) : $value;
		if ( is_numeric( $value ) && term_exists( absint( $value ), 'category' ) ) {
			$term = absint( $value );
			break;
		}
	}

	return sss_migration_serialize(
		'sss/news-items',
		array(
			'categoryId' => $term,
			'postIds'    => array_values( array_filter( array_map( 'absint', array_filter( (array) $posts, 'is_numeric' ) ) ) ),
		)
	);
}

/**
 * Converts acf/callout-block to sss/callout.
 *
 * @param array    $scope Data scope.
 * @param string[] $notes Notes.
 */
function sss_migration_convert_callout( array $scope, array &$notes ): string {
	$group = sss_migration_acf_group( $scope, 'field_5f31028755c98', 'callout' );
	$icons = array(
		'bijl.png'    => 'axe',
		'boei.png'    => 'buoy',
		'gps.png'     => 'gps',
		'haken.png'   => 'carabiners',
		'hout.png'    => 'wood',
		'kompas.png'  => 'compass',
		'lamp.png'    => 'lamp',
		'touw.png'    => 'rope',
		'zaklamp.png' => 'flashlight',
		'zakmes.png'  => 'pocket-knife',
	);
	$icon  = sss_migration_acf_text( $group, 'field_5f9a913b6d55e', array( 'beeldenlijst' ) );
	$text  = sss_migration_acf_value( $group, 'field_5f7d9d29e5592', array( 'tekst' ) );

	return sss_migration_parent_block(
		'sss/callout',
		array(
			'useCustomImage' => 'ja' === sss_migration_acf_text( $group, 'field_5f9a91196d55d', array( 'eigen_beeld' ) ),
			'imageId'        => sss_migration_acf_image( $group, 'field_5f31029155c99', array( 'beeld' ), $notes ),
			'icon'           => $icons[ $icon ] ?? '',
			'title'          => sss_migration_acf_text( $group, 'field_5f7d9d1ee5591', array( 'titel' ) ),
			'button'         => sss_migration_acf_button( $group, array( 'knop_knop_', 'knop_' ) ),
		),
		sss_migration_html_blocks( is_string( $text ) ? $text : '', false, $notes )
	);
}

/**
 * Converts acf/two-columns-block to sss/two-columns.
 *
 * @param array    $scope Data scope.
 * @param string[] $notes Notes.
 */
function sss_migration_convert_two_columns( array $scope, array &$notes ): string {
	$left  = sss_migration_acf_group( $scope, 'field_5f7ead7076768', 'kolom_headerbeeld' );
	$right = sss_migration_acf_group( $scope, 'field_5f7eae117676d', 'kolom_wysiwyg' );
	$lead  = sss_migration_acf_value( $left, 'field_5f7eadc57676b', array( 'tekst' ) );
	$text  = sss_migration_acf_value( $right, 'field_5f7eae3d7676f', array( 'tekst' ) );

	return sss_migration_parent_block(
		'sss/two-columns',
		array(
			'imageId'     => sss_migration_acf_image( $left, 'field_5f7eadb576769', array( 'beeld' ), $notes ),
			'leftTitle'   => sss_migration_acf_text( $left, 'field_5f7eadbf7676a', array( 'kop' ) ),
			'leftText'    => is_scalar( $lead ) ? sanitize_textarea_field( (string) $lead ) : '',
			'leftButton'  => sss_migration_acf_button( $left, array( 'knop_' ) ),
			'rightTitle'  => sss_migration_acf_text( $right, 'field_5f7eae317676e', array( 'kop' ) ),
			'rightButton' => sss_migration_acf_button( $right, array( 'knop_' ) ),
		),
		sss_migration_html_blocks( is_string( $text ) ? $text : '', true, $notes )
	);
}

/**
 * Converts acf/gmap-block to sss/map.
 *
 * @param array    $scope Data scope.
 * @param string[] $notes Notes.
 */
function sss_migration_convert_map( array $scope, array &$notes ): string {
	$map = sss_migration_acf_value( $scope, 'field_5f3a24f3da4ca', array( 'google_map' ) );
	if ( is_string( $map ) ) {
		$map = json_decode( $map, true );
	}
	$map   = is_array( $map ) ? $map : array();
	$attrs = array(
		'address' => is_scalar( $map['address'] ?? null ) ? sanitize_text_field( (string) $map['address'] ) : '',
		'zoom'    => is_numeric( $map['zoom'] ?? null ) ? max( 1, min( 19, (int) $map['zoom'] ) ) : 14,
	);

	$lat = $map['lat'] ?? null;
	$lng = $map['lng'] ?? null;
	if ( is_numeric( $lat ) && is_numeric( $lng ) && abs( (float) $lat ) <= 90 && abs( (float) $lng ) <= 180 ) {
		$attrs['lat'] = (float) $lat;
		$attrs['lng'] = (float) $lng;
	} else {
		$notes[] = __( 'De kaart heeft geen geldige plaats; kies die in de editor.', 'samen-slim-scouting-migration' );
	}

	return sss_migration_serialize( 'sss/map', $attrs );
}

/**
 * Converts the acf/* blocks in a content.
 *
 * @param string $content Post content.
 * @param array  $report  Filled with converted, removed and kept (block name => count) and notes.
 */
function sss_migration_convert_content( string $content, array &$report ): string {
	$report = array(
		'converted' => 0,
		'removed'   => 0,
		'kept'      => array(),
		'notes'     => array(),
	);

	$converted = preg_replace_callback(
		SSS_MIGRATION_ACF_BLOCK,
		static function ( array $found ) use ( &$report ) {
			$name  = $found[1];
			$attrs = isset( $found[2] ) && '' !== trim( $found[2] ) ? json_decode( trim( $found[2] ), true ) : array();
			$data  = is_array( $attrs ) && isset( $attrs['data'] ) && is_array( $attrs['data'] ) ? $attrs['data'] : null;

			if ( 'calendar-block' === $name ) {
				++$report['removed'];
				return '';
			}

			$known = array( 'featured-block', 'news-block', 'callout-block', 'two-columns-block', 'gmap-block' );
			if ( null === $data || ! in_array( $name, $known, true ) || ( isset( $found[4] ) && '' !== trim( $found[4] ) ) ) {
				$report['kept'][ $name ] = ( $report['kept'][ $name ] ?? 0 ) + 1;
				return $found[0];
			}

			$nested = false;
			foreach ( array_keys( $data ) as $key ) {
				$nested = $nested || str_starts_with( (string) $key, 'field_' );
			}
			$scope = sss_migration_acf_scope( $data, $nested );
			$notes = array();

			switch ( $name ) {
				case 'featured-block':
					$block = sss_migration_convert_featured( $scope, $notes );
					break;
				case 'news-block':
					$block = sss_migration_convert_news( $scope );
					break;
				case 'callout-block':
					$block = sss_migration_convert_callout( $scope, $notes );
					break;
				case 'two-columns-block':
					$block = sss_migration_convert_two_columns( $scope, $notes );
					break;
				default:
					$block = sss_migration_convert_map( $scope, $notes );
			}

			++$report['converted'];
			$report['notes'] = array_merge( $report['notes'], $notes );

			return $block;
		},
		$content
	);

	return is_string( $converted ) ? $converted : $content;
}

/**
 * Step 6, one batch of posts.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Not used: the old blocks have no counterpart in the new theme yet.
 * @param int  $after     Last post ID of the previous batch; 0 to start.
 * @return array<string, mixed>|WP_Error The result, with "next": the ID to continue after, or 0 when done.
 */
function sss_migration_step_blocks( bool $dry, bool $overwrite, int $after = 0 ) {
	unset( $overwrite );

	$result = sss_migration_result();
	$ids    = sss_migration_block_posts( $after, SSS_MIGRATION_BLOCK_BATCH );

	foreach ( $ids as $id ) {
		$title   = sss_migration_post_title( $id );
		$content = (string) get_post_field( 'post_content', $id, 'raw' );
		$report  = array();
		$new     = sss_migration_convert_content( $content, $report );

		foreach ( $report['kept'] as $name => $count ) {
			/* translators: 1: page title, 2: post ID, 3: number of blocks, 4: block name. */
			$result['warnings'][] = sprintf( _n( '%1$s (ID %2$d): %3$d blok acf/%4$s is niet omgezet en blijft staan; pas het aan in de editor.', '%1$s (ID %2$d): %3$d blokken acf/%4$s zijn niet omgezet en blijven staan; pas ze aan in de editor.', $count, 'samen-slim-scouting-migration' ), $title, $id, $count, $name );
		}
		foreach ( array_unique( $report['notes'] ) as $note ) {
			/* translators: 1: page title, 2: post ID, 3: a sentence about what to check. */
			$result['warnings'][] = sprintf( _x( '%1$s (ID %2$d): %3$s', 'page and a note about it', 'samen-slim-scouting-migration' ), $title, $id, $note );
		}
		if ( $report['removed'] ) {
			/* translators: 1: page title, 2: post ID. */
			$result['warnings'][] = sprintf( __( '%1$s (ID %2$d): het blok Activiteitenkalender is verwijderd; het toonde in het oude thema niets.', 'samen-slim-scouting-migration' ), $title, $id );
		}

		if ( $new === $content ) {
			++$result['skipped'];
			continue;
		}

		if ( ! $dry ) {
			if ( ! sss_migration_record( 'blocks', 'post_field', $id, 'post_content', true, $content ) ) {
				return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );
			}
			$saved = wp_update_post(
				wp_slash(
					array(
						'ID'           => $id,
						'post_content' => $new,
					)
				),
				true
			);
			if ( is_wp_error( $saved ) ) {
				/* translators: 1: page title, 2: post ID, 3: error message. */
				$result['warnings'][] = sprintf( __( '%1$s (ID %2$d): opslaan mislukt: %3$s', 'samen-slim-scouting-migration' ), $title, $id, $saved->get_error_message() );
				continue;
			}
			sss_migration_mark_after( 'blocks', 'post_field', $id, 'post_content' );
		}

		++$result['changed'];
		$count = $report['converted'] + $report['removed'];
		/* translators: 1: page title, 2: number of blocks. */
		$result['items'][] = sprintf( _n( '%1$s: %2$d blok', '%1$s: %2$d blokken', $count, 'samen-slim-scouting-migration' ), $title, $count );
	}

	$result['next'] = count( $ids ) === SSS_MIGRATION_BLOCK_BATCH ? (int) end( $ids ) : 0;

	return $result;
}
