<?php
/**
 * Thim_Builder Event_Info config class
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

if ( ! class_exists( 'Thim_Builder_Config_Event_Info' ) ) {
	/**
	 * Class Thim_Builder_Config_Event_Info
	 */
	class Thim_Builder_Config_Event_Info extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Event_Info constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'event-info';
			self::$name = __( 'Thim: Event Info', 'charitywp' );
			self::$desc = __( 'Display Event Info', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Display Start Time', 'charitywp' ),
                    'param_name'  => 'start_time',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
					),
					'std'         => 'show'
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Display Finish Time', 'charitywp' ),
                    'param_name'  => 'finish_time',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
					),
					'std'         => 'show'
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Display Address', 'charitywp' ),
                    'param_name'  => 'address',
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