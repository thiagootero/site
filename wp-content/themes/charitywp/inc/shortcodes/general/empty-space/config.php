<?php
/**
 * Thim_Builder Empty Space config class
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

if ( ! class_exists( 'Thim_Builder_Config_Empty_Space' ) ) {
	/**
	 * Class Thim_Builder_Config_Empty_Space
	 */
	class Thim_Builder_Config_Empty_Space extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Empty_Space constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'empty-space';
			self::$name = __( 'Thim: Empty Space', 'charitywp' );
			self::$desc = __( 'Display Empty Space', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Enter empty space height.', 'charitywp' ),
                    'param_name'  => 'height',
                    'std'		  =>'30',
				),
			);
		}
	}
}