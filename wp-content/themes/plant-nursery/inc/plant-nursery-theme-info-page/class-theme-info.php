<?php
/**
 * Theme Info Page
 *
 * @package Plant Nursery
 */

function plant_nursery_theme_details() {
	add_theme_page( 'Themes', 'Plant Nursery Theme', 'edit_theme_options', 'plant-nursery-theme-info-page', 'theme_details_display', null );
}
add_action( 'admin_menu', 'plant_nursery_theme_details' );

function theme_details_display() {

	include_once 'templates/theme-details.php';

}

add_action( 'admin_enqueue_scripts', 'plant_nursery_theme_details_style' );

function plant_nursery_theme_details_style() {
    wp_register_style( 'plant_nursery_theme_details_css', get_template_directory_uri() . '/inc/plant-nursery-theme-info-page/css/theme-details.css', false, '1.0.0' );
    wp_enqueue_style( 'plant_nursery_theme_details_css' );
}