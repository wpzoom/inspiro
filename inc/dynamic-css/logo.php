<?php
/**
 * Generate inline css based on Customizer settings value
 *
 * @package Inspiro
 * @subpackage Inspiro_Lite
 * @since Inspiro 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_filter( 'inspiro/dynamic_theme_css/selectors', 'inspiro_selector_logo' );

if ( ! function_exists( 'inspiro_selector_logo' ) ) {
	/**
	 * Set HTML selector for Logo
	 *
	 * @param array $selectors HTML selectors.
	 * @return array The array with HTML selectors.
	 */
	function inspiro_selector_logo( $selectors ) {
		$selectors['typo-logo']              = 'body:not(.wp-custom-logo) a.custom-logo-text';
		$selectors['logo-tablet-media']      = '@media screen and (min-width: 641px) and (max-width: 1024px)';
		$selectors['logo-desktop-media']     = '@media screen and (min-width: 1025px)';
		return $selectors;
	}
}

add_filter( 'inspiro/dynamic_theme_css', 'inspiro_dynamic_theme_css_logo' );

/**
 * Typography -> Logo
 *
 * @param string $dynamic_css Dynamic CSS from Customizer.
 * @return string Generated dynamic CSS for Logo.
 */
function inspiro_dynamic_theme_css_logo( $dynamic_css ) {
	$logo_font_family       = inspiro_get_font_stacks( inspiro_get_theme_mod( 'logo-font-family' ) );
	$logo_font_size         = inspiro_get_theme_mod( 'logo-font-size' );
	$logo_font_size_tablet  = inspiro_get_theme_mod( 'logo-font-size-tablet' );
	$logo_font_size_mobile  = inspiro_get_theme_mod( 'logo-font-size-mobile' );
	$logo_font_weight       = inspiro_get_theme_mod( 'logo-font-weight' );
	$logo_text_transform    = inspiro_get_theme_mod( 'logo-text-transform' );
	$logo_line_height       = inspiro_get_theme_mod( 'logo-line-height' );

	$selectors           = apply_filters( 'inspiro/dynamic_theme_css/selectors', array() );
	$selector            = inspiro_get_prop( $selectors, 'typo-logo' );
	$tablet_media_query  = inspiro_get_prop( $selectors, 'logo-tablet-media' );
	$desktop_media_query = inspiro_get_prop( $selectors, 'logo-desktop-media' );

	// Base styles (mobile-first approach)
	$dynamic_css .= "{$selector} {\n";
	if ( ! empty( $logo_font_family ) && 'inherit' !== $logo_font_family ) {
		$dynamic_css .= "font-family: {$logo_font_family};\n";
	}
	if ( ! empty( $logo_font_weight ) && 'inherit' !== $logo_font_weight ) {
		$dynamic_css .= "font-weight: {$logo_font_weight};\n";
	}
	if ( ! empty( $logo_text_transform ) && 'inherit' !== $logo_text_transform ) {
		$dynamic_css .= "text-transform: {$logo_text_transform};\n";
	}
	if ( ! empty( $logo_line_height ) && 'inherit' !== $logo_line_height ) {
		$dynamic_css .= "line-height: {$logo_line_height};\n";
	}
	if ( absint( $logo_font_size_mobile ) >= 12 && absint( $logo_font_size_mobile ) <= 42 ) {
		$dynamic_css .= "font-size: {$logo_font_size_mobile}px;\n";
	}
	$dynamic_css .= "}\n";

	// Tablet styles
	if ( $tablet_media_query && absint( $logo_font_size_tablet ) >= 12 && absint( $logo_font_size_tablet ) <= 42 ) {
		$dynamic_css .= "{$tablet_media_query} {\n";
		$dynamic_css .= "{$selector} {\n";
		$dynamic_css .= "font-size: {$logo_font_size_tablet}px;\n";
		$dynamic_css .= "} }\n";
	}

	// Desktop styles
	if ( $desktop_media_query && absint( $logo_font_size ) >= 12 && absint( $logo_font_size ) <= 42 ) {
		$dynamic_css .= "{$desktop_media_query} {\n";
		$dynamic_css .= "{$selector} {\n";
		$dynamic_css .= "font-size: {$logo_font_size}px;\n";
		$dynamic_css .= "} }\n";
	}

	return $dynamic_css;
}

if ( ! function_exists( 'inspiro_get_logo_width_css' ) ) {
	/**
	 * Build the CSS for the "Logo Width" Customizer option.
	 *
	 * The image gets a fixed width (capped by its container on small screens)
	 * and the default height caps are lifted. In the sticky header the logo
	 * still shrinks to the usual 70px height, keeping its proportions.
	 *
	 * @since 2.3.7
	 *
	 * @param int $width Logo width in pixels. 0 keeps the theme default.
	 * @return string
	 */
	function inspiro_get_logo_width_css( $width ) {
		$width = absint( $width );
		if ( ! $width ) {
			return '';
		}

		$css  = "body.wp-custom-logo .site-header .custom-logo-link { max-width: 100%; }\n";
		$css .= "body.wp-custom-logo .site-header .custom-logo-link img { width: {$width}px; max-width: 100%; height: auto; max-height: none; object-fit: contain; }\n";
		$css .= "body.wp-custom-logo .site-header.headroom--not-top .custom-logo-link img { width: auto; max-width: min({$width}px, 100%); max-height: 70px; }\n";

		return $css;
	}
}

add_filter( 'inspiro/dynamic_theme_css', 'inspiro_dynamic_theme_css_logo_width' );

/**
 * Site Identity -> Logo Width
 *
 * @since 2.3.7
 *
 * @param string $dynamic_css Dynamic CSS from Customizer.
 * @return string
 */
function inspiro_dynamic_theme_css_logo_width( $dynamic_css ) {
	// In the Customizer preview the rules go in their own <style> tag so the
	// live preview can swap them (see inspiro_customize_preview_logo_width_css).
	if ( is_customize_preview() ) {
		return $dynamic_css;
	}
	return $dynamic_css . inspiro_get_logo_width_css( get_theme_mod( 'custom_logo_width', 0 ) );
}

add_action( 'wp_head', 'inspiro_customize_preview_logo_width_css', 100 );

/**
 * Print the Logo Width CSS in a replaceable <style> tag in the Customizer preview.
 *
 * @since 2.3.7
 */
function inspiro_customize_preview_logo_width_css() {
	if ( ! is_customize_preview() ) {
		return;
	}
	echo '<style id="inspiro-logo-width-css">' . inspiro_get_logo_width_css( get_theme_mod( 'custom_logo_width', 0 ) ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from an absint value.
}
