<?php
/**
 * Thim_Builder Campaign_Categories config class
 *
 * @version     1.0.0
 * @author      ThimPress
 * @package     Thim_Builder/Classes
 * @category    Classes
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Thim_Builder_Config_Campaign_Categories' ) ) {
	/**
	 * Class Thim_Builder_Config_Campaign_Categories
	 */
	class Thim_Builder_Config_Campaign_Categories extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Campaign_Categories constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'campaign-categories';
			self::$name = __( 'Thim: Campaign Categories', 'charitywp' );
			self::$desc = __( 'Add Campaign Categories', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
					'std'         => '',
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show All', 'charitywp' ),
                    'param_name'  => 'show_all',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
					),
					'std'         => 'show'
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show Count', 'charitywp' ),
                    'param_name'  => 'show_count',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
					),
					'std'         => 'show'
				),
			);
		}
	}
}