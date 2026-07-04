<?php   
/**
 * Block Patterns
 *
 * @package Plant Nursery
 * @since 1.0
 */

/**
 * Registers block patterns and categories.
 *
 * @since 1.0
 *
 * @return void
 */
function plant_nursery_register_block_patterns() {
	$block_pattern_categories = array(
		'plant-nursery' => array( 'label' => esc_html__( 'Plant Nursery Patterns', 'plant-nursery' ) ),
		'pages'    => array( 'label' => esc_html__( 'Pages', 'plant-nursery' ) ),
	);

	$block_pattern_categories = apply_filters( 'plant_nursery_block_pattern_categories', $block_pattern_categories );

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}

	$block_patterns = array(
		'header-default',
		'header-banner',
		'services-section',
		'process-section',
		'archive-inner-banner',
		'inner-banner',
		'post-one-column',
		'post-two-column',
		'latest-blog',
		'hidden-404',
		'sidebar',
		'footer-default',
	);

	$block_patterns = apply_filters( 'plant_nursery_block_patterns', $block_patterns );

	foreach ( $block_patterns as $block_pattern ) {
		$pattern_file = get_parent_theme_file_path( '/inc/patterns/' . $block_pattern . '.php' );

		register_block_pattern(
			'plant-nursery/' . $block_pattern,
			require $pattern_file
		);
	}
}
add_action( 'init', 'plant_nursery_register_block_patterns', 9 );