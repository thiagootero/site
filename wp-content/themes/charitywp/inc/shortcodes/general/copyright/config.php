<?php
/**
 * Thim_Builder Copyright config class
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

if ( ! class_exists( 'Thim_Builder_Config_Copyright' ) ) {
	/**
	 * Class Thim_Builder_Config_Copyright
	 */
	class Thim_Builder_Config_Copyright extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Copyright constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'copyright';
			self::$name = __( 'Thim: Copyright', 'charitywp' );
			self::$desc = __( 'Display Copyright', 'charitywp' );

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
                    'heading'     => esc_html__( 'Text Align', 'charitywp' ),
                    'param_name'  => 'text_align',
					'value'       => array(
						esc_html__( 'Left', 'charitywp' )  => 'left',
						esc_html__( 'Right', 'charitywp' )    => 'right',
						esc_html__( 'Center', 'charitywp' )    => 'center',
                    ),	
				),

			);
		}
	}
}