<?php
/**
 * Plugin Name: Usama Admin Post Numbering
 * Plugin URI:  https://profiles.wordpress.org/usamakhalid14/
 * Description: Adds a compact numbering (#) column to all post type list tables in the WordPress admin.
 * Version:     1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Usama Khalid
 * Author URI: https://usamatechsolutions.com/
 * License: GPL-2.0+
 * License URI: https://opensource.org/licenses/GPL-2.0
 * Text Domain: usama-admin-post-numbering
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'USAMA_APN_VERSION', '1.0.0' );

if ( ! class_exists( 'USAMA_APN_Admin_Post_Numbering' ) ) :

class USAMA_APN_Admin_Post_Numbering {

	public function __construct() {
		add_action( 'admin_init', array( $this, 'usama_apn_hook_post_types' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'usama_apn_enqueue_admin_styles' ) );
	}

	/**
	 * Attach hooks to all UI-visible post types
	 */
	public function usama_apn_hook_post_types() {
		$post_types = get_post_types( array( 'show_ui' => true ), 'names' );

		foreach ( $post_types as $type ) {
			add_filter( "manage_{$type}_posts_columns", array( $this, 'usama_apn_add_numbering_column' ), 5 );
			add_action( "manage_{$type}_posts_custom_column", array( $this, 'usama_apn_display_numbering' ), 5, 2 );
		}
	}

	/**
	 * Add numbering column after checkbox
	 */
	public function usama_apn_add_numbering_column( $columns ) {
		$new_columns = array();

		foreach ( $columns as $key => $label ) {
			$new_columns[ $key ] = $label;

			if ( 'cb' === $key ) {
				$new_columns['usama_apn_number'] = '#';
			}
		}

		return $new_columns;
	}

	/**
	 * Render numbering column
	 */
	public function usama_apn_display_numbering( $column, $post_id ) {
		if ( 'usama_apn_number' !== $column ) {
			return;
		}

		static $usama_apn_counter = 0;

		$paged = filter_input( INPUT_GET, 'paged', FILTER_VALIDATE_INT );
		$paged = $paged ? max( 1, $paged ) : 1;

		$screen = get_current_screen();

		$per_page = (int) get_user_option( 'edit_' . $screen->post_type . '_per_page' );
		if ( ! $per_page ) {
			$per_page = 20;
		}

		$usama_apn_counter++;
		$number = ( ( $paged - 1 ) * $per_page ) + $usama_apn_counter;

		echo '<span class="usama-apn-number">' . esc_html( $number ) . '</span>';
	}

	/**
	 * Enqueue admin CSS properly
	 */
	public function usama_apn_enqueue_admin_styles( $hook ) {
		if ( 'edit.php' !== $hook ) {
			return;
		}

		wp_register_style(
			'usama-apn-admin-style',
			false,
			array(),
			USAMA_APN_VERSION
		);

		wp_enqueue_style( 'usama-apn-admin-style' );

		$css = '
			th.column-usama_apn_number,
			td.column-usama_apn_number {
				width: 45px;
				text-align: center;
				font-weight: 600;
			}
		';

		wp_add_inline_style( 'usama-apn-admin-style', $css );
	}
}

new USAMA_APN_Admin_Post_Numbering();

endif;
