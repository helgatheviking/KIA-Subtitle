<?php
/**
 * Dynamic Block Template: Render the subtitle.
 *
 * @since 4.0.0
 * @version 4.0.0
 * @package KIA_Subtitle
 *
 * @param   array $attributes - A clean associative array of block attributes.
 * @param   array $block - All the block settings and attributes.
 * @param   string $content - The block inner HTML (usually empty unless using inner blocks).
 */
?>
<?php
if ( ! isset( $block->context['postId'] ) ) {
	return '';
}

/**
 * The `$post` argument is normally omitted so that changes are reflected when previewing a post.
 * See: https://github.com/WordPress/gutenberg/pull/37622#issuecomment-1000932816.
 *
 * Outside a query loop on a non-singular view, the global post is just the first item in the list.
 * Use the page backing the view (the WooCommerce shop page, the posts page) instead, and show nothing
 * when no post backs the view (latest posts on the front page, term archives, search results).
 */
$post_id = null;
$in_loop = isset( $block->context['queryId'] ) || KIA_Subtitle::is_in_post_context_block();
if ( ! $in_loop && ! is_singular() ) {
	$queried_object = get_queried_object();
	if ( ! $queried_object instanceof WP_Post ) {
		return '';
	}
	$post_id = $queried_object->ID;
}

$subtitle = get_the_subtitle( $post_id );

if ( ! $subtitle ) {
	return '';
}

$tag_name = 'h3';
if ( isset( $attributes['level'] ) ) {
	$level    = absint( $attributes['level'] );
	$tag_name = 0 === $level ? 'p' : 'h' . min( $level, 6 );
}

if ( isset( $attributes['isLink'] ) && $attributes['isLink'] ) {
	$rel   = ! empty( $attributes['rel'] ) ? 'rel="' . esc_attr( $attributes['rel'] ) . '"' : '';
	$subtitle = sprintf( '<a href="%1$s" target="%2$s" %3$s>%4$s</a>', esc_url( get_the_permalink( $post_id ?? $block->context['postId'] ) ), esc_attr( $attributes['linkTarget'] ), $rel, $subtitle );
}

$classes = array('subtitle');
if ( isset( $attributes['textAlign'] ) ) {
	$classes[] = 'has-text-align-' . $attributes['textAlign'];
}
if ( isset( $attributes['style']['elements']['link']['color']['text'] ) ) {
	$classes[] = 'has-link-color';
}
$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );

printf(
	'<%1$s %2$s>%3$s</%1$s>',
	$tag_name,
	$wrapper_attributes,
	$subtitle
);