<?php
/**
 * Konvertti services Helpers
 *
 * @package konvertti
 * @version 1.0.0
 */

if ( ! function_exists( 'ca_get_template_part' ) ) {
	/**
	 * Get a template part.
	 *
	 * @param string $template_name The template name.
	 * @param array  $args The template arguments.
	 */
	function ca_get_template_part( $dir, $template_name, $args = array() ) {
		ob_start();

		$overridden_template = locate_template( $template_name . '.php' );

		if ( $overridden_template ) {
			/*
			* locate_template() returns path to file.
			* if either the child theme or the parent theme have overridden the template.
			*/
			load_template( $overridden_template, false, $args );
		} else {
			/*
			* If neither the child nor parent theme have overridden the template,
			* we load the template from the 'templates' sub-directory of the directory this file is in.
			*/
			load_template( $dir . '/templates/' . $template_name . '.php', false, $args );
		}

		return ob_get_clean();
	}
}
