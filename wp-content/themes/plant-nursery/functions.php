<?php
/**
 * Plant Nursery functions and definitions
 *
 * @package Plant Nursery
 * @since 1.0
 */

if ( ! function_exists( 'plant_nursery_support' ) ) :
	function plant_nursery_support() {
		
		load_theme_textdomain( 'plant-nursery', get_template_directory() . '/languages' );

		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		add_theme_support( 'custom-background', apply_filters( 'plant_nursery_custom_background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
		
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'style.css' );

		define('PLANT_NURSERY_BUY_NOW',__('https://www.themescarts.com/products/plant-nursery-wordpress-theme/','plant-nursery'));
		define('PLANT_NURSERY_FOOTER_BUY_NOW',__('https://www.themescarts.com/products/plant-nursery/','plant-nursery'));
		define('PLANT_NURSERY_BUNDLE_LINK',__('https://www.themescarts.com/products/wordpress-theme-bundle/','plant-nursery'));

	}
endif;
add_action( 'after_setup_theme', 'plant_nursery_support' );

/*-------------------------------------------------------------
 Enqueue Styles
--------------------------------------------------------------*/

if ( ! function_exists( 'plant_nursery_styles' ) ) :
	function plant_nursery_styles() {
		// Register theme stylesheet.
		wp_enqueue_style('plant-nursery-style', get_stylesheet_uri(), array(), wp_get_theme()->get('version') );
		wp_enqueue_style('owl-carousel-css', get_template_directory_uri(). '/assets/css/owl.carousel.css');
		wp_enqueue_style('plant-nursery-style-blocks', get_template_directory_uri(). '/assets/css/blocks.css');
		wp_enqueue_style('plant-nursery-style-responsive', get_template_directory_uri(). '/assets/css/responsive.css');
		wp_style_add_data( 'plant-nursery-basic-style', 'rtl', 'replace' );

		wp_enqueue_script( 'owl-carousel-js', get_theme_file_uri( '/assets/js/owl.carousel.js' ), array( 'jquery' ), true );
		wp_enqueue_script( 'wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );
		wp_enqueue_script( 'plant-nursery-custom-js', get_theme_file_uri( '/assets/js/custom.js' ), array( 'jquery' ), true );
		
		wp_enqueue_style( 'animate-css', get_template_directory_uri().'/assets/css/animate.css' );

		wp_enqueue_style('dashicons');
	}
endif;
add_action( 'wp_enqueue_scripts', 'plant_nursery_styles' );

function plant_nursery_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('plant-nursery-welcome-notice', get_template_directory_uri() . '/inc/plant-nursery-theme-info-page/js/plant-nursery-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('plant-nursery-welcome-notice', 'plant_nursery_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('plant_nursery_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('plant_nursery_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=plant-nursery-theme-info-page')
    ));
}
add_action('admin_enqueue_scripts', 'plant_nursery_enqueue_admin_script');

if (!function_exists('plant_nursery_enable_plugin_autoupdate')) {

    add_filter('auto_update_plugin', function ($update, $item) {
        if ($item->slug === 'siteready-coming-soon-under-construction') {
            return true;
        }
        return $update;
    }, 10, 2);

}

function plant_nursery_plugin_update_available($slug, $file) {
    $updates = get_site_transient('update_plugins');

    if (!isset($updates->response[$slug . '/' . $file])) {
        return false; // No update available
    }

    return $updates->response[$slug . '/' . $file];
}

require get_template_directory() .'/inc/TGM/tgm.php';

//woocommerce plugin skip 
add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';

require_once get_theme_file_path( 'inc/plant-nursery-theme-info-page/templates/class-theme-notice.php' );
require_once get_theme_file_path( 'inc/plant-nursery-theme-info-page/class-theme-info.php' );

require_once get_theme_file_path( '/inc/customizer.php' );	

?>