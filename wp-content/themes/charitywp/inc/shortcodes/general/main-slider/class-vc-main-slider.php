<?php
/**
 * Thim_Builder Visual Composer Main Slider shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Main_Slider' ) ) {
	/**
	 * Class Thim_Builder_VC_Main_Slider
	 */
	class Thim_Builder_VC_Main_Slider extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Main_Slider constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Main_Slider';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Main_Slider();