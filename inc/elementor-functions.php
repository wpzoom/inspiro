<?php
/**
 * Elementor compatibility functions.
 *
 * Registers Elementor Theme Builder locations so the site header and footer can
 * be built with Elementor Pro. When a template is assigned to a location, the
 * theme's default markup is skipped in header.php / footer.php via
 * elementor_theme_do_location(); otherwise the theme defaults are used.
 *
 * @package    Inspiro
 * @subpackage Inspiro_Lite
 * @since      Inspiro 2.1.16
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register Elementor Theme Builder locations for the header and footer.
 *
 * The 'elementor/theme/register_locations' action only fires when Elementor Pro
 * is active, so this is a no-op on installs without it.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager Elementor locations manager.
 * @return void
 */
if ( ! function_exists( 'inspiro_register_elementor_locations' ) ) :
	function inspiro_register_elementor_locations( $elementor_theme_manager ) {
		$elementor_theme_manager->register_location( 'header' );
		$elementor_theme_manager->register_location( 'footer' );
	}
endif;
add_action( 'elementor/theme/register_locations', 'inspiro_register_elementor_locations' );

/**
 * Header & Footer builder of WPZOOM Elementor Addons.
 *
 * header.php and footer.php print the builder's header and footer when one applies
 * to the page, so the plugin does not replace the theme's templates.
 *
 * @return void
 */
if ( ! function_exists( 'inspiro_elementor_hf_setup' ) ) :
	function inspiro_elementor_hf_setup() {
		add_theme_support( 'wpzoom-elementor-header-footer' );
	}
endif;
add_action( 'after_setup_theme', 'inspiro_elementor_hf_setup' );

/**
 * A builder header set to "Over a cover image" is transparent where Inspiro shows
 * its header transparent: the homepage hero, the Transparent Header page template,
 * pages and posts with a Featured Image cover.
 *
 * @param bool $has_cover Whether the page starts with a cover.
 * @return bool
 */
if ( ! function_exists( 'inspiro_elementor_hf_has_cover' ) ) :
	function inspiro_elementor_hf_has_cover( $has_cover ) {
		if ( ! function_exists( 'inspiro_body_classes' ) ) {
			return $has_cover;
		}
		return in_array( 'has-header-image', inspiro_body_classes( array() ), true );
	}
endif;
add_filter( 'wpzoom_elementor_hf_has_cover', 'inspiro_elementor_hf_has_cover' );
